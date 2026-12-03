<x-portal-layout>
    <x-slot name="title">{{ __('portal.profile_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.profile_title') }}</x-slot>

    @php
        $profileInitials = strtoupper(
            substr($client->first_name ?: ($client->email ?? 'C'), 0, 1)
            . substr($client->last_name ?? 'L', 0, 1)
        );
    @endphp

    <!-- ROW 1: Member Identity Bento Banner (8 cols) + Highlight Status Card (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">

        <div class="lg:col-span-8 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="size-14 rounded-full bg-[#0B1F3A] text-white font-display font-extrabold text-lg flex items-center justify-center shrink-0">
                    {{ $profileInitials }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1F3A] font-display">
                            {{ $client->fullName() }}
                        </h2>
                        <span class="text-[11px] font-extrabold uppercase px-3 py-0.5 rounded-full bg-[#FFF1E8] text-[#B23F08]">
                            {{ strtoupper($client->tier) }}
                        </span>
                    </div>
                    <div class="text-xs text-[#5B6B82] font-mono mt-1 break-all sm:break-normal">{{ $client->account_number }} · {{ $client->email }}</div>
                    <div class="text-xs text-emerald-700 font-semibold mt-1.5 flex items-center gap-1.5">
                        <span class="size-2 rounded-full bg-[#10B981]"></span>
                        <span>{{ __('portal.verified_account') }} ({{ $client->country }})</span>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
                <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F5F7FA] hover:bg-[#FFF1E8] text-[#0B1F3A] hover:text-[#B23F08] font-semibold text-xs transition">
                    <span>{{ __('portal.credits_and_loans') }}</span>
                </a>
                <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F5F7FA] hover:bg-[#FFF1E8] text-[#0B1F3A] hover:text-[#B23F08] font-semibold text-xs transition">
                    <span>{{ __('portal.nav_help') }}</span>
                </a>
                <form method="POST" action="{{ route('portal.logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#FDECEA] hover:bg-rose-100 text-[#C8322B] font-semibold text-xs transition">
                        <span>{{ __('portal.logout') }}</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-4 rounded-[24px] p-5 sm:p-7 bg-gradient-to-br from-[#F26B1D] to-[#D04A0A] text-white shadow-[0_8px_28px_rgba(242,107,29,0.22)] relative overflow-hidden flex flex-col justify-between">
            <svg class="absolute -right-8 -top-6 size-40 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z"/>
            </svg>

            <div class="relative z-10 flex items-center justify-between">
                <span class="px-3.5 py-1 rounded-full bg-[#0B1F3A] text-white text-[11px] font-extrabold uppercase tracking-wider">
                    {{ strtoupper($client->locale ?: app()->getLocale()) }} · {{ $client->currency }}
                </span>
                <span class="text-xs font-semibold text-white/90">{{ __('portal.card_active') }}</span>
            </div>

            <div class="relative z-10 grid grid-cols-2 gap-3 mt-5">
                <div class="rounded-2xl bg-white/15 border border-white/20 p-3.5">
                    <div class="text-[11px] text-white/80">{{ __('portal.opening_date_label') }}</div>
                    <div class="text-sm font-extrabold text-white mt-0.5 tabular-nums">{{ $client->created_at->format('d/m/Y') }}</div>
                </div>
                <div class="rounded-2xl bg-white/15 border border-white/20 p-3.5">
                    <div class="text-[11px] text-white/80">{{ __('portal.country_field') }}</div>
                    <div class="text-sm font-extrabold text-white mt-0.5 truncate">{{ $client->country }}</div>
                </div>
            </div>
        </div>

    </div>

    <!-- ROW 2: Personal Coordinates & Password Change Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Left: Personal Coordinates (6 cols) -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm sm:text-base font-bold text-[#0B1F3A] truncate">{{ __('portal.contact_info_title') }}</h3>
                    <p class="text-[11px] text-[#5B6B82] truncate">{{ __('portal.contact_info_desc') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.profile.update', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action" value="profile">

                <div>
                    <label for="phone" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">{{ __('portal.phone_field') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $client->phone) }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div>
                    <label for="address" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">{{ __('portal.address_field') }}</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $client->address) }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="postal_code" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">{{ __('portal.postal_code_field') }}</label>
                        <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $client->postal_code) }}"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                    </div>
                    <div>
                        <label for="city" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">{{ __('portal.city_field') }}</label>
                        <input id="city" type="text" name="city" value="{{ old('city', $client->city) }}"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm font-medium text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                        class="w-full sm:w-auto px-7 py-3 rounded-full bg-[#F26B1D] hover:bg-[#D04A0A] text-white font-bold text-xs sm:text-sm transition shadow-sm active:scale-[0.99]">
                        {{ __('portal.btn_save_coords') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Password Update Form (6 cols) -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="size-9 rounded-full bg-[#F5F7FA] text-[#0B1F3A] flex items-center justify-center shrink-0">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm sm:text-base font-bold text-[#0B1F3A] truncate">{{ __('portal.change_password_title') }}</h3>
                    <p class="text-[11px] text-[#5B6B82] truncate">{{ __('portal.change_password_desc') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.profile.update', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action" value="password">

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                        {{ __('portal.current_password') }}
                    </label>
                    <input id="current_password" type="password" name="current_password" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                        {{ __('portal.new_password') }}
                    </label>
                    <input id="new_password" type="password" name="password" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-[#5B6B82] mb-1.5">
                        {{ __('portal.confirm_password') }}
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-3 bg-[#F5F7FA] border border-[#E3E8EF] rounded-2xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D] transition">
                </div>

                <div class="pt-1">
                    <button type="submit"
                        class="w-full sm:w-auto px-7 py-3 rounded-full bg-[#0B1F3A] hover:bg-[#122A4E] text-white font-bold text-xs sm:text-sm transition active:scale-[0.99]">
                        {{ __('portal.btn_save_password') }}
                    </button>
                </div>
            </form>
        </div>

    </div>

</x-portal-layout>
