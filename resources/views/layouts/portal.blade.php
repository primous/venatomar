<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('portal.secure_portal') }} · Venatomar Banking</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.meta-pixel')

    <style>
        .header-venatomar {
            background: linear-gradient(135deg, #F26B1D 0%, #E05B0D 50%, #D04A0A 100%);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="h-full bg-[#F5F7FA] font-sans antialiased text-[#24324A] flex flex-col">

    <!-- Top Desktop & Tablet Navigation Bar (Visible md: and up) -->
    <header class="hidden md:block bg-[#0B1F3A] border-b border-white/10 text-white sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <div class="flex items-center gap-8">
                <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo.svg') }}" alt="Venatomar" class="size-8">
                    <span class="font-display font-extrabold text-lg text-white tracking-tight">VENATOMAR</span>
                    <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-[#F26B1D] text-white">{{ __('portal.online_banking') }}</span>
                </a>

                <!-- Nav links with dynamic translations -->
                <nav class="flex items-center gap-1 text-sm font-semibold">
                    <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}"
                        class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.dashboard') ? 'bg-white/15 text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        {{ __('portal.nav_accounts') }}
                    </a>
                    <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}"
                        class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.transfers*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        {{ __('portal.nav_transfers') }}
                    </a>
                    <a href="{{ route('portal.documents', ['locale' => app()->getLocale()]) }}"
                        class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.documents*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        {{ __('portal.nav_cards') }}
                    </a>
                    <a href="{{ route('portal.loans', ['locale' => app()->getLocale()]) }}"
                        class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.loans*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        {{ __('portal.nav_loans') }}
                    </a>
                    <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}"
                        class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.support*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        {{ __('portal.nav_help') }}
                    </a>
                </nav>
            </div>

            <!-- Right user info & logout -->
            <div class="flex items-center gap-4">
                <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}" class="size-9 rounded-full bg-white/10 flex items-center justify-center text-slate-200 hover:text-white hover:bg-white/20 transition relative" title="Messages">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1 right-1 size-2 bg-[#F26B1D] rounded-full"></span>
                </a>

                <div x-data="{ desktopUserMenu: false }" class="relative flex items-center gap-3 pl-3 border-l border-white/15">
                    <button type="button" @click="desktopUserMenu = !desktopUserMenu" class="flex items-center gap-2.5 text-left group focus:outline-none">
                        <div class="size-8 rounded-full bg-[#F26B1D] text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth('client')->user()?->first_name ?: (auth('client')->user()?->email ?? 'C'), 0, 1) . substr(auth('client')->user()?->last_name ?? 'L', 0, 1)) }}
                        </div>
                        <div class="text-xs">
                            <div class="font-bold text-white group-hover:text-amber-200 transition flex items-center gap-1">
                                <span>{{ auth('client')->user()?->fullName() }}</span>
                                <svg class="size-3 text-slate-400 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                            <div class="text-slate-300 font-mono text-[11px]">{{ auth('client')->user()?->country }} ({{ strtoupper(app()->getLocale()) }})</div>
                        </div>
                    </button>

                    <!-- Desktop Dropdown -->
                    <div x-show="desktopUserMenu"
                        @click.outside="desktopUserMenu = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                        x-cloak
                        class="absolute right-0 top-12 w-64 bg-white rounded-2xl shadow-[0_12px_36px_rgba(11,31,58,0.22)] py-2.5 z-50 text-[#24324A]">

                        <div class="px-4 py-2 border-b border-slate-100">
                            <div class="text-xs font-bold text-[#0B1F3A] truncate">{{ auth('client')->user()?->fullName() }}</div>
                            <div class="text-[11px] text-slate-400 font-mono truncate">{{ auth('client')->user()?->email }}</div>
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
                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>{{ __('portal.logout') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('portal.logout') }}">
                        @csrf
                        <button type="submit" class="p-2 text-slate-300 hover:text-rose-400 transition" title="{{ __('portal.logout') }}">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Clean Compact Mobile Top Bar (< md) -->
    <header class="md:hidden bg-white border-b border-slate-200/80 sticky top-0 z-50 px-4 h-14 flex items-center justify-between">
        <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo.svg') }}" alt="Venatomar" class="size-7">
            <span class="font-display font-extrabold text-base text-[#0B1F3A] tracking-tight">VENATOMAR</span>
        </a>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('portal.support', ['locale' => app()->getLocale()]) }}" class="size-9 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-[#0B1F3A] relative transition" title="{{ __('portal.nav_help') }}">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute top-2 right-2 size-2 bg-[#F26B1D] rounded-full"></span>
            </a>

            <!-- Mobile User Avatar Button & Dropdown Menu -->
            <div x-data="{ mobileUserMenu: false }" class="relative">
                <button type="button" @click="mobileUserMenu = !mobileUserMenu"
                    class="size-9 rounded-full bg-[#FFF1E8] text-[#B23F08] border border-[#F26B1D]/20 font-extrabold text-xs flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-[#F26B1D]/30 transition active:scale-95"
                    aria-label="Menu utilisateur">
                    {{ strtoupper(substr(auth('client')->user()?->first_name ?: (auth('client')->user()?->email ?? 'C'), 0, 1) . substr(auth('client')->user()?->last_name ?? 'L', 0, 1)) }}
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
                    class="absolute right-0 top-11 w-64 bg-white rounded-2xl shadow-[0_12px_36px_rgba(11,31,58,0.22)] border border-slate-100 py-2.5 z-50 text-[#24324A]">

                    <div class="px-4 py-2 border-b border-slate-100">
                        <div class="text-xs font-bold text-[#0B1F3A] truncate">{{ auth('client')->user()?->fullName() }}</div>
                        <div class="text-[11px] text-slate-400 font-mono truncate">{{ auth('client')->user()?->email }}</div>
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
                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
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

    <!-- Main Content Container -->
    <main class="bg-[#F5F7FA] px-4 sm:px-6 lg:px-8 pt-5 sm:pt-7 pb-24 md:pb-12 flex-1">
        <div class="max-w-7xl mx-auto">

            <!-- Slim Page Title Bar (Replaces heavy hero banner) -->
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                <h1 class="font-display text-lg sm:text-2xl font-extrabold text-[#0B1F3A] tracking-tight">
                    {{ $pageHeading ?? __('portal.all_accounts') }}
                </h1>
                <span class="hidden sm:inline-flex text-xs font-semibold text-[#B23F08] bg-[#FFF1E8] px-3 py-1 rounded-full">
                    {{ auth('client')->user()?->country }} · {{ auth('client')->user()?->currency }}
                </span>
            </div>
            
            @if(session('status'))
                <div class="mb-5 p-4 bg-[#FFF1E8] rounded-xl text-[#B23F08] text-sm font-medium flex items-center gap-3 shadow-sm">
                    <svg class="size-5 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 p-4 bg-[#FFF1E8] rounded-xl text-[#B23F08] text-sm font-medium flex items-center gap-3 shadow-sm">
                    <svg class="size-5 text-[#F26B1D] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div>{{ session('warning') }}</div>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-5 p-4 bg-rose-50 rounded-xl text-rose-800 text-sm font-medium flex items-center gap-3 shadow-sm">
                    <svg class="size-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>{{ session('error') ?? $errors->first() }}</div>
                </div>
            @endif

            {{ $slot }}

        </div>
    </main>

    <!-- Slim 4-Tab Mobile Bottom Navigation Dock (Fixed at bottom only on mobile < md) -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-[#0B1F3A] border-t border-white/10 shadow-[0_-4px_20px_rgba(11,31,58,0.18)]">
        <div class="grid grid-cols-4 px-2 py-2">
            <!-- 1. Comptes -->
            <a href="{{ route('portal.dashboard', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center justify-center py-1 relative transition">
                <svg class="size-5 {{ request()->routeIs('portal.dashboard') ? 'text-[#F26B1D]' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                </svg>
                <span class="text-[11px] font-semibold mt-1 {{ request()->routeIs('portal.dashboard') ? 'text-white font-bold' : 'text-slate-300' }}">{{ __('portal.nav_accounts') }}</span>
                @if(request()->routeIs('portal.dashboard'))
                    <span class="mt-1 w-8 h-0.5 rounded-full bg-[#F26B1D]"></span>
                @endif
            </a>

            <!-- 2. Virements -->
            <a href="{{ route('portal.transfers', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center justify-center py-1 relative transition">
                <svg class="size-5 {{ request()->routeIs('portal.transfers*') ? 'text-[#F26B1D]' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
                <span class="text-[11px] font-semibold mt-1 {{ request()->routeIs('portal.transfers*') ? 'text-white font-bold' : 'text-slate-300' }}">{{ __('portal.nav_transfers') }}</span>
                @if(request()->routeIs('portal.transfers*'))
                    <span class="mt-1 w-8 h-0.5 rounded-full bg-[#F26B1D]"></span>
                @endif
            </a>

            <!-- 3. Cartes / RIB -->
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

            <!-- 4. Mon compte / Profil -->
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
