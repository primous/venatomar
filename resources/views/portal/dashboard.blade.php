<x-portal-layout>
    <x-slot name="title">{{ __('portal.all_accounts') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.all_accounts') }}</x-slot>

    <!-- Preserve accessible & test-checked page label -->
    <span class="sr-only">{{ __('portal.all_accounts') }}</span>

    <!-- Mobile Greeting (< md) -->
    <div class="md:hidden mb-3.5 px-0.5">
        <div class="font-display text-lg font-extrabold text-[#0B1F3A] tracking-tight">
            {{ __('portal.welcome_greeting', ['name' => $client->fullName()]) }}
        </div>
    </div>

    <!-- ROW 1: Two Asymmetric Bento Hero Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Left Hero Card: Primary Account & Actions (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] flex flex-col justify-between">
            <!-- Top Metadata Row -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="bg-[#F5F7FA] p-1 rounded-full inline-flex items-center gap-1">
                    <span class="px-3 py-1 rounded-full bg-white text-[#0B1F3A] font-bold text-xs shadow-xs">
                        {{ $client->currency }}
                    </span>
                    <span class="px-2.5 py-1 text-[#5B6B82] font-semibold text-xs">
                        {{ $client->country_code ?: strtoupper(app()->getLocale()) }}
                    </span>
                </div>

                <div class="text-right">
                    <div class="text-[11px] font-medium text-[#5B6B82]">{{ __('portal.account_number_label') }}</div>
                    <div class="font-mono font-bold text-xs sm:text-sm text-[#0B1F3A]">{{ $client->account_number }}</div>
                </div>
            </div>

            <!-- Middle Hero Balance -->
            <div class="my-5 sm:my-7" x-data="{ hideBalance: false }">
                <div class="text-xs sm:text-sm font-medium text-[#5B6B82] mb-1">
                    {{ __('portal.available_balance') }}
                </div>
                <div class="flex items-center gap-3">
                    <div class="font-display text-[clamp(2rem,4vw,2.75rem)] leading-[1.1] font-extrabold tracking-tight text-[#0B1F3A] tabular-nums">
                        <span x-show="!hideBalance">{{ $client->formattedBalance() }}</span>
                        <span x-show="hideBalance" x-cloak>••••••••</span>
                    </div>
                    <button type="button" @click="hideBalance = !hideBalance"
                        class="size-8 rounded-full bg-[#F5F7FA] hover:bg-[#E3E8EF] text-[#5B6B82] flex items-center justify-center transition shrink-0"
                        aria-label="Afficher / Masquer le solde">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Bottom Actions Row -->
            <div class="flex items-center justify-between gap-3 pt-1">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                        class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-full bg-[#0B1F3A] hover:bg-[#122A4E] text-white font-bold text-xs sm:text-sm transition">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span>{{ __('portal.make_transfer') }}</span>
                    </a>

                    <a href="{{ route('portal.documents.rib', ['locale' => app()->getLocale()]) }}"
                        class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-full bg-white border border-[#E3E8EF] hover:border-[#0B1F3A]/30 text-[#0B1F3A] font-semibold text-xs sm:text-sm transition">
                        <svg class="size-4 text-[#5B6B82]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>{{ __('portal.view_iban') }}</span>
                    </a>

                    <a href="{{ route('portal.documents', ['locale' => app()->getLocale()]) }}"
                        class="size-10 rounded-full bg-[#F5F7FA] hover:bg-[#FFF1E8] text-[#0B1F3A] hover:text-[#B23F08] hidden sm:inline-flex items-center justify-center transition"
                        title="{{ __('portal.view_virtual_card') }}">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <line x1="2" y1="10" x2="22" y2="10"/>
                        </svg>
                    </a>
                </div>

                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                   class="size-11 sm:size-12 rounded-full bg-[#F26B1D] hover:bg-[#D04A0A] text-white flex items-center justify-center shadow-md shadow-[#F26B1D]/25 transition shrink-0"
                   title="{{ __('portal.make_transfer') }}">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7m0 0H9m8 0v8"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Right Hero Card: Highlight Account Tier & Savings/Loan Summary (5 cols) -->
        <div class="lg:col-span-5 rounded-[24px] p-5 sm:p-7 bg-gradient-to-br from-[#F26B1D] to-[#D04A0A] text-white shadow-[0_8px_28px_rgba(242,107,29,0.22)] relative overflow-hidden flex flex-col justify-between">
            <!-- Subtle decorative star watermark -->
            <svg class="absolute -right-8 -top-6 size-48 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z"/>
            </svg>

            <div class="relative z-10 flex items-center justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#0B1F3A] text-white text-[11px] font-extrabold tracking-wider uppercase">
                    <span>{{ strtoupper($client->tier ?: 'STANDARD') }}</span>
                    <svg class="size-3.5 text-[#F26B1D]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z"/>
                    </svg>
                </span>

                <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}"
                   class="size-9 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition"
                   title="{{ __('portal.loans_title') }}">
                    <svg class="size-4" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="6" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="18" cy="12" r="1.5"/>
                    </svg>
                </a>
            </div>

            <div class="relative z-10 my-4 sm:my-5">
                <div class="text-xs sm:text-sm font-medium text-white/85">
                    {{ $loan ? __('portal.remaining_capital') : __('portal.savings_balance_label') }}
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <div class="font-display text-2xl sm:text-3xl font-extrabold text-white tracking-tight tabular-nums">
                        {{ $loan ? $loan->formattedRemaining() : $client->formattedSavingsBalance() }}
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-white text-[#B23F08] text-[11px] font-extrabold">
                        {{ $loan ? $loan->interest_rate . '% TAE' : '+3,20%' }}
                    </span>
                </div>
            </div>

            <div class="relative z-10 grid grid-cols-2 gap-3">
                <div class="rounded-2xl bg-white/15 border border-white/20 p-3.5">
                    <div class="text-[11px] text-white/80 font-medium truncate">
                        {{ $loan ? __('portal.monthly_payment') : __('portal.authorized_overdraft') }}
                    </div>
                    <div class="text-sm sm:text-base font-extrabold text-white mt-1 tabular-nums">
                        {{ $loan ? $loan->formattedMonthly() : $client->formatMoney($client->authorized_overdraft) }}
                    </div>
                </div>

                <a href="{{ route('portal.documents', ['locale' => app()->getLocale()]) }}" class="rounded-2xl bg-white/15 hover:bg-white/20 border border-white/20 p-3.5 transition block">
                    <div class="text-[11px] text-white/80 font-medium truncate">{{ __('portal.nav_cards') }} · IBAN</div>
                    <div class="text-sm sm:text-base font-extrabold text-white mt-1 font-mono">
                        •••• {{ substr($client->iban, -4) }}
                    </div>
                </a>
            </div>
        </div>

    </div>

    <!-- ROW 2: Three Balanced Bento Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5 mt-5">

        <!-- Card 1: Outgoing / Transfer Donut Summary (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-[24px] p-5 sm:p-6 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-[#0B1F3A]">{{ __('portal.tab_sent') }}</h2>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#F5F7FA] text-[11px] font-semibold text-[#5B6B82]">
                    {{ now()->format('m/Y') }}
                </span>
            </div>

            @php
                $circumference = 2 * pi() * 44; // ~276.46
                $dashOffset = $circumference * (1 - ($debitShare / 100));
            @endphp
            <div class="relative size-36 mx-auto my-4 flex items-center justify-center">
                <svg class="size-full -rotate-90" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="44" fill="none" stroke="#E3E8EF" stroke-width="9"/>
                    <circle cx="50" cy="50" r="44" fill="none" stroke="#F26B1D" stroke-width="9"
                        stroke-linecap="round"
                        stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                        stroke-dashoffset="{{ number_format($dashOffset, 2, '.', '') }}"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-2">
                    <div class="font-display text-base font-extrabold text-[#0B1F3A] tabular-nums leading-tight">
                        {{ $client->formatMoney($totalOut) }}
                    </div>
                    <div class="text-[11px] font-bold text-[#F26B1D] mt-0.5">{{ $debitShare }}%</div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 text-xs">
                <div>
                    <div class="text-[11px] text-[#5B6B82]">{{ __('portal.tab_received') }}</div>
                    <div class="font-bold text-[#0B1F3A] mt-0.5 tabular-nums">{{ $client->formatMoney($totalIn) }}</div>
                </div>
                <div class="text-right">
                    <div class="text-[11px] text-[#5B6B82]">{{ __('portal.status_paid') }}</div>
                    <div class="font-bold text-[#0B1F3A] mt-0.5 tabular-nums">{{ $completedCount }}</div>
                </div>
            </div>
        </div>

        <!-- Card 2: Credits / Balance Allocation Bars (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-[24px] p-5 sm:p-6 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-[#0B1F3A] truncate">
                        {{ $loan ? $loan->title : __('portal.credits_and_loans') }}
                    </h2>
                </div>
                <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}" class="text-[11px] font-bold text-[#B23F08] bg-[#FFF1E8] px-2.5 py-1 rounded-full whitespace-nowrap shrink-0">
                    {{ $loan ? __('portal.active_loan') : __('portal.nav_loans') }}
                </a>
            </div>

            <div class="my-4">
                <div class="font-display text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight tabular-nums">
                    {{ $loan ? $loan->formattedRemaining() : $client->formatMoney($totalIn + (float) $client->balance) }}
                </div>
                <div class="text-[11px] text-[#5B6B82] mt-1">
                    {{ $loan ? $loan->term_months . ' ' . (trans('admin.months', [], app()->getLocale()) ?: 'meses') . ' · ' . $loan->formattedMonthly() . ' ' . __('portal.per_month') : __('portal.loan_interest_desc') }}
                </div>
            </div>

            @php
                $checkingVal = max(0, (float) $client->balance);
                $savingsVal = max(0, (float) $client->savings_balance);
                $loanVal = $loan ? max(0, (float) $loan->remaining_amount) : max(0, $totalIn);
                $maxBar = max(1, $checkingVal, $savingsVal, $loanVal);
                $checkingPct = (int) min(100, max(12, round(($checkingVal / $maxBar) * 100)));
                $savingsPct = $savingsVal > 0 ? (int) min(100, max(12, round(($savingsVal / $maxBar) * 100))) : 8;
                $loanPct = $loanVal > 0 ? (int) min(100, max(12, round(($loanVal / $maxBar) * 100))) : 8;
            @endphp

            <div class="space-y-3 text-xs">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[#5B6B82] truncate">{{ __('portal.checking_balance_label') }}</span>
                        <span class="font-bold text-[#0B1F3A] tabular-nums">{{ $client->formattedBalance() }}</span>
                    </div>
                    <div class="h-2 w-full bg-[#F5F7FA] rounded-full overflow-hidden">
                        <div class="h-full bg-[#F26B1D] rounded-full" style="width: {{ $checkingPct }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[#5B6B82] truncate">{{ __('portal.savings_balance_label') }}</span>
                        <span class="font-bold text-[#0B1F3A] tabular-nums">{{ $client->formattedSavingsBalance() }}</span>
                    </div>
                    <div class="h-2 w-full bg-[#F5F7FA] rounded-full overflow-hidden">
                        <div class="h-full bg-[#0B1F3A] rounded-full" style="width: {{ $savingsPct }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[#5B6B82] truncate">{{ $loan ? __('portal.remaining_capital') : __('portal.tab_received') }}</span>
                        <span class="font-bold text-[#0B1F3A] tabular-nums">{{ $loan ? $loan->formattedRemaining() : $client->formatMoney($totalIn) }}</span>
                    </div>
                    <div class="h-2 w-full bg-[#F5F7FA] rounded-full overflow-hidden">
                        <div class="h-full bg-[#5B6B82] rounded-full" style="width: {{ $loanPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Recent Transactions Card (4 cols) -->
        <div class="md:col-span-2 lg:col-span-4 bg-white rounded-[24px] p-5 sm:p-6 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-[#0B1F3A]">{{ __('portal.recent_transactions') }}</h2>
                </div>
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                   class="size-8 rounded-full bg-[#F5F7FA] hover:bg-[#FFF1E8] text-[#5B6B82] hover:text-[#B23F08] flex items-center justify-center transition"
                   title="{{ __('portal.view_all_history') }}">
                    <svg class="size-4" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="6" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="18" cy="12" r="1.5"/>
                    </svg>
                </a>
            </div>

            <!-- Highlighted Pending / Paused Withdrawal Action Card (like Payment Confirmation row in reference) -->
            @if(!empty($pendingTx))
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                   class="mb-3 p-3 rounded-2xl border border-[#F26B1D]/30 bg-[#FFF1E8]/55 hover:bg-[#FFF1E8] flex items-center justify-between gap-3 transition">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="size-9 rounded-full bg-white text-[#F26B1D] flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-[#0B1F3A] truncate">{{ $pendingTx->target_bank_name }} · {{ $pendingTx->formattedAmount() }}</div>
                            <div class="text-[11px] font-semibold text-[#B23F08] truncate">{{ (int) ($pendingTx->progress_percent ?? 0) }}% · {{ __('portal.btn_resume_withdrawal') }}</div>
                        </div>
                    </div>
                    <span class="size-8 rounded-full bg-[#F26B1D] text-white flex items-center justify-center shrink-0">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                </a>
            @endif

            <div class="divide-y divide-slate-100 flex-1">
                @forelse($transactions->take(4) as $tx)
                    @php
                        $isDebit = in_array($tx->type, ['transfer_out', 'fee', 'savings_deposit', 'loan_repayment'], true);
                    @endphp
                    <div class="py-3 first:pt-1 last:pb-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="size-9 rounded-full bg-[#F5F7FA] flex items-center justify-center shrink-0 {{ $isDebit ? 'text-[#C8322B]' : 'text-[#10B981]' }}">
                                @if($isDebit)
                                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7m0 0H9m8 0v8"/>
                                    </svg>
                                @else
                                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17m0 0h8m-8 0V9"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-[#0B1F3A] truncate">
                                    {{ $tx->target_bank_name ?: ($tx->type === 'transfer_in' ? __('portal.transfer_received') : __('portal.transfer_sent')) }}
                                </div>
                                <div class="text-[11px] text-[#5B6B82] truncate">
                                    {{ $tx->created_at->format('d/m/Y · H:i') }}
                                </div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-xs font-extrabold tabular-nums {{ $isDebit ? 'text-[#C8322B]' : 'text-[#10B981]' }}">
                                {{ $tx->formattedAmount() }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-[#5B6B82]">
                        {{ __('portal.no_transactions') }}
                    </div>
                @endforelse
            </div>

            <div class="pt-3 mt-2 border-t border-slate-100 text-right">
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}" class="text-xs font-bold text-[#F26B1D] hover:text-[#D04A0A] transition">
                    {{ __('portal.view_all_history') }} →
                </a>
            </div>
        </div>

    </div>

</x-portal-layout>
