<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Ziels Bahasa - User Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="font-sans antialiased bg-gray-50 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-xl flex flex-col justify-between hidden sm:flex shrink-0 border-r border-gray-100 z-20">
        <div>
            <!-- Sidebar Header -->
            <div class="h-16 flex items-center justify-center border-b border-gray-100 bg-gray-50/50">
                <span class="text-xl font-bold text-gray-800 tracking-tight">Ziels <span class="text-blue-600">Bahasa</span></span>
            </div>
            
            <!-- Sidebar Links -->
            <nav class="mt-6 px-4 space-y-1">
                <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Portal Siswa</p>
                
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group' }}">
                    @if(request()->routeIs('dashboard')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative mt-2' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group mt-2' }}">
                    @if(request()->routeIs('profile')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('profile') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profile
                </a>

                <!-- Pendaftaran Accordion -->
                <div x-data="{ open: false }" class="mt-2 text-gray-700">
                    <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-2.5 text-sm font-medium rounded-lg hover:text-blue-600 hover:bg-blue-50 transition-colors group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Pendaftaran
                        </div>
                        <svg :class="{'rotate-180': open}" class="w-4 h-4 text-gray-400 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Submenu items currently empty as per mockup design indication -->
                    <div x-show="open" x-collapse class="pl-11 pr-3 py-2 space-y-2">
                        <a href="{{ route('user.daftar-kursus') }}" class="block px-2 py-1 text-sm text-gray-500 hover:text-blue-600 font-medium {{ request()->routeIs('user.daftar-kursus') ? 'text-blue-600 font-bold' : '' }}">Daftar Kursus</a>
                        <a href="{{ route('user.status-pembayaran') }}" class="block px-2 py-1 text-sm text-gray-500 hover:text-blue-600 font-medium {{ request()->routeIs('user.status-pembayaran') ? 'text-blue-600 font-bold' : '' }}">Status Pembayaran</a>
                    </div>
                </div>

            </nav>
        </div>

        <!-- Sidebar Footer / Logout -->
        <div class="p-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-3 py-2 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-16 bg-[#F99920] border-b border-[#e68a1d] flex items-center justify-between px-4 sm:px-6 shadow-sm z-10 shrink-0">
            <!-- Left: Mobile Menu & Breadcrumbs -->
            <div class="flex items-center">
                <button class="text-white hover:text-white/80 sm:hidden">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="hidden sm:flex items-center space-x-2 text-sm text-white/80">
                    <span class="text-white/90">Ziels Bahasa</span>
                    <span>/</span>
                    <span class="text-white font-medium">@yield('page_title', 'Dashboard')</span>
                </div>
            </div>

            <!-- Right: User Profile -->
            <div class="flex items-center space-x-4">
                
                <!-- Notifications Bell -->
                <a href="{{ route('notifications.index') }}" class="relative text-white/90 hover:text-white transition-colors p-1" title="Notifikasi">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    @if(auth()->user() && auth()->user()->unreadNotifications->count() > 0)
                    <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full shadow-sm">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                    @endif
                </a>

                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-white">USER</p>
                    <p class="text-xs text-white/80">{{ auth()->user() ? auth()->user()->name : 'Student' }}</p>
                </div>
                <!-- Avatar Icon -->
                <div class="h-9 w-9 rounded border border-[#e68a1d] bg-[#c27418] text-white flex items-center justify-center cursor-pointer hover:bg-[#9b5d13] hover:text-white transition-colors duration-200">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            @yield('content')
        </main>
        
    </div>

</body>
</html>
