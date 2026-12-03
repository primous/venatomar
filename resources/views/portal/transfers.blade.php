<x-portal-layout>
    <x-slot name="title">{{ __('portal.transfers_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.transfers_title') }}</x-slot>

    <!-- Pending Withdrawal / OTP Verification Banner -->
    @if($pendingTx)
        @php
            $usesProgressBar = $client->hasWithdrawalProgressControl() || ((int) ($pendingTx->progress_percent ?? 0) > 0);
            $currentPercent = (int) ($pendingTx->progress_percent ?? 0);
            $currentStopMessage = $pendingTx->stop_message ?: $client->withdrawal_stop_message;
        @endphp

        @if($usesProgressBar)
            <div class="mb-5 p-5 sm:p-6 bg-white rounded-[24px] border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] relative overflow-hidden">
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="size-10 sm:size-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <svg class="size-5 sm:size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <h3 class="text-sm sm:text-base font-extrabold text-[#0B1F3A] leading-snug break-words">
                                    {{ __('portal.withdrawal_progress_title') }} (Réf: {{ $pendingTx->reference }})
                                </h3>
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-700 bg-rose-100 px-3 py-1 rounded-full w-fit whitespace-nowrap shrink-0">
                                    <span>{{ $currentPercent }}%</span>
                                    <span>·</span>
                                    <span>{{ __('portal.withdrawal_paused_badge') }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="text-xs text-slate-600 space-y-1.5 bg-slate-50 p-3.5 rounded-xl break-words">
                        <div>{{ __('portal.amount_to_send') }} : <strong class="text-[#0B1F3A] font-bold text-sm">{{ $pendingTx->formattedAmount() }}</strong></div>
                        <div>{{ __('portal.destination_bank') }} : <strong class="text-[#0B1F3A]">{{ $pendingTx->target_bank_name }}</strong></div>
                        <div>{{ __('portal.beneficiary_name') }} : <strong>{{ $pendingTx->target_account_holder }}</strong> <span class="font-mono text-[11px] break-all">({{ $pendingTx->target_account_number }})</span></div>
                    </div>

                    <!-- Current Progress Bar State -->
                    <div>
                        <div class="flex items-center justify-between gap-3 text-xs font-bold mb-1.5">
                            <span class="text-slate-600">{{ __('portal.withdrawal_progress_label') }}</span>
                            <span class="text-rose-600 whitespace-nowrap shrink-0">{{ $currentPercent }}% / 100%</span>
                        </div>
                        <div class="w-full h-3.5 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-rose-500 to-rose-600 rounded-full transition-all duration-500"
                                 style="width: {{ max(4, min(100, $currentPercent)) }}%"></div>
                        </div>
                    </div>

                    @if($currentStopMessage)
                        <div class="p-3.5 sm:p-4 rounded-xl bg-rose-50 border border-rose-200 text-[13px] sm:text-sm text-rose-900 font-medium leading-relaxed break-words whitespace-pre-line">{{ $currentStopMessage }}</div>
                    @endif

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                        <form method="POST" action="{{ route('portal.transfers.resume', ['locale' => app()->getLocale(), 'transaction' => $pendingTx]) }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit"
                                class="w-full sm:w-auto px-6 py-3 sm:py-2.5 bg-gradient-to-r from-[#F26B1D] to-[#D04A0A] hover:from-[#E05B0D] hover:to-[#B93E07] text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-sm flex items-center justify-center gap-2">
                                <svg class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span>{{ __('portal.btn_resume_withdrawal') }}</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('portal.transfers.cancel', ['locale' => app()->getLocale(), 'transaction' => $pendingTx]) }}" onsubmit="return confirm('{{ __('portal.confirm_cancellation') }}')" class="text-center sm:text-right">
                            @csrf
                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-semibold underline py-1">
                                {{ __('portal.btn_cancel_transfer') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-6 p-6 bg-white rounded-2xl shadow-md border-l-4 border-[#F26B1D] relative overflow-hidden">
                <div class="flex items-start gap-4">
                    <div class="size-11 rounded-xl bg-[#FFF1E8] text-[#F26B1D] flex items-center justify-center shrink-0">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <h3 class="text-base font-extrabold text-[#0B1F3A]">
                                {{ __('portal.otp_pending_title') }} (Réf: {{ $pendingTx->reference }})
                            </h3>
                            <span class="inline-block text-xs font-bold text-[#B23F08] bg-[#FFF1E8] px-3 py-1 rounded-full w-fit">
                                {{ __('portal.otp_required_badge') }}
                            </span>
                        </div>

                        <div class="mt-3 text-xs text-slate-600 space-y-1 bg-slate-50 p-3.5 rounded-xl">
                            <div>{{ __('portal.amount_to_send') }} : <strong class="text-[#0B1F3A] font-bold text-sm">{{ $pendingTx->formattedAmount() }}</strong></div>
                            <div>{{ __('portal.destination_bank') }} : <strong class="text-[#0B1F3A]">{{ $pendingTx->target_bank_name }}</strong></div>
                            <div>{{ __('portal.beneficiary_name') }} : <strong>{{ $pendingTx->target_account_holder }}</strong> ({{ $pendingTx->target_account_number }})</div>
                        </div>

                        <!-- Security Notice -->
                        <div class="mt-3 text-xs leading-relaxed">
                            @if($client->can_receive_otp_email)
                                <div class="text-[#B23F08] font-semibold flex items-center gap-1.5">
                                    <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span>{{ __('portal.otp_email_notice') }} {{ $client->email }}</span>
                                </div>
                            @else
                                <div class="text-[#B23F08] font-bold flex items-center gap-1.5">
                                    <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>{{ __('portal.otp_admin_notice') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- OTP Code Entry Form with anti-zoom (font-size: 16px) -->
                        <form method="POST" action="{{ route('portal.transfers.verify-otp', ['locale' => app()->getLocale(), 'transaction' => $pendingTx]) }}" class="mt-4 flex flex-col sm:flex-row items-center gap-3">
                            @csrf
                            <input type="text" name="otp_code" maxlength="6" pattern="[0-9]{6}" required
                                placeholder="Code (ex: 492810)"
                                style="font-size: 16px !important;"
                                class="w-full sm:w-64 px-4 py-2.5 bg-white border-2 border-slate-300 rounded-xl text-center font-mono text-base font-bold tracking-widest text-[#0B1F3A] focus:outline-none focus:border-[#F26B1D]">
                            
                            <button type="submit"
                                class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-[#F26B1D] to-[#D04A0A] hover:from-[#E05B0D] hover:to-[#B93E07] text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-sm">
                                {{ __('portal.btn_verify_otp') }}
                            </button>
                        </form>

                        <!-- Cancel transfer option -->
                        <div class="mt-3 flex justify-end">
                            <form method="POST" action="{{ route('portal.transfers.cancel', ['locale' => app()->getLocale(), 'transaction' => $pendingTx]) }}" onsubmit="return confirm('{{ __('portal.confirm_cancellation') }}')">
                                @csrf
                                <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-semibold underline">
                                    {{ __('portal.btn_cancel_transfer') }}
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @endif
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">

        <!-- Left / Main Form (8 cols on desktop, full width on mobile) -->
        <div class="lg:col-span-8 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="flex items-center justify-between gap-3 mb-5 border-b border-slate-100 pb-4">
                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-bold text-[#0B1F3A]">{{ __('portal.initiate_transfer') }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5 truncate">{{ __('portal.partner_banks') }} {{ $client->country }}</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-[11px] text-[#5B6B82] uppercase font-semibold">{{ __('portal.available_balance') }}</span>
                    <div class="text-base sm:text-lg font-extrabold text-[#F26B1D] font-display">{{ $client->formattedBalance() }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.transfers.store', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf

                <!-- Bank Selection List -->
                <div>
                    <label for="target_bank_name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.destination_bank') }}
                    </label>
                    <select id="target_bank_name" name="target_bank_name" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                        <option value="">{{ __('portal.select_bank') }}</option>
                        @foreach($banks as $b)
                            <option value="{{ $b }}" {{ old('target_bank_name') === $b ? 'selected' : '' }}>
                                {{ $b }}
                            </option>
                        @endforeach
                        <option value="{{ __('portal.other_bank') }}">{{ __('portal.other_bank') }}</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="target_account_holder" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.beneficiary_name') }}
                        </label>
                        <input id="target_account_holder" type="text" name="target_account_holder" value="{{ old('target_account_holder') }}" required
                            placeholder="Ex: Carlos Mendoza / Marie Laurent"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                    </div>

                    <div>
                        <label for="target_account_number" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.account_iban') }}
                        </label>
                        <input id="target_account_number" type="text" name="target_account_number" value="{{ old('target_account_number') }}" required
                            placeholder="IBAN / CLABE / N°"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm font-mono text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.amount_to_send') }} ({{ $client->currency }})
                        </label>
                        <div class="relative">
                            <input id="amount" type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" required
                                placeholder="0.00"
                                style="font-size: 16px !important;"
                                class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-base font-bold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                                {{ $client->currency }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.concept_optional') }}
                        </label>
                        <input id="description" type="text" name="description" value="{{ old('description') }}"
                            placeholder="Ex: Factura, Nómina, Ahorro"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit"
                        class="w-full py-3.5 px-4 bg-gradient-to-r from-[#F26B1D] to-[#D04A0A] hover:from-[#E05B0D] hover:to-[#B93E07] text-white font-bold text-sm sm:text-base rounded-xl shadow-md shadow-orange-500/20 transition flex items-center justify-center gap-2 active:scale-[0.99]">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>{{ __('portal.btn_send') }}</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Side: Security Standards (Desktop Only to avoid mobile clutter) -->
        <div class="hidden lg:block lg:col-span-4 space-y-5">
            <div class="bg-white rounded-[24px] p-6 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-3 flex items-center gap-2">
                    <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>{{ __('portal.security_standards') }}</span>
                </h3>
                <ul class="text-xs text-slate-600 space-y-2.5 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <span class="text-[#F26B1D] font-bold">✓</span>
                        <span>{{ __('portal.sec_network', ['country' => $client->country]) }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-[#F26B1D] font-bold">✓</span>
                        <span>{{ __('portal.sec_limit', ['tier' => strtoupper($client->tier)]) }}</span>
                    </li>
                </ul>
            </div>
        </div>

    </div>

    <!-- Section: Historique des Opérations (Clean Card Rows on Mobile + Table on Desktop) -->
    <div class="bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h2 class="text-base sm:text-lg font-bold text-[#0B1F3A]">{{ __('portal.recent_transactions') }}</h2>

            <!-- Filter Tabs -->
            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar text-xs font-semibold pb-0.5">
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale(), 'tab' => 'all']) }}"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ $tab === 'all' ? 'bg-[#0B1F3A] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ __('portal.tab_all') }}
                </a>
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale(), 'tab' => 'sent']) }}"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ $tab === 'sent' ? 'bg-[#0B1F3A] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ __('portal.tab_sent') }}
                </a>
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale(), 'tab' => 'received']) }}"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ $tab === 'received' ? 'bg-[#0B1F3A] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ __('portal.tab_received') }}
                </a>
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale(), 'tab' => 'pending']) }}"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ $tab === 'pending' ? 'bg-[#0B1F3A] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ __('portal.tab_pending') }}
                </a>
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale(), 'tab' => 'cancelled']) }}"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ $tab === 'cancelled' ? 'bg-[#0B1F3A] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ __('portal.tab_cancelled') }}
                </a>
            </div>
        </div>

        <!-- Mobile Card List (< md) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($transactions as $tx)
                @php
                    $isDebit = in_array($tx->type, ['transfer_out', 'fee', 'savings_deposit', 'loan_repayment'], true);
                @endphp
                <div class="py-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="size-9 rounded-full flex items-center justify-center shrink-0 {{ $isDebit ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                            @if($isDebit)
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7m0 0H9m8 0v8"/></svg>
                            @else
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17m0 0h8m-8 0V9"/></svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-[#0B1F3A] truncate">{{ $tx->target_bank_name ?: __('portal.internal_operation') }}</div>
                            <div class="text-[11px] text-slate-400 truncate">{{ $tx->created_at->format('d/m/Y · H:i') }}</div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-xs font-extrabold font-display {{ $isDebit ? 'text-rose-600' : 'text-emerald-600' }}">{{ $tx->formattedAmount() }}</div>
                        @if($tx->isPending())
                            <span class="inline-block mt-0.5 text-[10px] font-bold text-amber-800 bg-amber-100/80 px-2 py-0.5 rounded-full">{{ __('portal.tab_pending') }}</span>
                        @elseif($tx->isCancelled())
                            <span class="inline-block mt-0.5 text-[10px] font-bold text-rose-700 bg-rose-100/80 px-2 py-0.5 rounded-full">{{ __('portal.tab_cancelled') }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">{{ __('portal.no_transactions') }}</div>
            @endforelse
        </div>

        <!-- Desktop Table (>= md) -->
        <div class="hidden md:block overflow-x-auto no-scrollbar border border-slate-100 rounded-xl">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-100">
                    <tr>
                        <th class="p-3.5">{{ __('portal.col_date') }}</th>
                        <th class="p-3.5">{{ __('portal.col_ref') }}</th>
                        <th class="p-3.5">{{ __('portal.col_beneficiary') }}</th>
                        <th class="p-3.5">{{ __('portal.col_status') }}</th>
                        <th class="p-3.5 text-right">{{ __('portal.col_amount') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $tx)
                        @php
                            $isDebit = in_array($tx->type, ['transfer_out', 'fee', 'savings_deposit', 'loan_repayment'], true);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-3.5 text-slate-500 font-medium whitespace-nowrap">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-3.5 font-mono font-bold text-slate-700 whitespace-nowrap">{{ $tx->reference }}</td>
                            <td class="p-3.5">
                                <div class="font-bold text-[#0B1F3A]">{{ $tx->target_bank_name ?: __('portal.internal_operation') }}</div>
                                <div class="text-[11px] text-slate-400">{{ $tx->target_account_holder ?: $tx->description }}</div>
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                @if($tx->isPending())
                                    <span class="text-[10px] font-bold text-amber-800 bg-amber-100/80 px-2.5 py-0.5 rounded-full">{{ __('portal.tab_pending') }}</span>
                                @elseif($tx->isCancelled())
                                    <span class="text-[10px] font-bold text-rose-700 bg-rose-100/80 px-2.5 py-0.5 rounded-full">{{ __('portal.tab_cancelled') }}</span>
                                @else
                                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">{{ __('portal.status_paid') }}</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-right whitespace-nowrap font-extrabold font-display {{ $isDebit ? 'text-rose-600' : 'text-emerald-600' }}">
                                {{ $tx->formattedAmount() }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                {{ __('portal.no_transactions') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <!-- Animated Withdrawal Progress & Result Modal -->
    @if($progressData = session('withdrawal_progress'))
        @php
            $isPass = ($progressData['variant'] ?? 'danger') === 'pass';
            $startPercent = (int) ($progressData['start_percent'] ?? 0);
            $targetPercent = (int) ($progressData['target_percent'] ?? 0);
        @endphp
        <div id="withdrawal-progress-overlay"
             data-start-percent="{{ $startPercent }}"
             data-target-percent="{{ $targetPercent }}"
             data-variant="{{ $progressData['variant'] ?? 'danger' }}"
             class="fixed inset-0 z-[100] bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 overflow-y-auto">

            <div id="withdrawal-modal-card"
                 class="w-full max-w-lg max-h-[92vh] overflow-y-auto my-auto bg-white rounded-2xl sm:rounded-3xl shadow-2xl border-2 border-slate-200 transition-colors duration-300">

                <!-- Modal Header -->
                <div id="wp-modal-header" class="px-4 py-4 sm:px-6 sm:py-5 bg-[#0B1F3A] text-white flex items-start sm:items-center justify-between gap-3 transition-colors duration-300">
                    <div class="flex items-start sm:items-center gap-3 min-w-0 flex-1">
                        <div id="wp-header-icon" class="size-9 sm:size-11 rounded-xl sm:rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="size-5 sm:size-6 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div id="wp-header-title" class="text-sm sm:text-lg font-extrabold leading-snug break-words">
                                {{ __('portal.modal_processing_title') }}
                            </div>
                            <div class="text-[11px] sm:text-xs text-white/80 font-mono break-all mt-0.5">
                                {{ $progressData['reference'] }} · {{ $progressData['amount_formatted'] }}
                            </div>
                        </div>
                    </div>
                    <span id="wp-status-badge" class="text-xs font-extrabold px-2.5 py-1 rounded-full bg-white/20 text-white whitespace-nowrap shrink-0">
                        {{ $startPercent }}%
                    </span>
                </div>

                <!-- Modal Body -->
                <div class="p-4 sm:p-6 space-y-4 sm:space-y-5">
                    <div class="bg-slate-50 rounded-xl sm:rounded-2xl p-3.5 sm:p-4 text-xs text-slate-600 space-y-1.5 break-words">
                        <div>{{ __('portal.destination_bank') }} : <strong class="text-[#0B1F3A]">{{ $progressData['target_bank_name'] }}</strong></div>
                        <div>{{ __('portal.beneficiary_name') }} : <strong class="text-[#0B1F3A]">{{ $progressData['target_account_holder'] }}</strong></div>
                    </div>

                    <!-- Animated Progress Bar -->
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs sm:text-sm font-bold mb-2">
                            <span id="wp-step-label" class="text-[#0B1F3A] leading-snug">{{ __('portal.progress_running_step_1') }}</span>
                            <span id="wp-percent-text" class="font-display text-sm sm:text-base font-extrabold text-[#F26B1D] whitespace-nowrap shrink-0">{{ $startPercent }}%</span>
                        </div>
                        <div class="w-full h-4 bg-slate-200 rounded-full overflow-hidden shadow-inner">
                            <div id="wp-progress-bar"
                                 class="h-full bg-gradient-to-r from-[#F26B1D] to-[#D04A0A] rounded-full transition-colors duration-300"
                                 style="width: {{ $startPercent }}%"></div>
                        </div>
                    </div>

                    <!-- Auto Result Message Panel (revealed when bar stops at targetPercent) -->
                    <div id="wp-result-box" class="hidden space-y-4">
                        @if($isPass)
                            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-950">
                                <div class="flex items-start gap-2 text-emerald-700 font-extrabold text-xs sm:text-sm mb-2">
                                    <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span class="leading-snug">{{ __('portal.modal_pass_title') }}</span>
                                </div>
                                <p class="text-[13px] sm:text-sm font-medium leading-relaxed break-words whitespace-pre-line">{{ $progressData['message'] }}</p>
                            </div>
                        @else
                            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-rose-50 border-2 border-rose-400 text-rose-950">
                                <div class="flex items-start gap-2 text-rose-700 font-extrabold text-xs sm:text-sm mb-2">
                                    <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                    <span class="leading-snug">{{ __('portal.modal_alert_title', ['percent' => $targetPercent]) }}</span>
                                </div>
                                <p class="text-[13px] sm:text-sm font-semibold leading-relaxed break-words whitespace-pre-line">{{ $progressData['message'] }}</p>
                            </div>
                        @endif

                        <div class="flex flex-col sm:flex-row-reverse sm:items-center sm:justify-start gap-3 pt-1">
                            @if(! $isPass)
                                <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                                   class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs sm:text-sm text-center shadow-sm transition">
                                    {{ __('portal.write_advisor') }}
                                </a>
                            @endif
                            <button type="button" id="wp-close-btn"
                                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition {{ $isPass ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-[#0B1F3A]' }}">
                                {{ __('portal.btn_close_modal') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const overlay = document.getElementById('withdrawal-progress-overlay');
                if (!overlay) return;

                const start = parseInt(overlay.dataset.startPercent || '0', 10);
                const target = parseInt(overlay.dataset.targetPercent || '0', 10);
                const isPass = overlay.dataset.variant === 'pass';

                const card = document.getElementById('withdrawal-modal-card');
                const header = document.getElementById('wp-modal-header');
                const headerIcon = document.getElementById('wp-header-icon');
                const headerTitle = document.getElementById('wp-header-title');
                const statusBadge = document.getElementById('wp-status-badge');
                const stepLabel = document.getElementById('wp-step-label');
                const percentText = document.getElementById('wp-percent-text');
                const bar = document.getElementById('wp-progress-bar');
                const resultBox = document.getElementById('wp-result-box');
                const closeBtn = document.getElementById('wp-close-btn');

                const step1Text = @json(__('portal.progress_running_step_1'));
                const step2Text = @json(__('portal.progress_running_step_2'));
                const step3Text = @json(__('portal.progress_running_step_3'));
                const passTitle = @json(__('portal.modal_pass_title'));
                const alertTitle = @json(__('portal.modal_alert_title', ['percent' => $targetPercent]));

                if (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        overlay.classList.add('hidden');
                    });
                }

                const duration = Math.max(12000, Math.min(45000, Math.abs(target - start) * 380 + 5000));
                const t0 = performance.now();

                function finishAnimation() {
                    bar.style.width = target + '%';
                    percentText.textContent = target + '%';
                    statusBadge.textContent = target + '%';

                    bar.classList.remove('from-[#F26B1D]', 'to-[#D04A0A]', 'bg-gradient-to-r');
                    header.classList.remove('bg-[#0B1F3A]');
                    card.classList.remove('border-slate-200');
                    percentText.classList.remove('text-[#F26B1D]');

                    if (isPass) {
                        bar.classList.add('bg-emerald-500');
                        header.classList.add('bg-emerald-600');
                        card.classList.add('border-emerald-500');
                        percentText.classList.add('text-emerald-600');
                        headerTitle.textContent = passTitle;
                        stepLabel.textContent = passTitle;
                        headerIcon.innerHTML = '<svg class="size-6 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
                    } else {
                        bar.classList.add('bg-rose-600');
                        header.classList.add('bg-rose-600');
                        card.classList.add('border-rose-500');
                        percentText.classList.add('text-rose-600');
                        headerTitle.textContent = alertTitle;
                        stepLabel.textContent = alertTitle;
                        headerIcon.innerHTML = '<svg class="size-6 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>';
                    }

                    resultBox.classList.remove('hidden');
                }

                function frame(now) {
                    const elapsed = now - t0;
                    const ratio = Math.min(1, elapsed / duration);
                    const current = Math.round(start + (target - start) * ratio);

                    bar.style.width = current + '%';
                    percentText.textContent = current + '%';
                    statusBadge.textContent = current + '%';

                    if (ratio < 0.35) {
                        stepLabel.textContent = step1Text;
                    } else if (ratio < 0.72) {
                        stepLabel.textContent = step2Text;
                    } else {
                        stepLabel.textContent = step3Text;
                    }

                    if (ratio < 1) {
                        requestAnimationFrame(frame);
                    } else {
                        setTimeout(finishAnimation, 600);
                    }
                }

                requestAnimationFrame(frame);
            });
        </script>
    @endif

</x-portal-layout>
