<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Demo Kelas - Sada Ziels Bahasa</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js Load Script (In case app.js doesn't auto bind correctly via standard breeze for this specific route setup, let's inject it safely) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- YouTube API -->
    <script>
        var tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

        window.onYouTubeIframeAPIReady = function() {
            window.dispatchEvent(new Event('youtube-api-ready'));
        };
    </script>
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen" x-data="demoApp()" x-init="initPlayer()">

    <!-- Top Navbar -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-[90px]">
                <!-- Logo -->
                <div class="flex items-center flex-shrink-0 cursor-pointer" onclick="window.location.href='/'">
                    <div class="bg-[#F99920] text-white rounded-full w-10 h-10 flex items-center justify-center mr-3 shadow-sm relative overflow-hidden">
                        <svg class="w-6 h-6 absolute" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <div class="w-full h-full bg-white opacity-20 transform -rotate-45 -translate-x-3"></div>
                    </div>
                    <span class="font-extrabold text-gray-900 text-lg sm:text-xl tracking-tight uppercase">Sada <span class="italic font-bold">Ziels</span> Bahasa</span>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Beranda</a>
                    <a href="{{ route('demo-kelas') }}" class="text-[#F99920] font-bold transition-colors">Demo Kelas</a>
                    <a href="#" class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Tentang Kami</a>
                    <a href="#" class="text-gray-600 hover:text-[#F99920] font-semibold transition-colors">Program Kursus</a>
                </nav>

                <!-- Login Button -->
                <div class="flex items-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-2.5 border-2 border-[#F99920] rounded-lg text-sm font-bold text-[#F99920] hover:bg-[#F99920] hover:text-white transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#F99920]">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Login
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6">
        
        <div class="max-w-4xl w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 transition-all duration-700 ease-in-out relative min-h-[500px] flex flex-col">
            
            <!-- STEP 1: VIDEO PHASE -->
            <div x-show="!quizStarted" 
                 x-transition:leave="transition ease-in duration-500"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="absolute inset-0 flex flex-col w-full h-full bg-white z-20">
                
                <div class="p-8 text-center border-b border-gray-100">
                    <h2 class="text-2xl font-extrabold text-gray-900">Video Perkenalan & Pembelajaran Singkat</h2>
                    <p class="text-gray-500 mt-2 text-sm">Tonton video interaktif ini. Kuis akan otomatis dimulai setelah video selesai.</p>
                </div>
                
                <div class="flex-grow relative bg-black w-full" id="video-container">
                    <!-- The iframe API injects here. Using a 30s timer placeholder or short video -->
                    <div id="youtube-player" class="absolute inset-0 w-full h-full"></div>
                </div>

                <!-- Skip button for testing purposes -->
                <button @click="finishVideo()" class="absolute bottom-4 right-4 bg-white/20 hover:bg-white/40 backdrop-blur-sm text-white px-4 py-2 rounded-lg text-xs font-semibold transition z-50">
                    Skip Video (Demo) >>
                </button>
            </div>

            <!-- STEP 2: QUIZ PHASE -->
            <div x-show="quizStarted"
                 x-cloak
                 x-transition:enter="transition ease-out duration-700 delay-300"
                 x-transition:enter-start="opacity-0 transform translate-y-8"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="p-8 sm:p-12 w-full h-full flex flex-col flex-grow z-10">
                
                <!-- Progress Header -->
                <div class="flex justify-between items-center mb-8 border-b border-gray-100 pb-4">
                    <h2 class="text-2xl font-extrabold text-[#F99920]">Kuis: {{ $demo->judul_demo }}</h2>
                    <span class="text-sm font-bold text-gray-500 bg-gray-100 px-4 py-1.5 rounded-full" x-show="!quizFinished">
                        Soal <span x-text="currentQuestionIndex + 1"></span> dari <span x-text="questions.length"></span>
                    </span>
                </div>

                <!-- Question Area -->
                <div x-show="!quizFinished" class="flex-grow flex flex-col">
                    <div class="mb-10">
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-800 leading-snug" x-text="questions[currentQuestionIndex].text"></h3>
                    </div>

                    <!-- Answers Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-auto">
                        <template x-for="(option, index) in questions[currentQuestionIndex].options" :key="index">
                            <button @click="answer(option.correct)" 
                                    class="text-left w-full p-5 border-2 border-gray-100 rounded-xl hover:border-[#F99920] hover:bg-orange-50 focus:ring-4 focus:ring-orange-100 transition-all group flex items-start">
                                <span class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 text-gray-600 font-bold flex items-center justify-center mr-4 group-hover:bg-[#F99920] group-hover:text-white transition-colors" x-text="option.label"></span>
                                <span class="text-lg font-semibold text-gray-700 group-hover:text-gray-900 mt-0.5" x-text="option.text"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- STEP 3: RESULTS PHASE -->
                <div x-show="quizFinished" x-cloak class="flex-grow flex flex-col items-center justify-center text-center py-10"
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100">
                    
                    <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-12 h-12 text-[#F99920]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>

                    <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Kuis Selesai!</h2>
                    <p class="text-xl text-gray-600 mb-8">
                        Anda menjawab <span class="font-bold text-[#F99920] text-3xl mx-1" x-text="score"></span> benar dari <span x-text="questions.length" class="text-2xl font-bold text-gray-800"></span> soal. <br>
                        Skor Anda: <span class="font-bold text-blue-600 text-3xl mx-1" x-text="score * 20"></span>!
                    </p>

                    <div class="max-w-md w-full p-6 bg-gray-50 border border-gray-100 rounded-2xl mb-8">
                        <p class="text-gray-700 font-medium mb-4">Langkah awal yang luar biasa! Mari lanjutkan proses belajar Anda secara menyeluruh dan raih tujuan karir Anda di Jerman.</p>
                        
                        <a href="{{ route('user.daftar-kursus') }}" class="w-full inline-flex items-center justify-center px-8 py-4 bg-[#F99920] text-white rounded-xl font-bold text-lg hover:bg-orange-600 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                            Tertarik mendaftar kursus?
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- Simple Footer for Demo Page -->
    <footer class="bg-white border-t border-gray-200 py-6 text-center">
        <p class="text-sm text-gray-500 font-medium">&copy; {{ date('Y') }} Sada Ziels Bahasa.</p>
    </footer>

    <!-- Alpine.js Application Logic -->
    <script>
        function demoApp() {
            return {
                quizStarted: false,
                currentQuestionIndex: 0,
                score: 0,
                quizFinished: false,
                player: null,
                
                // Bank Soal dari Database
                questions: @json($questions),

                initPlayer() {
                    const url = "{{ $demo->link_video ?? '' }}";
                    let videoIdStr = 'A1yOa_f_YqE'; // Default fallback
                    const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))((\w|-){11})/);
                    if (match && match[1]) {
                        videoIdStr = match[1];
                    }
                    // Listen to global Youtube API Ready event defined in the head
                    window.addEventListener('youtube-api-ready', () => {
                        this.player = new YT.Player('youtube-player', {
                            // Using a short 30-sec YouTube placeholder video 
                            // This is a common copyright-free nature short / sample
                            // I chose "7n9IOH0OvkY" (a short scenic video) or "rBumogHNXvE"
                            // User can replace this with their real german demo video!
                            videoId: videoIdStr, 
                            playerVars: {
                                'playsinline': 1,
                                'rel': 0,
                                'showinfo': 0,
                            },
                            events: {
                                'onStateChange': this.onPlayerStateChange.bind(this)
                            }
                        });
                    });
                },

                onPlayerStateChange(event) {
                    // event.data == 0 means ended.
                    if (event.data === 0) {
                        this.finishVideo();
                    }
                },

                finishVideo() {
                    // Stop video just in case
                    if(this.player && typeof this.player.stopVideo === 'function') {
                        this.player.stopVideo();
                    }
                    
                    // Trigger fade transition
                    setTimeout(() => {
                        this.quizStarted = true;
                    }, 400); // Set slight delay for smoothness
                },

                answer(isCorrect) {
                    if (isCorrect) {
                        this.score++;
                    }
                    
                    if (this.currentQuestionIndex < this.questions.length - 1) {
                        this.currentQuestionIndex++;
                    } else {
                        // Finish quiz
                        this.quizFinished = true;
                    }
                }
            }
        }
    </script>
</body>
</html>
