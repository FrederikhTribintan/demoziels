<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Reset Password - Sada Ziels Bahasa</title>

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
        <div class="text-center mb-6">
            <h1 class="text-xl font-semibold text-gray-900 tracking-tight">Sada Ziels Bahasa</h1>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-2 tracking-tight mb-2">Reset Password</h2>
            <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                {{ __('Silakan buat password baru Anda di bawah ini.') }}
            </p>
        </div>

        <!-- Session Status / Errors -->
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 p-3 rounded-2xl border border-red-100">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                       placeholder="Email@example.com"
                       class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-gray-900 placeholder-gray-400 bg-gray-50/50 hover:bg-gray-50 focus:bg-white transition-all shadow-sm">
            </div>

            <!-- Password -->
            <div>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       placeholder="Password Baru"
                       class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-gray-900 placeholder-gray-400 bg-gray-50/50 hover:bg-gray-50 focus:bg-white transition-all shadow-sm">
            </div>

            <!-- Confirm Password -->
            <div>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       placeholder="Konfirmasi Password Baru"
                       class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-gray-900 placeholder-gray-400 bg-gray-50/50 hover:bg-gray-50 focus:bg-white transition-all shadow-sm">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3.5 rounded-2xl transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 mt-4 outline-none">
                {{ __('Simpan Password Baru') }}
            </button>
        </form>

        <!-- Footer Links -->
        <div class="mt-8 text-center space-y-3 relative z-10 pt-2 border-t border-gray-100">
            <p class="text-xs text-gray-400 space-x-1 font-medium">
                <a href="#" class="hover:text-gray-600 transition-colors">Terms of Use</a>
                <span>&middot;</span>
                <a href="#" class="hover:text-gray-600 transition-colors">Privacy Policy</a>
            </p>
        </div>
    </div>

</body>
</html>
