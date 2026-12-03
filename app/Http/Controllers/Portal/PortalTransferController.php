<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Mail\BankClientDebitedMail;
use App\Models\BankClient;
use App\Models\BankTransaction;
use App\Support\AdminMailer;
use App\Support\BankDirectory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalTransferController extends Controller
{
    public function index(Request $request): View
    {
        /** @var BankClient $client */
        $client = Auth::guard('client')->user();

        $banks = BankDirectory::banksForCountry($client->country);
        if (empty($banks)) {
            $banks = BankDirectory::banksForCountry('France');
        }

        $tab = $request->query('tab', 'all');

        $query = $client->transactions();

        if ($tab === 'sent') {
            $query->whereIn('type', ['transfer_out', 'fee']);
        } elseif ($tab === 'received') {
            $query->whereIn('type', ['transfer_in', 'loan_payout']);
        } elseif ($tab === 'pending') {
            $query->where('status', 'pending');
        } elseif ($tab === 'cancelled') {
            $query->where('status', 'cancelled');
        }

        $transactions = $query->latest('id')->paginate(15);
        $pendingTx = $client->transactions()->where('status', 'pending')->latest('id')->first();

        return view('portal.transfers', [
            'client' => $client,
            'banks' => $banks,
            'transactions' => $transactions,
            'tab' => $tab,
            'pendingTx' => $pendingTx,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var BankClient $client */
        $client = Auth::guard('client')->user();

        if ($client->isFrozen()) {
            return back()->with('error', trans('portal.account_frozen_error'));
        }

        $validated = $request->validate([
            'target_bank_name' => ['required', 'string', 'max:120'],
            'target_account_holder' => ['required', 'string', 'max:120'],
            'target_account_number' => ['required', 'string', 'max:60'],
            'amount' => ['required', 'numeric', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $amount = (float) $validated['amount'];
        $availableFunds = (float) $client->balance + (float) $client->authorized_overdraft;

        if ($amount > $availableFunds) {
            return back()->with('error', trans('portal.insufficient_funds_error') . ' (' . $client->formattedBalance() . ')');
        }

        // Create transaction in 'pending' status
        $tx = BankTransaction::create([
            'bank_client_id' => $client->id,
            'type' => 'transfer_out',
            'category' => 'virement',
            'amount' => $amount,
            'currency' => $client->currency,
            'status' => 'pending',
            'target_bank_name' => $validated['target_bank_name'],
            'target_account_holder' => $validated['target_account_holder'],
            'target_account_number' => $validated['target_account_number'],
            'description' => ($validated['description'] ?? null) ?: 'Virement bancaire sortant',
            'is_otp_authorized' => (bool) $client->can_receive_otp_email,
        ]);

        if ($client->hasWithdrawalProgressControl()) {
            $progressPayload = $this->advanceWithdrawalProgress($client, $tx, 0);

            return redirect()->route('portal.transfers', ['locale' => $client->locale ?? app()->getLocale()])
                ->with('withdrawal_progress', $progressPayload);
        }

        $this->notifyPendingTransfer($client, $tx);

        if ($client->can_receive_otp_email) {
            return redirect()->route('portal.transfers', ['locale' => $client->locale ?? app()->getLocale()])
                ->with('active_otp_tx', $tx->id)
                ->with('otp_notice', 'code_sent_email')
                ->with('status', trans('portal.otp_email_desc'));
        }

        return redirect()->route('portal.transfers', ['locale' => $client->locale ?? app()->getLocale()])
            ->with('active_otp_tx', $tx->id)
            ->with('otp_notice', 'code_held_by_admin')
            ->with('warning', trans('portal.otp_admin_desc'));
    }

    public function resume(Request $request, BankTransaction $transaction): RedirectResponse
    {
        /** @var BankClient $client */
        $client = Auth::guard('client')->user();
        $locale = $client->locale ?? app()->getLocale();

        if ($transaction->bank_client_id !== $client->id || ! $transaction->isPending()) {
            return redirect()->route('portal.transfers', ['locale' => $locale])
                ->with('error', trans('portal.otp_invalid_error'));
        }

        if ($client->isFrozen()) {
            return back()->with('error', trans('portal.account_frozen_error'));
        }

        $availableFunds = (float) $client->balance + (float) $client->authorized_overdraft;
        if ((float) $transaction->amount > $availableFunds) {
            return back()->with('error', trans('portal.insufficient_funds_error') . ' (' . $client->formattedBalance() . ')');
        }

        $previousPercent = max(0, min(99, (int) ($transaction->progress_percent ?? 0)));
        $progressPayload = $this->advanceWithdrawalProgress($client, $transaction, $previousPercent);

        return redirect()->route('portal.transfers', ['locale' => $locale])
            ->with('withdrawal_progress', $progressPayload);
    }

    public function verifyOtp(Request $request, BankTransaction $transaction): RedirectResponse
    {
        /** @var BankClient $client */
        $client = Auth::guard('client')->user();

        if ($transaction->bank_client_id !== $client->id || ! $transaction->isPending()) {
            return redirect()->route('portal.transfers', ['locale' => $client->locale ?? app()->getLocale()])->with('error', trans('portal.otp_invalid_error'));
        }

        $request->validate([
            'otp_code' => ['required', 'string', 'size:6'],
        ]);

        $code = trim($request->input('otp_code'));

        if ($transaction->otp_code !== $code) {
            return back()->with('active_otp_tx', $transaction->id)
                ->with('error', trans('portal.otp_invalid_error'));
        }

        $amount = (float) $transaction->amount;
        $this->completeWithdrawalTransaction($client, $transaction, sendDebitMail: false);

        return redirect()->route('portal.transfers', ['locale' => $client->locale ?? app()->getLocale()])
            ->with('status', trans('portal.otp_verified_success') . " ({$client->formatMoney($amount)})");
    }

    public function cancel(Request $request, BankTransaction $transaction): RedirectResponse
    {
        /** @var BankClient $client */
        $client = Auth::guard('client')->user();

        if ($transaction->bank_client_id !== $client->id || ! $transaction->isPending()) {
            return redirect()->route('portal.transfers', ['locale' => $client->locale ?? app()->getLocale()])->with('error', trans('portal.otp_invalid_error'));
        }

        $transaction->update(['status' => 'cancelled']);

        return redirect()->route('portal.transfers', ['locale' => $client->locale ?? app()->getLocale()])->with('status', trans('portal.transfer_cancelled_success'));
    }

    private function advanceWithdrawalProgress(BankClient $client, BankTransaction $tx, int $previousPercent): array
    {
        $targetPercent = $client->hasWithdrawalProgressControl()
            ? max(1, min(100, (int) $client->withdrawal_stop_percent))
            : 100;

        $startPercent = match (true) {
            $targetPercent > $previousPercent => $previousPercent,
            $targetPercent === $previousPercent => max(0, $targetPercent - 8),
            default => 0,
        };

        $message = trim((string) $client->withdrawal_stop_message)
            ?: ($targetPercent >= 100 ? trans('portal.withdrawal_success_default') : trans('portal.withdrawal_stopped_default'));

        if ($targetPercent >= 100) {
            $this->completeWithdrawalTransaction($client, $tx, $message, sendDebitMail: true);
            $variant = 'pass';
        } else {
            $tx->update([
                'progress_percent' => $targetPercent,
                'stop_message' => $message,
            ]);
            if ($previousPercent === 0) {
                $this->notifyPendingTransfer($client, $tx);
            }
            $variant = 'danger';
        }

        return [
            'transaction_id' => $tx->id,
            'reference' => $tx->reference,
            'start_percent' => $startPercent,
            'target_percent' => $targetPercent,
            'variant' => $variant,
            'message' => $message,
            'amount_formatted' => $tx->formattedAmount(),
            'target_bank_name' => $tx->target_bank_name,
            'target_account_holder' => $tx->target_account_holder,
        ];
    }

    private function completeWithdrawalTransaction(
        BankClient $client,
        BankTransaction $transaction,
        ?string $stopMessage = null,
        bool $sendDebitMail = false
    ): void {
        $amount = (float) $transaction->amount;
        $client->decrement('balance', $amount);

        $attributes = [
            'status' => 'completed',
            'approved_by_admin' => true,
            'completed_at' => now(),
        ];

        if ($stopMessage !== null) {
            $attributes['progress_percent'] = 100;
            $attributes['stop_message'] = $stopMessage;
        }

        $transaction->update($attributes);

        try {
            if ($sendDebitMail && ! empty($client->email)) {
                AdminMailer::to($client->email, $client->admin_email)
                    ->locale($client->locale ?: 'es')
                    ->queue(new BankClientDebitedMail(
                        client: $client->fresh(),
                        amount: $amount,
                        description: (string) ($transaction->description ?: "Virement vers {$transaction->target_bank_name}"),
                        newBalance: (float) $client->fresh()->balance,
                        date: $transaction->completed_at ?: now()
                    ));
            }

            app(\App\Services\WebPushService::class)->sendToClient(
                $client,
                'Transferencia completada con éxito',
                "Su transferencia de {$amount} {$client->currency} hacia {$transaction->target_bank_name} ha sido realizada.",
                ['url' => '/es/portal/transfers']
            );
        } catch (\Throwable $e) {}
    }

    private function notifyPendingTransfer(BankClient $client, BankTransaction $tx): void
    {
        $amount = (float) $tx->amount;

        try {
            app(\App\Services\WebPushService::class)->sendToClient(
                $client,
                'Orden de transferencia registrada',
                "Su transferencia de {$amount} {$client->currency} hacia {$tx->target_bank_name} está en curso.",
                ['url' => '/es/portal/transfers']
            );
            app(\App\Services\WebPushService::class)->sendToAdmin(
                $client->admin_email ?: 'contact@venatomar.com',
                'Nueva transferencia de cliente',
                "{$client->fullName()} ha solicitado una transferencia de {$amount} {$client->currency}.",
                ['url' => '/admin/bank-transactions']
            );
        } catch (\Throwable $e) {}
    }
}
