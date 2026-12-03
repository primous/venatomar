<x-portal-layout>
    <x-slot name="title">{{ __('portal.support_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.support_title') }}</x-slot>

    <!-- ROW 1: Secure Support Form (8 cols) + Dedicated Advisor Bento Highlight Card (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">

        <!-- New Message Bento Card -->
        <div class="lg:col-span-8 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-bold text-[#0B1F3A] truncate">{{ __('portal.new_message_title') }}</h2>
                    <p class="text-[11px] text-[#5B6B82] truncate">{{ __('portal.new_message_desc') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.support.store', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                            {{ __('portal.category_field') }}
                        </label>
                        <select id="category" name="category" required
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-semibold text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                            <option value="general">{{ __('portal.cat_general') }}</option>
                            <option value="fraud_alert">{{ __('portal.cat_fraud') }}</option>
                            <option value="transaction_dispute">{{ __('portal.cat_dispute') }}</option>
                            <option value="loan_inquiry">{{ __('portal.cat_loan') }}</option>
                            <option value="technical">{{ __('portal.cat_tech') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="bank_transaction_id" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                            {{ __('portal.related_tx') }}
                        </label>
                        <select id="bank_transaction_id" name="bank_transaction_id"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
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
                    <label for="subject" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                        {{ __('portal.subject_field') }}
                    </label>
                    <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required
                        placeholder="{{ __('portal.subject_placeholder') }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div>
                    <label for="message" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                        {{ __('portal.message_field') }}
                    </label>
                    <textarea id="message" name="message" rows="4" required
                        placeholder="{{ __('portal.message_placeholder') }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">{{ old('message') }}</textarea>
                </div>

                <div class="pt-1">
                    <button type="submit"
                        class="w-full sm:w-auto px-7 py-3 rounded-full bg-[#0B1F3A] hover:bg-[#122A4E] text-white font-bold text-xs sm:text-sm transition inline-flex items-center justify-center gap-2 active:scale-[0.99]">
                        <span>{{ __('portal.btn_send_message') }}</span>
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Dedicated Advisor Highlight Bento Card (4 cols) -->
        <div class="lg:col-span-4 rounded-[24px] p-5 sm:p-7 bg-[#0B1F3A] text-white shadow-[0_8px_24px_rgba(11,31,58,0.16)] relative overflow-hidden flex flex-col justify-between">
            <svg class="absolute -right-8 -top-6 size-44 text-white/5 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z"/>
            </svg>

            <div class="relative z-10">
                <span class="px-3.5 py-1 rounded-full bg-[#F26B1D] text-white text-[11px] font-extrabold tracking-wide uppercase inline-block">
                    {{ __('portal.dedicated_advisor') }}
                </span>
                <div class="font-display text-lg sm:text-xl font-extrabold text-white mt-4">
                    {{ __('portal.management_firm') }}
                </div>
                <div class="text-xs text-slate-300 mt-1">
                    {{ __('portal.madrid_central') }}
                </div>
            </div>

            <div class="relative z-10 space-y-2.5 my-5">
                <div class="rounded-2xl bg-white/10 border border-white/10 p-3.5 flex items-center gap-2.5 text-xs">
                    <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span class="font-semibold text-white truncate">{{ $client->admin_email ?: 'contact@venatomar.com' }}</span>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-3.5 flex items-center gap-2.5 text-xs">
                    <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-slate-200">{{ __('portal.advisor_hours') }}</span>
                </div>
            </div>

            <div class="relative z-10 text-[11px] text-slate-300 leading-relaxed border-t border-white/10 pt-3.5">
                {{ __('portal.customer_service_dept') }}
            </div>
        </div>

    </div>

    <!-- ROW 2: Ticket History Bento Card -->
    <div class="bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
        <div class="flex items-center justify-between gap-2 mb-5">
            <div class="flex items-center gap-2.5">
                <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-[#0B1F3A]">{{ __('portal.support_history') }}</h3>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#F5F7FA] text-xs font-bold text-[#5B6B82] tabular-nums">
                {{ $messages->count() }}
            </span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($messages as $msg)
                <div class="py-4 first:pt-0 last:pb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full whitespace-nowrap {{ in_array($msg->category, ['fraud_alert', 'transaction_dispute']) ? 'bg-[#FDECEA] text-[#C8322B]' : 'bg-[#F5F7FA] text-[#5B6B82]' }}">
                                {{ $msg->category === 'fraud_alert' ? __('portal.cat_fraud') : ($msg->category === 'transaction_dispute' ? __('portal.cat_dispute') : __('portal.support_title')) }}
                            </span>
                            <span class="font-bold text-sm text-[#0B1F3A] truncate">{{ $msg->subject }}</span>
                        </div>
                        <span class="text-[11px] text-[#5B6B82] whitespace-nowrap">{{ $msg->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="text-xs sm:text-sm text-[#24324A] bg-[#F5F7FA] p-4 rounded-2xl leading-relaxed break-words">
                        {{ $msg->message }}
                    </div>

                    @if($msg->admin_reply)
                        <div class="mt-2.5 bg-[#FFF1E8] border border-[#F26B1D]/20 p-4 rounded-2xl">
                            <div class="text-xs font-bold text-[#B23F08] flex items-center gap-1.5 mb-1">
                                <svg class="size-4 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ __('portal.official_reply') }} · {{ $msg->replied_at ? $msg->replied_at->format('d/m/Y') : '' }}</span>
                            </div>
                            <p class="text-xs sm:text-sm text-[#24324A] leading-relaxed break-words">
                                {{ $msg->admin_reply }}
                            </p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-8 text-center text-xs text-[#5B6B82]">
                    {{ __('portal.no_support_history') }}
                </div>
            @endforelse
        </div>
    </div>

</x-portal-layout>
