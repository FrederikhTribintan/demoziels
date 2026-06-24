<!DOCTYPE html>
<html>
<head>
    <title>Ziels Bahasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div style="display:flex;">
        
        <!-- Sidebar -->
        <div style="width:200px; background:#2c3e50; color:white; min-height:100vh; padding:20px;">
            <h3>Ziels</h3>
            <hr>

            @auth
                <p>{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button style="background:red; color:white; padding:10px;">
    Logout
</button>
</form>
            @endauth

            @yield('sidebar')
        </div>

        <!-- Content -->
        <div style="flex:1; padding:20px;">
            @yield('content')
        </div>

    </div>

</body>
</html>