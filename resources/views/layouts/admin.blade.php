<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Ziels Bahasa - Admin Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Heroicons for UI -->
    <script src="https://unpkg.com/heroicons@2.0.18/24/outline/index.js"></script>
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
                <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Dashboard</p>
                
                <a href="{{ url('admin/dashboard') }}" class="{{ request()->is('admin/dashboard*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group' }}">
                    @if(request()->is('admin/dashboard*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->is('admin/dashboard*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard Utama
                </a>

                <a href="{{ url('admin/peserta') }}" class="{{ request()->is('admin/peserta*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative mt-2' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group mt-2' }}">
                    @if(request()->is('admin/peserta*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->is('admin/peserta*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Kelola Data Peserta
                </a>

                <a href="{{ url('kursus') }}" class="{{ request()->is('kursus*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group' }}">
                    @if(request()->is('kursus*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->is('kursus*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Kelola Kursus
                </a>

                <a href="{{ url('kelas') }}" class="{{ request()->is('kelas*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group' }}">
                    @if(request()->is('kelas*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->is('kelas*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Kelola Daftar Kelas
                </a>

                <a href="{{ url('admin/pengajar') }}" class="{{ request()->is('admin/pengajar*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group' }}">
                    @if(request()->is('admin/pengajar*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->is('admin/pengajar*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Kelola Akun Pengajar
                </a>

                <a href="{{ url('admin/laporan') }}" class="{{ request()->is('admin/laporan*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group' }}">
                    @if(request()->is('admin/laporan*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->is('admin/laporan*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Lihat Laporan
                </a>

                <a href="{{ route('admin.demo.index') }}" class="{{ request()->is('admin/demo*') ? 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg bg-blue-50 text-blue-700 relative mt-2' : 'flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors group mt-2' }}">
                    @if(request()->is('admin/demo*')) <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600 rounded-r-md"></div> @endif
                    <svg class="w-5 h-5 mr-3 {{ request()->is('admin/demo*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Kelola Demo Kelas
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

            <!-- Right: Admin User Profile -->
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
                    <p class="text-sm font-semibold text-white">ADMIN</p>
                    <p class="text-xs text-white/80">{{ auth()->user() ? auth()->user()->name : 'Admin User' }}</p>
                </div>
                <div class="h-9 w-9 rounded-full bg-[#c27418] flex items-center justify-center text-white font-bold ring-2 ring-[#e68a1d]">
                    A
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
