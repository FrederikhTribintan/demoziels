<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Sada Ziels Bahasa</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 flex items-center justify-center min-h-screen p-4 sm:p-0">

    <div class="w-full max-w-[360px] bg-white rounded-[2.5rem] shadow-2xl overflow-hidden px-8 py-10 relative border-4 border-gray-100 ring-1 ring-gray-900/5">
        <!-- Decoration Line -->
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-blue-600 to-indigo-600"></div>

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-xl font-semibold text-gray-900 tracking-tight">Sada Ziels Bahasa</h1>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-2 tracking-tight">Login</h2>
        </div>

        <!-- Session Status / Errors -->
        <x-auth-session-status class="mb-4" :status="session('status')" />
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 p-3 rounded-2xl border border-red-100">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                       placeholder="Email@example.com"
                       class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-gray-900 placeholder-gray-400 bg-gray-50/50 hover:bg-gray-50 focus:bg-white transition-all shadow-sm">
            </div>

            <!-- Password -->
            <div>
                <input id="password" type="password" name="password" required autocomplete="current-password" 
                       placeholder="Password"
                       class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-gray-900 placeholder-gray-400 bg-gray-50/50 hover:bg-gray-50 focus:bg-white transition-all shadow-sm">
                
                @if (Route::has('password.request'))
                    <div class="mt-3 ml-1">
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline font-medium transition-colors">
                            Forgot Password?
                        </a>
                    </div>
                @endif
            </div>

            <!-- Login Button -->
            <button type="submit" class="w-full py-3.5 px-4 mt-2 border border-transparent rounded-2xl shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors uppercase tracking-wider">
                MASUK
            </button>
        </form>
        <!-- Google Login -->
        <div class="mt-4">
            <a href="{{ route('google.redirect') }}" class="w-full flex items-center justify-center py-3.5 px-4 border border-gray-300 rounded-2xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg"><path d="M533.5 278.4c0-18.4-1.6-36.1-4.5-53.5H272v101.1h146.9c-6.4 34.4-25.4 63.5-54 83v68.9h87.3c51-47 80.3-116.5 80.3-199.5z" fill="#4285F4"/><path d="M272 544.3c72.6 0 133.6-24.1 178.2-65.5l-87.3-68.9c-24.3 16.1-55.2 25.6-90.9 25.6-69.9 0-129-47.1-150.1-110.2H31.9v69.3c44.7 88.6 135.5 150 240.1 150z" fill="#34A853"/><path d="M121.9 326.3c-9.5-28.5-9.5-59.2 0-87.7V169h-90c-38.6 74.7-38.6 165.3 0 240l90-69.7z" fill="#FBBC05"/><path d="M272 107.1c39.4-.6 77.4 14.9 106.1 42.9l79.3-79.3C415.3 22.7 344.6-2.5 272 0 166.4 0 75.6 61.4 31 150l90 69.6c21-63.1 80.2-110.2 151-110.2z" fill="#EA4335"/></svg>
                <span class="ml-2">Login dengan Google</span>
            </a>
        </div>

        <div class="mt-8 text-center">
            <p class="text-sm text-gray-600 font-medium">Baru pertama kali? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-bold transition-colors hover:underline">Daftar disini</a>
            </p>
        </div>

    </div>

</body>
</html>
