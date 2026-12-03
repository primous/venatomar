<x-portal-layout>
    <x-slot name="title">{{ __('portal.loans_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.loans_title') }}</x-slot>

    <!-- ROW 1: Balance vs Financing Hero Bento Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                    <h2 class="text-sm sm:text-base font-bold text-[#0B1F3A]">{{ __('portal.checking_balance_label') }}</h2>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#F5F7FA] text-[11px] font-bold text-[#5B6B82]">
                    {{ __('portal.instant_247') }}
                </span>
            </div>

            <div class="my-4">
                <div class="font-display text-3xl font-extrabold text-[#0B1F3A] tracking-tight tabular-nums">
                    {{ $client->formattedBalance() }}
                </div>
            </div>

            <div class="rounded-2xl bg-[#F5F7FA] p-3.5 flex items-center justify-between text-xs">
                <span class="text-[#5B6B82] font-medium">{{ __('portal.savings_balance_label') }}</span>
                <span class="font-extrabold text-[#F26B1D] tabular-nums">{{ $client->formattedSavingsBalance() }}</span>
            </div>
        </div>

        <div class="lg:col-span-6 rounded-[24px] p-5 sm:p-7 bg-gradient-to-br from-[#F26B1D] to-[#D04A0A] text-white shadow-[0_8px_28px_rgba(242,107,29,0.22)] relative overflow-hidden flex flex-col justify-between">
            <svg class="absolute -right-8 -top-6 size-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z"/>
            </svg>

            <div class="relative z-10 flex items-center justify-between gap-2">
                <span class="px-3.5 py-1 rounded-full bg-[#0B1F3A] text-white text-[11px] font-extrabold tracking-wider uppercase">
                    {{ $activeLoan ? __('portal.active_loan') : __('portal.loan_interest_indicative') }}
                </span>
                @if($activeLoan)
                    <span class="text-xs font-mono text-white/85">{{ $activeLoan->reference }}</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full bg-white text-[#B23F08] text-[11px] font-extrabold">3,50% TAE</span>
                @endif
            </div>

            <div class="relative z-10 my-4">
                <div class="text-xs text-white/85 font-medium">
                    {{ $activeLoan ? $activeLoan->title : __('portal.credits_and_loans') }}
                </div>
                <div class="font-display text-2xl sm:text-3xl font-extrabold text-white tracking-tight tabular-nums mt-1">
                    {{ $activeLoan ? $activeLoan->formattedRemaining() : $client->formattedSavingsBalance() }}
                </div>
            </div>

            <div class="relative z-10 grid grid-cols-2 gap-3 text-xs">
                <div class="rounded-2xl bg-white/15 border border-white/20 p-3">
                    <div class="text-[11px] text-white/80">{{ $activeLoan ? __('portal.monthly_payment') : __('portal.loan_interest_indicative') }}</div>
                    <div class="font-extrabold text-white mt-0.5 tabular-nums">{{ $activeLoan ? $activeLoan->formattedMonthly() : '3,50% TAE' }}</div>
                </div>
                <div class="rounded-2xl bg-white/15 border border-white/20 p-3">
                    <div class="text-[11px] text-white/80">{{ $activeLoan ? __('portal.next_due_date') : __('portal.free_management') }}</div>
                    <div class="font-extrabold text-white mt-0.5">{{ $activeLoan && $activeLoan->next_payment_date ? $activeLoan->next_payment_date->format('d/m/Y') : '0,00 ' . $client->currency }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Loan Schedule (when active) -->
    @if($activeLoan)
        <div class="bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] mb-5">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-[#0B1F3A] truncate">
                        {{ __('portal.repayment_schedule_title') }}
                    </h3>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#FFF1E8] text-[#B23F08] text-xs font-bold whitespace-nowrap shrink-0">
                    {{ $activeLoan->term_months }} {{ trans('admin.months', [], app()->getLocale()) ?: 'meses' }}
                </span>
            </div>

            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5F7FA] text-[#5B6B82] font-semibold">
                        <tr>
                            <th class="p-3 rounded-l-xl">N°</th>
                            <th class="p-3">{{ __('portal.due_date_col') }}</th>
                            <th class="p-3">{{ __('portal.monthly_payment') }}</th>
                            <th class="p-3 hidden sm:table-cell">{{ __('portal.remaining_capital') }}</th>
                            <th class="p-3 hidden sm:table-cell">{{ __('portal.interest_rate_col') }}</th>
                            <th class="p-3 text-right rounded-r-xl">{{ __('portal.status_col') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php
                            $loanSchedules = $activeLoan->repayments ?? collect();
                        @endphp
                        @forelse($loanSchedules as $sch)
                            <tr class="hover:bg-[#F5F7FA]/60 transition">
                                <td class="p-3 font-bold text-[#0B1F3A]">#{{ $sch->installment_number }}</td>
                                <td class="p-3 text-[#5B6B82] whitespace-nowrap">{{ $sch->due_date ? $sch->due_date->format('d/m/Y') : '-' }}</td>
                                <td class="p-3 font-extrabold text-[#0B1F3A] tabular-nums whitespace-nowrap">{{ $client->formatMoney($sch->amount ?? $sch->monthly_payment ?? 0) }}</td>
                                <td class="p-3 text-[#5B6B82] tabular-nums hidden sm:table-cell">{{ $client->formatMoney($sch->principal_amount ?? 0) }}</td>
                                <td class="p-3 text-[#5B6B82] tabular-nums hidden sm:table-cell">{{ $client->formatMoney($sch->interest_amount ?? 0) }}</td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    @if(($sch->status ?? '') === 'paid')
                                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                                            {{ __('portal.status_paid') }}
                                        </span>
                                    @else
                                        <span class="text-[10px] font-bold text-[#5B6B82] bg-[#F5F7FA] px-2.5 py-0.5 rounded-full">
                                            {{ __('portal.status_pending') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-[#5B6B82]">
                                    {{ __('portal.no_transactions') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- ROW 2: Savings Transfer & Express Financing Forms -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Panel 1: Internal Savings Transfer -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-bold text-[#0B1F3A] truncate">{{ __('portal.internal_transfer_title') }}</h2>
                    <p class="text-[11px] text-[#5B6B82] truncate">{{ __('portal.internal_transfer_desc') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.loans.savings-transfer', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#5B6B82] mb-1.5">{{ __('portal.transfer_direction') }}</label>
                    <select name="direction" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                        <option value="to_savings">{{ __('portal.checking_to_savings') }}</option>
                        <option value="from_savings">{{ __('portal.savings_to_checking') }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#5B6B82] mb-1.5">{{ __('portal.amount_to_transfer') }} ({{ $client->currency }})</label>
                    <input type="number" step="0.01" min="1" name="amount" required placeholder="0.00"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-base font-extrabold text-[#0B1F3A] tabular-nums focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div class="pt-1">
                    <button type="submit"
                        class="w-full sm:w-auto px-7 py-3 rounded-full bg-[#0B1F3A] hover:bg-[#122A4E] text-white font-bold text-xs sm:text-sm transition inline-flex items-center justify-center gap-2 active:scale-[0.99]">
                        <span>{{ __('portal.btn_internal_transfer') }}</span>
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Panel 2: Loan Request Form -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="size-9 rounded-full bg-[#FFF1E8] text-[#F26B1D] flex items-center justify-center shrink-0">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-bold text-[#0B1F3A] truncate">{{ __('portal.request_loan_title') }}</h2>
                    <p class="text-[11px] text-[#5B6B82] truncate">{{ __('portal.request_loan_desc') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.loans.apply', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="title" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                        {{ __('portal.loan_title_field') }}
                    </label>
                    <input id="title" type="text" name="title" value="{{ old('title', __('portal.loan_title_default')) }}" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="amount" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                            {{ __('portal.loan_amount_field') }} ({{ $client->currency }})
                        </label>
                        <input id="amount" type="number" step="100" min="500" max="500000" name="amount" value="{{ old('amount', 5000) }}" required
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-base font-extrabold text-[#0B1F3A] tabular-nums focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                    </div>

                    <div>
                        <label for="term_months" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                            {{ __('portal.loan_term_field') }}
                        </label>
                        <select id="term_months" name="term_months" required
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                            <option value="12">12 {{ __('portal.loan_term_months') }}</option>
                            <option value="24" selected>24 {{ __('portal.loan_term_months') }}</option>
                            <option value="36">36 {{ __('portal.loan_term_months') }}</option>
                            <option value="48">48 {{ __('portal.loan_term_months') }}</option>
                            <option value="60">60 {{ __('portal.loan_term_months') }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="project_description" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                        {{ __('portal.loan_details_field') }}
                    </label>
                    <textarea id="project_description" name="project_description" rows="2"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">{{ old('project_description') }}</textarea>
                </div>

                <div class="pt-1">
                    <button type="submit"
                        class="w-full sm:w-auto px-7 py-3 rounded-full bg-[#F26B1D] hover:bg-[#D04A0A] text-white font-bold text-xs sm:text-sm transition shadow-sm inline-flex items-center justify-center gap-2 active:scale-[0.99]">
                        <span>{{ __('portal.btn_submit_loan') }}</span>
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </button>
                </div>
            </form>
        </div>

    </div>

</x-portal-layout>
