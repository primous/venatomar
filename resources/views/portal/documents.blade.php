<x-portal-layout>
    <x-slot name="title">{{ __('portal.docs_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.docs_title') }}</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">

        <!-- Left / Bank Card Bento Showcase (5 cols — Debit Card itself kept 100% untouched) -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-[24px] p-5 sm:p-6 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-[#0B1F3A] truncate">
                            {{ __('portal.virtual_card') }}
                        </h2>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold whitespace-nowrap shrink-0">
                        {{ __('portal.card_active') }}
                    </span>
                </div>

                <!-- Premium Venatomar Debit Card -->
                <div class="relative w-full min-h-[215px] sm:min-h-0 sm:aspect-[1.586/1] rounded-2xl bg-gradient-to-tr from-[#0B1F3A] via-[#92380A] to-[#F26B1D] p-4 sm:p-6 pb-5 sm:pb-6 text-white shadow-xl shadow-slate-900/15 overflow-hidden">
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>

                    <div class="relative z-10 flex flex-col justify-between h-full min-h-[190px] sm:min-h-0">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('images/logo.svg') }}" alt="Venatomar" class="size-6 brightness-200">
                                <span class="font-display font-extrabold text-sm tracking-tight">VENATOMAR</span>
                            </div>
                            <span class="text-[9px] uppercase font-bold tracking-widest text-amber-100 px-2 py-0.5 rounded bg-white/20">
                                {{ __('portal.platinum_card') }}
                            </span>
                        </div>

                        <!-- Chip -->
                        <div class="flex items-center gap-3 my-2 sm:my-auto">
                            <div class="w-9 sm:w-10 h-6 sm:h-7 rounded-md bg-gradient-to-br from-amber-200 via-amber-400 to-amber-600 shadow-sm relative overflow-hidden flex items-center justify-center shrink-0">
                                <div class="w-full h-[1px] bg-amber-700/40 absolute top-2"></div>
                                <div class="w-full h-[1px] bg-amber-700/40 absolute bottom-2"></div>
                                <div class="h-full w-[1px] bg-amber-700/40 absolute left-3"></div>
                            </div>
                            <!-- Contactless wave -->
                            <svg class="size-4 sm:size-5 text-amber-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 010-7.778M11.646 19.94a10.5 10.5 0 000-14.85M15.182 23.475a15.5 15.5 0 000-21.95"/>
                            </svg>
                        </div>

                        <div class="space-y-1 sm:space-y-2 pb-0.5">
                            <div class="font-mono text-base sm:text-lg tracking-widest font-bold">
                                •••• •••• •••• {{ substr($client->account_number, -4) }}
                            </div>

                            <div class="flex items-end justify-between gap-3 text-xs pt-0.5">
                                <div class="min-w-0 flex-1">
                                    <div class="text-[8.5px] uppercase tracking-wider text-amber-200 font-semibold">{{ __('portal.card_holder') }}</div>
                                    <div class="font-bold tracking-wide uppercase truncate text-xs sm:text-sm">{{ $client->fullName() }}</div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-[8.5px] uppercase tracking-wider text-amber-200 font-semibold">{{ __('portal.card_expires') }}</div>
                                    <div class="font-bold font-mono text-xs sm:text-sm">12/28</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-[#5B6B82]">
                    <span>{{ __('portal.card_contactless') }}</span>
                    <span class="font-mono font-bold text-[#0B1F3A]">{{ $client->account_number }}</span>
                </div>
            </div>
        </div>

        <!-- Right / Official Downloads & Coordinates Bento Card (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 mb-5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm sm:text-base font-bold text-[#0B1F3A] truncate">{{ __('portal.download_official_docs') }}</h2>
                            <p class="text-[11px] text-[#5B6B82] truncate">{{ __('portal.instant_pdf_desc') }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#FFF1E8] text-[#B23F08] font-bold text-[11px] shrink-0">PDF</span>
                </div>

                <div class="space-y-2.5">
                    <a href="{{ route('portal.documents.rib', ['locale' => app()->getLocale()]) }}"
                        class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-[#F5F7FA] hover:bg-[#FFF1E8]/70 transition group">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="size-9 rounded-full bg-white text-[#F26B1D] shadow-xs flex items-center justify-center shrink-0">
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-[#0B1F3A] group-hover:text-[#B23F08] transition leading-snug">
                                {{ __('portal.doc_rib_title') }}
                            </span>
                        </div>
                        <span class="size-9 rounded-full bg-white group-hover:bg-[#0B1F3A] text-[#0B1F3A] group-hover:text-white shadow-xs flex items-center justify-center shrink-0 transition">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </span>
                    </a>

                    <a href="{{ route('portal.documents.statement', ['locale' => app()->getLocale()]) }}"
                        class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-[#F5F7FA] hover:bg-[#FFF1E8]/70 transition group">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="size-9 rounded-full bg-white text-[#F26B1D] shadow-xs flex items-center justify-center shrink-0">
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-[#0B1F3A] group-hover:text-[#B23F08] transition leading-snug">
                                {{ __('portal.doc_statement_title') }}
                            </span>
                        </div>
                        <span class="size-9 rounded-full bg-white group-hover:bg-[#0B1F3A] text-[#0B1F3A] group-hover:text-white shadow-xs flex items-center justify-center shrink-0 transition">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </span>
                    </a>

                    <a href="{{ route('portal.documents.attestation', ['locale' => app()->getLocale()]) }}"
                        class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-[#F5F7FA] hover:bg-[#FFF1E8]/70 transition group">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="size-9 rounded-full bg-white text-[#F26B1D] shadow-xs flex items-center justify-center shrink-0">
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-[#0B1F3A] group-hover:text-[#B23F08] transition leading-snug">
                                {{ __('portal.doc_certificate_title') }}
                            </span>
                        </div>
                        <span class="size-9 rounded-full bg-white group-hover:bg-[#0B1F3A] text-[#0B1F3A] group-hover:text-white shadow-xs flex items-center justify-center shrink-0 transition">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </span>
                    </a>
                </div>
            </div>

            <!-- IBAN / BIC Coordinates Sub-Cards -->
            <div class="mt-5 pt-5 border-t border-slate-100">
                <div class="text-xs font-bold text-[#5B6B82] mb-3">
                    {{ __('portal.bank_coordinates') }}
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                    <div class="p-3.5 bg-[#F5F7FA] rounded-2xl sm:col-span-2">
                        <div class="text-[11px] text-[#5B6B82] mb-0.5">{{ __('portal.iban_label') }}</div>
                        <div class="font-mono font-bold text-sm text-[#0B1F3A] tracking-wide select-all break-all">{{ $client->iban }}</div>
                    </div>

                    <div class="p-3.5 bg-[#F5F7FA] rounded-2xl">
                        <div class="text-[11px] text-[#5B6B82] mb-0.5">{{ __('portal.bic_label') }}</div>
                        <div class="font-mono font-bold text-sm text-[#0B1F3A] tracking-wider select-all">{{ $client->bic }}</div>
                    </div>

                    <div class="p-3.5 bg-[#F5F7FA] rounded-2xl">
                        <div class="text-[11px] text-[#5B6B82] mb-0.5">{{ __('portal.card_holder') }}</div>
                        <div class="font-bold text-sm text-[#0B1F3A] truncate">{{ $client->fullName() }}</div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</x-portal-layout>
