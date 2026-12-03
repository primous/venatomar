@php
    $portalClient = auth('client')->user();
    $clientInitials = strtoupper(
        substr($portalClient?->first_name ?: ($portalClient?->email ?? 'C'), 0, 1)
        . substr($portalClient?->last_name ?? 'L', 0, 1)
    );
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-[#F5F7FA]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('portal.secure_portal') }} · Venatomar</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preload" href="/fonts/manrope-latin.woff2" as="font" type="font/woff2" crossorigin>
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.meta-pixel')

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-full bg-[#F5F7FA] font-sans antialiased text-[#24324A] flex flex-col">

    <!-- Desktop Airy Pill Navbar (>= md) -->
    <header class="hidden md:block pt-5 pb-2 px-6 lg:px-8">
        <div class="max-w-[1200px] mx-auto flex items-center justify-between gap-4">

            <!-- Left: Venatomar Brand + Client Greeting -->
            <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-3 min-w-0 group">
                <div class="size-10 rounded-full bg-white border border-[#E3E8EF] shadow-xs flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo.svg') }}" alt="Venatomar" class="size-6">
                </div>
                <div class="min-w-0">
                    <div class="font-display font-extrabold text-base text-[#0B1F3A] tracking-tight truncate group-hover:text-[#F26B1D] transition">
                        {{ __('portal.welcome_greeting', ['name' => $portalClient?->first_name ?: $portalClient?->fullName()]) }}
                    </div>
                    <div class="text-[11px] font-semibold text-[#5B6B82] tracking-wide uppercase">
                        VENATOMAR · {{ $portalClient?->country }}
                    </div>
                </div>
            </a>

            <!-- Center: Floating Pill Navigation Tabs -->
            <nav class="bg-white border border-[#E3E8EF] rounded-full p-1 shadow-[0_1px_2px_rgba(11,31,58,0.05),0_6px_18px_rgba(11,31,58,0.04)] flex items-center gap-1">
                <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}"
                    class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('portal.dashboard') ? 'bg-[#F26B1D] text-white shadow-xs' : 'text-[#5B6B82] hover:text-[#0B1F3A] hover:bg-[#F5F7FA]' }}">
                    {{ __('portal.nav_accounts') }}
                </a>
                <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                    class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('portal.transfers*') ? 'bg-[#F26B1D] text-white shadow-xs' : 'text-[#5B6B82] hover:text-[#0B1F3A] hover:bg-[#F5F7FA]' }}">
                    {{ __('portal.nav_transfers') }}
                </a>
                <a href="{{ route('portal.documents', ['locale' => app()->getLocale()]) }}"
                    class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('portal.documents*') ? 'bg-[#F26B1D] text-white shadow-xs' : 'text-[#5B6B82] hover:text-[#0B1F3A] hover:bg-[#F5F7FA]' }}">
                    {{ __('portal.nav_cards') }}
                </a>
                <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}"
                    class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('portal.loans*') ? 'bg-[#F26B1D] text-white shadow-xs' : 'text-[#5B6B82] hover:text-[#0B1F3A] hover:bg-[#F5F7FA]' }}">
                    {{ __('portal.nav_loans') }}
                </a>
                <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                    class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ request()->routeIs('portal.support*') ? 'bg-[#F26B1D] text-white shadow-xs' : 'text-[#5B6B82] hover:text-[#0B1F3A] hover:bg-[#F5F7FA]' }}">
                    {{ __('portal.nav_help') }}
                </a>
            </nav>

            <!-- Right: Circular Support Pill + Profile Dropdown -->
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                   class="size-10 rounded-full bg-white border border-[#E3E8EF] shadow-xs flex items-center justify-center text-[#0B1F3A] hover:border-[#F26B1D]/40 transition relative"
                   title="{{ __('portal.nav_help') }}">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-2 right-2.5 size-2 bg-[#F26B1D] rounded-full"></span>
                </a>

                <div x-data="{ desktopUserMenu: false }" class="relative">
                    <button type="button" @click="desktopUserMenu = !desktopUserMenu"
                        class="h-10 pl-1.5 pr-3 rounded-full bg-white border border-[#E3E8EF] shadow-xs flex items-center gap-2 hover:border-[#0B1F3A]/25 transition focus:outline-none">
                        <span class="size-7 rounded-full bg-[#0B1F3A] text-white font-bold text-[11px] flex items-center justify-center">
                            {{ $clientInitials }}
                        </span>
                        <svg class="size-3.5 text-[#5B6B82]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="desktopUserMenu"
                        @click.outside="desktopUserMenu = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                        x-cloak
                        class="absolute right-0 top-12 w-64 bg-white rounded-2xl border border-[#E3E8EF] shadow-[0_12px_40px_rgba(11,31,58,0.14)] py-2.5 z-50 text-[#24324A]">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <div class="text-xs font-bold text-[#0B1F3A] truncate">{{ $portalClient?->fullName() }}</div>
                            <div class="text-[11px] text-[#5B6B82] font-mono truncate">{{ $portalClient?->email }}</div>
                        </div>

                        <div class="py-1.5 px-2">
                            <a href="{{ route('portal.profile', ['locale' => app()->getLocale()]) }}"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-[#FFF1E8] hover:text-[#B23F08] transition">
                                <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>{{ __('portal.profile_title') }}</span>
                            </a>
                            <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-[#FFF1E8] hover:text-[#B23F08] transition">
                                <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                                <span>{{ __('portal.nav_help') }}</span>
                            </a>
                        </div>

                        <div class="pt-1.5 px-2 border-t border-slate-100">
                            <form method="POST" action="{{ route('portal.logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-[#C8322B] hover:bg-[#FDECEA] transition">
                                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>{{ __('portal.logout') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <!-- Clean Compact Mobile Top Bar (< md) -->
    <header class="md:hidden bg-white/95 backdrop-blur border-b border-[#E3E8EF] sticky top-0 z-50 px-4 h-14 flex items-center justify-between">
        <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo.svg') }}" alt="Venatomar" class="size-7">
            <span class="font-display font-extrabold text-base text-[#0B1F3A] tracking-tight">VENATOMAR</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}" class="size-9 rounded-full bg-[#F5F7FA] flex items-center justify-center text-[#0B1F3A] relative transition" title="{{ __('portal.nav_help') }}">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute top-2 right-2 size-2 bg-[#F26B1D] rounded-full"></span>
            </a>

            <div x-data="{ mobileUserMenu: false }" class="relative">
                <button type="button" @click="mobileUserMenu = !mobileUserMenu"
                    class="size-9 rounded-full bg-[#0B1F3A] text-white font-extrabold text-xs flex items-center justify-center focus:outline-none transition active:scale-95"
                    aria-label="Menu utilisateur">
                    {{ $clientInitials }}
                </button>

                <div x-show="mobileUserMenu"
                    @click.outside="mobileUserMenu = false"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                    x-cloak
                    class="absolute right-0 top-11 w-64 bg-white rounded-2xl border border-[#E3E8EF] shadow-[0_12px_40px_rgba(11,31,58,0.14)] py-2.5 z-50 text-[#24324A]">
                    <div class="px-4 py-2 border-b border-slate-100">
                        <div class="text-xs font-bold text-[#0B1F3A] truncate">{{ $portalClient?->fullName() }}</div>
                        <div class="text-[11px] text-[#5B6B82] font-mono truncate">{{ $portalClient?->email }}</div>
                    </div>

                    <div class="py-1.5 px-2">
                        <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-[#FFF1E8] hover:text-[#B23F08] transition">
                            <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ __('portal.credits_and_loans') }}</span>
                        </a>
                        <a href="{{ route('portal.profile', ['locale' => app()->getLocale()]) }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-[#FFF1E8] hover:text-[#B23F08] transition">
                            <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>{{ __('portal.profile_title') }}</span>
                        </a>
                        <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-[#FFF1E8] hover:text-[#B23F08] transition">
                            <svg class="size-4 text-[#F26B1D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            <span>{{ __('portal.nav_help') }}</span>
                        </a>
                    </div>

                    <div class="pt-1.5 px-2 border-t border-slate-100">
                        <form method="POST" action="{{ route('portal.logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-[#C8322B] hover:bg-[#FDECEA] transition">
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>{{ __('portal.logout') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="px-4 sm:px-6 lg:px-8 pt-4 sm:pt-5 pb-24 md:pb-8 flex-1">
        <div class="max-w-[1200px] mx-auto">

            @if(! request()->routeIs('portal.dashboard'))
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                    <h1 class="font-display text-xl sm:text-2xl font-extrabold text-[#0B1F3A] tracking-tight">
                        {{ $pageHeading ?? __('portal.all_accounts') }}
                    </h1>
                    <span class="hidden sm:inline-flex text-xs font-semibold text-[#B23F08] bg-[#FFF1E8] px-3 py-1 rounded-full">
                        {{ $portalClient?->country }} · {{ $portalClient?->currency }}
                    </span>
                </div>
            @endif

            @if(session('status'))
                <div class="mb-5 p-4 bg-[#FFF1E8] border border-[#F26B1D]/20 rounded-2xl text-[#B23F08] text-sm font-medium flex items-center gap-3">
                    <svg class="size-5 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 p-4 bg-[#FFF1E8] border border-[#F26B1D]/20 rounded-2xl text-[#B23F08] text-sm font-medium flex items-center gap-3">
                    <svg class="size-5 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div>{{ session('warning') }}</div>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-5 p-4 bg-[#FDECEA] border border-[#C8322B]/20 rounded-2xl text-[#C8322B] text-sm font-medium flex items-center gap-3">
                    <svg class="size-5 text-[#C8322B] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>{{ session('error') ?? $errors->first() }}</div>
                </div>
            @endif

            {{ $slot }}

            <!-- Clean Minimal Portal Footer -->
            <footer class="mt-8 pt-4 border-t border-[#E3E8EF] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#5B6B82]">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.svg') }}" alt="Venatomar" class="size-4 opacity-75">
                    <span>© {{ date('Y') }} Venatomar · {{ __('portal.secure_portal') }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}" class="hover:text-[#0B1F3A] font-medium transition">
                        {{ $portalClient?->admin_email ?: 'contact@venatomar.com' }}
                    </a>
                </div>
            </footer>

        </div>
    </main>

    <!-- Slim 4-Tab Mobile Bottom Navigation Dock (Kept cleanly on mobile < md) -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-[#0B1F3A] border-t border-white/10 shadow-[0_-4px_20px_rgba(11,31,58,0.18)]">
        <div class="grid grid-cols-4 px-2 py-2">
            <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center justify-center py-1 relative transition">
                <svg class="size-5 {{ request()->routeIs('portal.dashboard') ? 'text-[#F26B1D]' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                </svg>
                <span class="text-[11px] font-semibold mt-1 {{ request()->routeIs('portal.dashboard') ? 'text-white font-bold' : 'text-slate-300' }}">{{ __('portal.nav_accounts') }}</span>
                @if(request()->routeIs('portal.dashboard'))
                    <span class="mt-1 w-8 h-0.5 rounded-full bg-[#F26B1D]"></span>
                @endif
            </a>

            <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center justify-center py-1 relative transition">
                <svg class="size-5 {{ request()->routeIs('portal.transfers*') ? 'text-[#F26B1D]' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
                <span class="text-[11px] font-semibold mt-1 {{ request()->routeIs('portal.transfers*') ? 'text-white font-bold' : 'text-slate-300' }}">{{ __('portal.nav_transfers') }}</span>
                @if(request()->routeIs('portal.transfers*'))
                    <span class="mt-1 w-8 h-0.5 rounded-full bg-[#F26B1D]"></span>
                @endif
            </a>

            <a href="{{ route('portal.documents', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center justify-center py-1 relative transition">
                <svg class="size-5 {{ request()->routeIs('portal.documents*') ? 'text-[#F26B1D]' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
                <span class="text-[11px] font-semibold mt-1 {{ request()->routeIs('portal.documents*') ? 'text-white font-bold' : 'text-slate-300' }}">{{ __('portal.nav_cards') }}</span>
                @if(request()->routeIs('portal.documents*'))
                    <span class="mt-1 w-8 h-0.5 rounded-full bg-[#F26B1D]"></span>
                @endif
            </a>

            <a href="{{ route('portal.profile', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center justify-center py-1 relative transition">
                <svg class="size-5 {{ request()->routeIs('portal.profile*') ? 'text-[#F26B1D]' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-[11px] font-semibold mt-1 {{ request()->routeIs('portal.profile*') ? 'text-white font-bold' : 'text-slate-300' }}">{{ __('portal.nav_more') }}</span>
                @if(request()->routeIs('portal.profile*'))
                    <span class="mt-1 w-8 h-0.5 rounded-full bg-[#F26B1D]"></span>
                @endif
            </a>
        </div>
    </nav>

</body>
</html>
