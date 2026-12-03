<x-portal-layout>
    <x-slot name="title">{{ __('portal.loans_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.loans_title') }}</x-slot>

    <!-- Active Loan & Amortization Schedule First (if active) -->
    @if($activeLoan)
        <div class="bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] mb-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-4 mb-4 gap-3">
                <div>
                    <span class="text-[11px] font-bold text-[#B23F08] bg-[#FFF1E8] px-3 py-1 rounded-full uppercase tracking-wide">
                        {{ __('portal.active_loan') }}
                    </span>
                    <h2 class="text-base sm:text-xl font-extrabold text-[#0B1F3A] font-display mt-2">
                        {{ $activeLoan->title }}
                    </h2>
                    <div class="text-xs text-slate-400 font-mono mt-0.5">
                        {{ __('portal.col_ref') }} {{ $activeLoan->reference }} · {{ $client->formatMoney($activeLoan->amount) }}
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:text-right">
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <div class="text-[10px] font-bold text-slate-500 uppercase">{{ __('portal.remaining_capital') }}</div>
                        <div class="text-sm sm:text-lg font-extrabold text-[#0B1F3A] font-display mt-0.5">{{ $activeLoan->formattedRemaining() }}</div>
                    </div>
                    <div class="p-3 bg-[#FFF1E8] rounded-xl">
                        <div class="text-[10px] font-bold text-[#B23F08] uppercase">{{ __('portal.monthly_payment') }}</div>
                        <div class="text-sm sm:text-lg font-extrabold text-[#F26B1D] font-display mt-0.5">{{ $activeLoan->formattedMonthly() }}</div>
                    </div>
                </div>
            </div>

            <h3 class="text-xs font-bold uppercase tracking-wider text-[#5B6B82] mb-3">
                {{ __('portal.repayment_schedule_title') }}
            </h3>

            <div class="overflow-x-auto no-scrollbar border border-slate-100 rounded-xl">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-100">
                        <tr>
                            <th class="p-3">N°</th>
                            <th class="p-3">{{ __('portal.due_date_col') }}</th>
                            <th class="p-3">{{ __('portal.monthly_payment') }}</th>
                            <th class="p-3 hidden sm:table-cell">{{ __('portal.remaining_capital') }}</th>
                            <th class="p-3 hidden sm:table-cell">{{ __('portal.interest_rate_col') }}</th>
                            <th class="p-3 text-right">{{ __('portal.status_col') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php
                            $loanSchedules = $activeLoan->repayments ?? collect();
                        @endphp
                        @forelse($loanSchedules as $sch)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-3 font-bold text-slate-700">#{{ $sch->installment_number }}</td>
                                <td class="p-3 text-slate-500 whitespace-nowrap">{{ $sch->due_date ? $sch->due_date->format('d/m/Y') : '-' }}</td>
                                <td class="p-3 font-extrabold font-display text-[#0B1F3A] whitespace-nowrap">{{ $client->formatMoney($sch->amount ?? $sch->monthly_payment ?? 0) }}</td>
                                <td class="p-3 text-slate-600 hidden sm:table-cell">{{ $client->formatMoney($sch->principal_amount ?? 0) }}</td>
                                <td class="p-3 text-slate-400 hidden sm:table-cell">{{ $client->formatMoney($sch->interest_amount ?? 0) }}</td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    @if(($sch->status ?? '') === 'paid')
                                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                                            {{ __('portal.status_paid') }}
                                        </span>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-full">
                                            {{ __('portal.status_pending') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-400">
                                    {{ __('portal.no_transactions') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Savings Transfer & Express Financing Forms -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Panel 1: Internal Savings Transfer (Checking <-> Savings) -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="mb-4 border-b border-slate-100 pb-3.5">
                <h2 class="text-base sm:text-lg font-bold text-[#0B1F3A]">{{ __('portal.internal_transfer_title') }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('portal.internal_transfer_desc') }}</p>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <div class="p-3 bg-slate-50 rounded-xl">
                    <div class="text-[11px] text-slate-500 font-semibold uppercase">{{ __('portal.checking_balance_label') }}</div>
                    <div class="text-sm sm:text-lg font-extrabold text-[#0B1F3A] font-display mt-0.5">{{ $client->formattedBalance() }}</div>
                </div>
                <div class="p-3 bg-[#FFF1E8] rounded-xl">
                    <div class="text-[11px] text-[#B23F08] font-semibold uppercase">{{ __('portal.savings_balance_label') }}</div>
                    <div class="text-sm sm:text-lg font-extrabold text-[#F26B1D] font-display mt-0.5">{{ $client->formattedSavingsBalance() }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.loans.savings-transfer', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">{{ __('portal.transfer_direction') }}</label>
                    <select name="direction" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                        <option value="to_savings">{{ __('portal.checking_to_savings') }}</option>
                        <option value="from_savings">{{ __('portal.savings_to_checking') }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">{{ __('portal.amount_to_transfer') }} ({{ $client->currency }})</label>
                    <input type="number" step="0.01" min="1" name="amount" required placeholder="0.00"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-base font-bold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <button type="submit"
                    class="w-full py-3 bg-[#F26B1D] hover:bg-[#D04A0A] text-white font-bold text-sm rounded-xl transition flex items-center justify-center gap-2 shadow-sm active:scale-[0.99]">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    <span>{{ __('portal.btn_internal_transfer') }}</span>
                </button>
            </form>
        </div>

        <!-- Panel 2: Loan Request Form -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="mb-4 border-b border-slate-100 pb-3.5">
                <h2 class="text-base sm:text-lg font-bold text-[#0B1F3A]">{{ __('portal.request_loan_title') }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('portal.request_loan_desc') }}</p>
            </div>

            <form method="POST" action="{{ route('portal.loans.apply', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.loan_title_field') }}
                    </label>
                    <input id="title" type="text" name="title" value="{{ old('title', __('portal.loan_title_default')) }}" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.loan_amount_field') }} ({{ $client->currency }})
                        </label>
                        <input id="amount" type="number" step="100" min="500" max="500000" name="amount" value="{{ old('amount', 5000) }}" required
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-base font-bold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                    </div>

                    <div>
                        <label for="term_months" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.loan_term_field') }}
                        </label>
                        <select id="term_months" name="term_months" required
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                            <option value="12">12 {{ __('portal.loan_term_months') }}</option>
                            <option value="24" selected>24 {{ __('portal.loan_term_months') }}</option>
                            <option value="36">36 {{ __('portal.loan_term_months') }}</option>
                            <option value="48">48 {{ __('portal.loan_term_months') }}</option>
                            <option value="60">60 {{ __('portal.loan_term_months') }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="project_description" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.loan_details_field') }}
                    </label>
                    <textarea id="project_description" name="project_description" rows="2"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">{{ old('project_description') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-gradient-to-r from-[#F26B1D] to-[#D04A0A] hover:from-[#E05B0D] hover:to-[#B93E07] text-white font-bold text-sm rounded-xl transition shadow-sm flex items-center justify-center gap-2 active:scale-[0.99]">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ __('portal.btn_submit_loan') }}</span>
                </button>
            </form>
        </div>

    </div>

</x-portal-layout>
