<x-portal-layout>
    <x-slot name="title">{{ __('portal.all_accounts') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.welcome_greeting', ['name' => mb_strtoupper($client->fullName())]) }}</x-slot>

    <!-- Hidden accessibility/test heading preserving portal.all_accounts label -->
    <span class="sr-only">{{ __('portal.all_accounts') }}</span>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

        <!-- Main Column (8 cols on Desktop, Full Width on Mobile) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Primary Balance Card (Clean & Uncluttered) -->
            <div class="bg-white rounded-2xl p-5 sm:p-7 shadow-[0_2px_16px_rgba(11,31,58,0.06)]">
                <div class="flex items-center justify-between gap-2 text-xs text-[#5B6B82]">
                    <div class="flex items-center gap-1.5 font-semibold">
                        <span>{{ __('portal.available_balance') }}</span>
                        <svg class="size-4 text-[#F26B1D]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm-1 13.5l-3.5-3.5 1.41-1.41L11 12.67l4.59-4.59L17 9.5l-6 6z"/>
                        </svg>
                    </div>
                    <span class="font-mono text-[11px] text-slate-400">N° {{ $client->account_number }}</span>
                </div>

                <div class="mt-2.5 text-3xl sm:text-4xl font-extrabold text-[#0B1F3A] tracking-tight font-display">
                    {{ $client->formattedBalance() }}
                </div>

                @if((float) $client->savings_balance > 0 || (float) $client->authorized_overdraft > 0)
                    <div class="mt-2.5 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                        @if((float) $client->savings_balance > 0)
                            <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FFF1E8] text-[#B23F08] font-semibold hover:bg-[#FFE3D1] transition">
                                <span>{{ __('portal.savings_balance_label') }} : {{ $client->formattedSavingsBalance() }}</span>
                            </a>
                        @endif
                        @if((float) $client->authorized_overdraft > 0)
                            <span>{{ __('portal.authorized_overdraft') }} : {{ $client->formatMoney($client->authorized_overdraft) }}</span>
                        @endif
                    </div>
                @endif

                <!-- 3 Clean Quick Action Pills -->
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('portal.documents.rib', ['locale' => app()->getLocale()]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F5F7FA] hover:bg-slate-200/70 text-[#0B1F3A] font-semibold text-xs sm:text-sm transition">
                        <svg class="size-4 text-[#5B6B82]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                        </svg>
                        <span>{{ __('portal.view_iban') }}</span>
                    </a>

                    <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#FFF1E8] hover:bg-[#FFE3D1] text-[#B23F08] font-bold text-xs sm:text-sm transition">
                        <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>{{ __('portal.make_transfer') }}</span>
                    </a>

                    <a href="{{ route('portal.documents', ['locale' => app()->getLocale()]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#F5F7FA] hover:bg-slate-200/70 text-[#0B1F3A] font-semibold text-xs sm:text-sm transition">
                        <svg class="size-4 text-[#5B6B82]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <line x1="2" y1="10" x2="22" y2="10"/>
                        </svg>
                        <span>{{ __('portal.view_virtual_card') }}</span>
                    </a>
                </div>
            </div>

            <!-- Slim Pending Withdrawal Banner (Only shown when a pending withdrawal exists) -->
            @if(!empty($pendingTx))
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                   class="block bg-rose-50 hover:bg-rose-100/70 border border-rose-200 rounded-2xl p-4 transition">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="size-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs sm:text-sm font-bold text-rose-900 truncate">
                                    {{ __('portal.withdrawal_progress_title') }} ({{ (int) ($pendingTx->progress_percent ?? 0) }}%)
                                </div>
                                <div class="text-[11px] text-rose-700 truncate">
                                    {{ $pendingTx->formattedAmount() }} · {{ $pendingTx->target_bank_name }}
                                </div>
                            </div>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-bold whitespace-nowrap shrink-0">
                            {{ __('portal.btn_resume_withdrawal') }}
                        </span>
                    </div>
                </a>
            @endif

            <!-- Active Loan Card (Only shown when the client actually has an active loan) -->
            @if($loan)
                <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-[0_2px_16px_rgba(11,31,58,0.06)]">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-[#0B1F3A] truncate">{{ $loan->title }}</div>
                            <div class="text-xs text-slate-400 font-mono mt-0.5">
                                Ref. {{ $loan->reference }} · {{ $loan->term_months }} {{ trans('admin.months', [], app()->getLocale()) ?: 'meses' }}
                            </div>
                        </div>
                        <span class="text-xs font-bold text-[#B23F08] bg-[#FFF1E8] px-3 py-1 rounded-full whitespace-nowrap shrink-0">
                            {{ __('portal.active_loan') }}
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <div class="text-[11px] text-[#5B6B82] font-semibold uppercase">{{ __('portal.remaining_capital') }}</div>
                            <div class="text-lg sm:text-xl font-extrabold text-[#0B1F3A] font-display mt-0.5">{{ $loan->formattedRemaining() }}</div>
                        </div>
                        <div class="p-3 bg-[#FFF1E8] rounded-xl">
                            <div class="text-[11px] text-[#B23F08] font-semibold uppercase">{{ __('portal.monthly_payment') }}</div>
                            <div class="text-lg sm:text-xl font-extrabold text-[#F26B1D] font-display mt-0.5">
                                {{ $loan->formattedMonthly() }} <span class="text-[11px] font-normal text-slate-500">{{ __('portal.per_month') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold">
                        <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}" class="text-[#F26B1D] hover:text-[#D04A0A] transition">
                            {{ __('portal.consult_schedule') }} →
                        </a>
                        @if($loan->next_payment_date)
                            <span class="text-slate-400">{{ $loan->next_payment_date->format('d/m/Y') }}</span>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Recent Transactions (5 Latest Items) -->
            <div class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <h2 class="text-base sm:text-lg font-bold text-[#0B1F3A] tracking-tight flex items-center gap-2">
                        <svg class="size-4 text-[#5B6B82]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                        </svg>
                        <span>{{ __('portal.recent_transactions') }}</span>
                    </h2>
                    <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}" class="text-xs font-bold text-[#F26B1D] hover:text-[#D04A0A] transition whitespace-nowrap">
                        {{ __('portal.view_all_history') }} →
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_2px_16px_rgba(11,31,58,0.06)] divide-y divide-slate-100 overflow-hidden">
                    @forelse($transactions as $tx)
                        @php
                            $isDebit = in_array($tx->type, ['transfer_out', 'fee', 'savings_deposit', 'loan_repayment'], true);
                        @endphp
                        <div class="p-4 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="size-10 rounded-full flex items-center justify-center shrink-0 {{ $isDebit ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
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
                                    <div class="text-xs sm:text-sm font-bold text-[#0B1F3A] truncate">
                                        {{ $tx->target_bank_name ?: ($tx->type === 'transfer_in' ? __('portal.transfer_received') : __('portal.transfer_sent')) }}
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5 truncate">
                                        {{ $tx->created_at->format('d/m/Y · H:i') }}
                                        @if($tx->target_account_holder)
                                            · {{ $tx->target_account_holder }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <div class="text-xs sm:text-sm font-extrabold font-display {{ $isDebit ? 'text-rose-600' : 'text-emerald-600' }}">
                                    {{ $tx->formattedAmount() }}
                                </div>
                                @if($tx->isPending())
                                    <span class="inline-block mt-0.5 text-[10px] font-bold text-amber-800 bg-amber-100/80 px-2 py-0.5 rounded-full">
                                        {{ __('portal.tab_pending') }}
                                    </span>
                                @elseif($tx->isCancelled())
                                    <span class="inline-block mt-0.5 text-[10px] font-bold text-rose-700 bg-rose-100/80 px-2 py-0.5 rounded-full">
                                        {{ __('portal.tab_cancelled') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">
                            {{ __('portal.no_transactions') }}
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Slim Sidebar Column (4 cols on Desktop, Secondary on Mobile) -->
        <div class="lg:col-span-4 space-y-5">

            <!-- Dedicated Advisor Card -->
            <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-[0_2px_16px_rgba(11,31,58,0.06)]">
                <div class="mb-3">
                    <div class="text-[10px] uppercase font-bold text-[#F26B1D] tracking-wider">{{ __('portal.dedicated_advisor') }}</div>
                    <div class="text-sm font-bold text-[#0B1F3A] mt-0.5">{{ __('portal.management_firm') }}</div>
                    <div class="text-xs text-slate-400">{{ __('portal.madrid_central') }}</div>
                </div>

                <div class="space-y-1.5 text-xs text-slate-600 mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="truncate">{{ $client->admin_email ?: 'contact@venatomar.com' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ __('portal.advisor_hours') }}</span>
                    </div>
                </div>

                <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}" class="w-full py-2.5 bg-[#FFF1E8] hover:bg-[#FFE3D1] text-[#B23F08] font-bold text-xs rounded-xl transition flex items-center justify-center gap-1.5">
                    <span>{{ __('portal.write_advisor') }}</span>
                </a>
            </div>

        </div>

    </div>

</x-portal-layout>
