<x-portal-layout>
    <x-slot name="title">{{ __('portal.support_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.support_title') }}</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">

        <!-- Form Column (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="mb-4 border-b border-slate-100 pb-3.5">
                <h2 class="text-base sm:text-lg font-bold text-[#0B1F3A]">{{ __('portal.new_message_title') }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('portal.new_message_desc') }}</p>
            </div>

            <form method="POST" action="{{ route('portal.support.store', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.category_field') }}
                        </label>
                        <select id="category" name="category" required
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                            <option value="general">{{ __('portal.cat_general') }}</option>
                            <option value="fraud_alert">{{ __('portal.cat_fraud') }}</option>
                            <option value="transaction_dispute">{{ __('portal.cat_dispute') }}</option>
                            <option value="loan_inquiry">{{ __('portal.cat_loan') }}</option>
                            <option value="technical">{{ __('portal.cat_tech') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="bank_transaction_id" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            {{ __('portal.related_tx') }}
                        </label>
                        <select id="bank_transaction_id" name="bank_transaction_id"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                            <option value="">{{ __('portal.no_related_tx') }}</option>
                            @foreach($transactions as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->reference }} · {{ $t->created_at->format('d/m/Y') }} ({{ $t->formattedAmount() }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.subject_field') }}
                    </label>
                    <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required
                        placeholder="{{ __('portal.subject_placeholder') }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <div>
                    <label for="message" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.message_field') }}
                    </label>
                    <textarea id="message" name="message" rows="4" required
                        placeholder="{{ __('portal.message_placeholder') }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-gradient-to-r from-[#F26B1D] to-[#D04A0A] hover:from-[#E05B0D] hover:to-[#B93E07] text-white font-bold text-sm rounded-xl transition shadow-sm flex items-center justify-center gap-2 active:scale-[0.99]">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span>{{ __('portal.btn_send_message') }}</span>
                </button>
            </form>
        </div>

        <!-- Clean Advisor Contact Card (4 cols) -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
                <div class="mb-3">
                    <div class="text-[10px] uppercase font-bold text-[#F26B1D] tracking-wider">{{ __('portal.customer_service_dept') }}</div>
                    <div class="text-sm sm:text-base font-extrabold text-[#0B1F3A] mt-0.5">{{ __('portal.management_firm') }}</div>
                    <div class="text-xs text-slate-400">{{ __('portal.madrid_central') }}</div>
                </div>

                <div class="text-xs text-slate-600 space-y-2 border-t border-slate-100 pt-3.5 leading-relaxed">
                    <div class="flex items-center gap-2">
                        <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="font-semibold text-[#0B1F3A] truncate">{{ $client->admin_email ?: 'contact@venatomar.com' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ __('portal.advisor_hours') }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Ticket History List -->
    <div class="bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
        <h3 class="text-base sm:text-lg font-bold text-[#0B1F3A] mb-4">
            {{ __('portal.support_history') }}
        </h3>

        <div class="divide-y divide-slate-100">
            @forelse($messages as $msg)
                <div class="py-4 first:pt-0 last:pb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full whitespace-nowrap {{ in_array($msg->category, ['fraud_alert', 'transaction_dispute']) ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ $msg->category === 'fraud_alert' ? __('portal.cat_fraud') : ($msg->category === 'transaction_dispute' ? __('portal.cat_dispute') : __('portal.support_title')) }}
                            </span>
                            <span class="font-bold text-sm text-[#0B1F3A] truncate">{{ $msg->subject }}</span>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap">{{ $msg->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="text-xs sm:text-sm text-slate-700 bg-slate-50 p-3.5 rounded-xl leading-relaxed break-words">
                        {{ $msg->message }}
                    </div>

                    @if($msg->admin_reply)
                        <div class="mt-2.5 bg-[#FFF1E8]/70 border border-[#F26B1D]/20 p-3.5 rounded-xl">
                            <div class="text-xs font-bold text-[#B23F08] flex items-center gap-1.5 mb-1">
                                <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ __('portal.official_reply') }} · {{ $msg->replied_at ? $msg->replied_at->format('d/m/Y') : '' }}</span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed break-words">
                                {{ $msg->admin_reply }}
                            </p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">
                    {{ __('portal.no_support_history') }}
                </div>
            @endforelse
        </div>
    </div>

</x-portal-layout>
