<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sada Ziels Bahasa - Wujudkan Impian Berkarier di Jerman</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased text-gray-800 bg-white selection:bg-[#F99920] selection:text-white flex flex-col min-h-screen">

    <!-- Top Navbar -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-[90px]">
                <!-- Logo -->
                <div class="flex items-center flex-shrink-0 cursor-pointer">
                    <div
                        class="bg-[#F99920] text-white rounded-full w-10 h-10 flex items-center justify-center mr-3 shadow-sm relative overflow-hidden">
                        <svg class="w-6 h-6 absolute" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        <div class="w-full h-full bg-white opacity-20 transform -rotate-45 -translate-x-3"></div>
                    </div>
                    <span class="font-extrabold text-gray-900 text-lg sm:text-xl tracking-tight uppercase">Sada <span
                            class="italic font-bold">Ziels</span> Bahasa</span>
                </div>

                <!-- Navigation Links (Desktop) -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-[#F99920] font-bold transition-colors">Beranda</a>
                    <a href="{{ route('demo-kelas') }}"
                        class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Demo Kelas</a>
                    <a href="#" class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Tentang
                        Kami</a>
                    <a href="#" class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Program
                        Kursus</a>
                    <a href="#" class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Blog</a>
                    <a href="#" class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Hubungi
                        Kami</a>
                </nav>

                <!-- Login Button -->
                <div class="flex items-center">
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center px-6 py-2.5 border-2 border-[#F99920] rounded-lg text-sm font-bold text-[#F99920] hover:bg-[#F99920] hover:text-white transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#F99920]">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                            </path>
                        </svg>
                        Login
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero Section -->
        <section class="relative bg-gray-900 h-[60vh] min-h-[500px] flex items-center justify-center">
            <!-- Background Image Placeholder (German Theme) directly via Unsplash -->
            <div class="absolute inset-0 w-full h-full">
                <img src="https://images.unsplash.com/photo-1541343672885-9be56236302a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
                    alt="Gedung Jerman" class="w-full h-full object-cover opacity-90" />
            </div>
            <!-- Overlay to add a little darkness if needed -->
            <div class="absolute inset-0 bg-blue-900/10 mix-blend-multiply"></div>
        </section>

        <!-- Main Content -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 pb-32">
            <!-- Main Heading -->
            <div
                class="mb-14 px-4 bg-white/70 relative z-10 w-full sm:-mt-[9rem] md:-mt-[11rem] lg:-mt-[14rem] rounded-xl text-center pb-2">
                <h1
                    class="text-3xl md:text-4xl lg:text-4xl leading-snug font-extrabold text-[#232323] drop-shadow-lg p-4 bg-white rounded-xl shadow-xl border border-gray-100">
                    Wujudkan Impian Berkarier di Jerman! Kursus Bahasa <br class="hidden lg:block" /> Jerman Online &
                    Offline untuk Masa Depan Gemilang!
                </h1>
            </div>

            <!-- Intro Two Columns -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <!-- Left Image -->
                <div class="relative w-full h-[400px] rounded-[2rem] overflow-hidden shadow-sm bg-gray-200">
                    <!-- Photo Placeholder -->
                    <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Peserta Ziels Bahasa" class="w-full h-full object-cover">
                </div>

                <!-- Right Text -->
                <div>
                    <h3 class="text-3xl font-bold text-[#F99920] mb-6">Selamat datang di Ziels Bahasa!</h3>
                    <p class="text-gray-700 text-lg leading-relaxed mb-6">
                        Setiap tahun, lebih dari 60 peserta memilih Ziels untuk belajar bahasa Jerman, baik secara
                        langsung di Denpasar dan Jimbaran, maupun secara online dari seluruh Indonesia, termasuk Jerman.
                    </p>
                    <p class="text-gray-700 text-lg leading-relaxed pt-2">
                        Ziels Bahasa sendiri didirikan pada tahun 2021 yang berdedikasi tinggi untuk memberikan
                        pendidikan berkualitas serta membangun jembatan bagi para siswa menuju peluang global, khususnya
                        di Jerman.
                    </p>
                </div>
            </div>
        </section>

        <!-- Orange CTA Banner Section -->
        <section class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8 pb-20">
            <!-- Tampilan spanduk full radius dari foto referensi -->
            <div
                class="bg-[#F99920] sm:rounded-3xl shadow-lg overflow-hidden flex flex-col md:flex-row items-center relative">
                <!-- Image Side -->
                <div class="w-full md:w-[45%] h-72 md:h-[400px] relative shrink-0">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Profesional Wanita" class="w-full h-full object-cover object-center opacity-95">
                </div>
                <!-- Content Side -->
                <div class="w-full md:w-[55%] p-10 md:p-14 text-white">
                    <h2
                        class="text-3xl md:text-[2.1rem] font-bold mb-8 leading-tight drop-shadow-sm text-white max-w-lg">
                        Kuasai Bahasa Jerman untuk Studi, Karier, atau Liburan Anda
                    </h2>
                    <a href="{{ route('user.daftar-kursus') }}"
                        class="inline-flex items-center px-8 py-3.5 bg-white text-[#F99920] rounded-lg font-bold text-lg hover:bg-gray-50 transition-colors shadow">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#363636] text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-16">

                <!-- Brand Column -->
                <div class="col-span-1 md:col-span-5 pr-0 md:pr-4">
                    <!-- Footer Logo Box -->
                    <div class="bg-white rounded-lg p-3 inline-flex items-center mb-6 shadow-sm border border-gray-200">
                        <div
                            class="bg-[#F99920] text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 flex-shrink-0 relative overflow-hidden">
                            <svg class="w-5 h-5 absolute" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="font-extrabold text-gray-900 text-lg tracking-tight uppercase">Sada <span
                                class="italic font-bold">Ziels</span> Bahasa</span>
                    </div>
                    <p class="text-[15px] text-gray-300 leading-relaxed text-left mt-2 max-w-[90%]">
                        Ziels Bahasa merupakan tempat belajar bahasa Jerman yang sangat nyaman dan mengutamakan kwalitas
                        serta mendalami lingkungan serta budaya dari Negara Jerman melalui informasi yang diberikan
                        dengan tenaga-tenaga Pengajar Ziels Bahasa dan lewat berbagai macam program yang menarik
                        lainnya.
                    </p>
                </div>

                <!-- Program Kami Column -->
                <div class="col-span-1 md:col-span-3">
                    <div class="mb-5 border-b border-gray-500 pb-3 block max-w-xs">
                        <h4 class="text-[#F99920] font-bold text-lg">Program Kami</h4>
                    </div>
                    <ul class="space-y-3 mt-4">
                        <li class="flex items-center">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-3"></span>
                            <a href="#" class="hover:text-white transition-colors text-sm font-medium">Paket Program</a>
                        </li>
                        <li class="flex items-center">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-3"></span>
                            <a href="#" class="hover:text-white transition-colors text-sm font-medium">Kursus Bahasa</a>
                        </li>
                    </ul>
                </div>

                <!-- Kontak Kami Column -->
                <div class="col-span-1 md:col-span-4">
                    <div class="mb-5 border-b border-gray-500 pb-3 block">
                        <h4 class="text-[#F99920] font-bold text-lg">Kontak Kami</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mt-6">
                        <!-- Left Sub-col -->
                        <div>
                            <div class="flex items-center text-white font-semibold mb-2 text-[15px]">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Lokasi 1
                            </div>
                            <p class="text-sm text-gray-300 mb-6 leading-relaxed bg-[#3a3a3a]/0">Jl. Mahendradatta Utara
                                2 Tegal Kertha, Denpasar Barat</p>

                            <div class="flex items-center text-white font-semibold mb-2 mt-8 text-[15px]">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                WhatsApp
                            </div>
                            <p class="text-sm text-gray-300">0812-3789-0005</p>
                        </div>

                        <!-- Right Sub-col -->
                        <div>
                            <div class="flex items-center text-white font-semibold mb-2 text-[15px]">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Lokasi 2
                            </div>
                            <p class="text-sm text-gray-300 mb-3 leading-relaxed">Jl. Kedokteran No.39, Jimbaran, Kec.
                                Kuta Sel, Kabupaten Badung, Bali 80361</p>
                            <a href="#"
                                class="inline-flex items-center px-4 py-1.5 bg-[#F99920] text-white text-xs font-bold rounded-md hover:bg-orange-500 transition-colors">
                                Lihat Maps
                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>

                            <div class="flex items-center text-white font-semibold mb-2 mt-7 text-[15px]">
                                <!-- Instagram minimal icon placeholder -->
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                                Instagram
                            </div>
                            <p class="text-sm text-gray-300 hover:text-white cursor-pointer transition-colors">
                                zielsbahasa</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright -->
            <div class="border-t border-gray-600 mt-16 pt-6 text-center">
                <p class="text-[13px] text-gray-400 font-medium">
                    &copy; 2026 Sada Ziels Bahasa
                </p>
            </div>
        </div>
    </footer>

</body>

</html>