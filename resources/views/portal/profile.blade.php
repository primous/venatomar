<x-portal-layout>
    <x-slot name="title">{{ __('portal.profile_title') }}</x-slot>
    <x-slot name="pageHeading">{{ __('portal.profile_title') }}</x-slot>

    <!-- Compact Identity Card + Mobile Quick Shortcuts -->
    <div class="bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)] mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base sm:text-xl font-extrabold text-[#0B1F3A] font-display">
                        {{ $client->fullName() }}
                    </h2>
                    <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900">
                        {{ strtoupper($client->tier) }}
                    </span>
                </div>
                <div class="text-xs text-slate-500 font-mono mt-1 break-all sm:break-normal">{{ $client->account_number }} · {{ $client->email }}</div>
                <div class="text-xs text-[#F26B1D] font-semibold mt-1.5 flex items-center gap-1.5">
                    <span class="size-2 rounded-full bg-[#F26B1D]"></span>
                    <span>{{ __('portal.verified_account') }} ({{ $client->country }})</span>
                </div>
            </div>

            <div class="text-left sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100 shrink-0">
                <div class="text-[11px] text-slate-400">{{ __('portal.opening_date_label') }}</div>
                <div class="text-xs font-bold text-slate-700 mt-0.5">{{ $client->created_at->format('d/m/Y') }}</div>
            </div>
        </div>

        <!-- Clean Pill Shortcuts (Helpful on Mobile since Bottom Bar has 4 tabs) -->
        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
            <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#F5F7FA] hover:bg-[#FFF1E8] text-[#0B1F3A] hover:text-[#B23F08] font-semibold text-xs transition">
                <span>{{ __('portal.credits_and_loans') }}</span>
            </a>
            <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#F5F7FA] hover:bg-[#FFF1E8] text-[#0B1F3A] hover:text-[#B23F08] font-semibold text-xs transition">
                <span>{{ __('portal.nav_help') }}</span>
            </a>
            <form method="POST" action="{{ route('portal.logout') }}" class="inline">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs transition">
                    <span>{{ __('portal.logout') }}</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Personal Coordinates & Password Change Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Left: Personal Coordinates (6 cols) -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <h3 class="text-base sm:text-lg font-bold text-[#0B1F3A] mb-1">
                {{ __('portal.contact_info_title') }}
            </h3>
            <p class="text-xs text-slate-500 mb-4">{{ __('portal.contact_info_desc') }}</p>

            <form method="POST" action="{{ route('portal.profile.update', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action" value="profile">

                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">{{ __('portal.phone_field') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $client->phone) }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">{{ __('portal.address_field') }}</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $client->address) }}"
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="postal_code" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">{{ __('portal.postal_code_field') }}</label>
                        <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $client->postal_code) }}"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                    </div>
                    <div>
                        <label for="city" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">{{ __('portal.city_field') }}</label>
                        <input id="city" type="text" name="city" value="{{ old('city', $client->city) }}"
                            style="font-size: 16px !important;"
                            class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-3 bg-gradient-to-r from-[#F26B1D] to-[#D04A0A] hover:from-[#E05B0D] hover:to-[#B93E07] text-white font-bold text-sm rounded-xl transition shadow-sm active:scale-[0.99]">
                    {{ __('portal.btn_save_coords') }}
                </button>
            </form>
        </div>

        <!-- Right: Password Update Form (6 cols) -->
        <div class="lg:col-span-6 bg-white rounded-[24px] p-5 sm:p-7 border border-[#E3E8EF] shadow-[0_1px_2px_rgba(11,31,58,0.06),0_8px_24px_rgba(11,31,58,0.06)]">
            <h3 class="text-base sm:text-lg font-bold text-[#0B1F3A] mb-1">
                {{ __('portal.change_password_title') }}
            </h3>
            <p class="text-xs text-slate-500 mb-4">{{ __('portal.change_password_desc') }}</p>

            <form method="POST" action="{{ route('portal.profile.update', ['locale' => app()->getLocale()]) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action" value="password">

                <div>
                    <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.current_password') }}
                    </label>
                    <input id="current_password" type="password" name="current_password" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.new_password') }}
                    </label>
                    <input id="new_password" type="password" name="password" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        {{ __('portal.confirm_password') }}
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        style="font-size: 16px !important;"
                        class="w-full px-4 py-2.5 bg-[#F5F7FA] border border-slate-200 rounded-xl text-sm text-[#0B1F3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F26B1D]">
                </div>

                <button type="submit"
                    class="w-full py-3 bg-[#0B1F3A] hover:bg-[#122A4E] text-white font-bold text-sm rounded-xl transition shadow-sm active:scale-[0.99]">
                    {{ __('portal.btn_save_password') }}
                </button>
            </form>
        </div>

    </div>

</x-portal-layout>
