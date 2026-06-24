<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Ziels Bahasa - Pengajar Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Portal Pengajar</p>
                
                <a href="{{ route('pengajar.dashboard') }}" class="{{ request()->routeIs('pengajar.dashboard') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group' }}">
                    @if(request()->routeIs('pengajar.dashboard')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('pengajar.dashboard') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard Utama
                </a>

                <a href="{{ route('pengajar.kelas.index') }}" class="{{ request()->routeIs('pengajar.kelas.*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative mt-2' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group mt-2' }}">
                    @if(request()->routeIs('pengajar.kelas.*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('pengajar.kelas.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Kelas Saya
                </a>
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
                    Sign out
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

            <!-- Right: Pengajar User Profile -->
            <div class="flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-white">PENGAJAR</p>
                    <p class="text-xs text-white/80">{{ Auth::guard('pengajar')->user() ? Auth::guard('pengajar')->user()->name : 'Instruktur' }}</p>
                </div>
                <div class="h-9 w-9 rounded-full bg-[#c27418] flex items-center justify-center text-white font-bold ring-2 ring-[#e68a1d]">
                    P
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
