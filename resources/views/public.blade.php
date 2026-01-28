<!DOCTYPE html>
<html lang="en">
<html lang="ms" class="scroll-smooth">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJariah eKhairat</title>
    <link rel="icon" href="{{ asset('asset/images/ekhairat.ico') }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }
        
        .hero-section {
            margin-top: 0;
        }
        
        .gradient-yellow {
            background: linear-gradient(135deg, #fefce8 0%, #fef9c3 50%, #fef08a 100%);
        }
        
        .gradient-grey {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        .flip-card {
            perspective: 1000px;
        }
        
        .flip-card-inner {
            transition: transform 0.6s;
            transform-style: preserve-3d;
        }
        
        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }
        
        .flip-card-front, .flip-card-back {
            backface-visibility: hidden;
            position: absolute;
            top: 0;
            left: 0;
        }
        
        .flip-card-back {
            transform: rotateY(180deg);
        }
    </style>
</head>
<body class="font-sans antialiased bg-white text-gray-900">

    {{-- Header Section --}}
    <header class="sticky-header bg-white/95 shadow-sm border-b border-gray-100">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logos.png') }}" alt="Logo Masjid" class="h-10 w-auto">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">DJariah</h1>
                        <p class="text-sm text-gray-600">eKhairat</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#hero" class="text-gray-700 hover:text-yellow-600 font-medium transition duration-300">Utama</a>
                    <div class="relative group inline-block">
                        <a href="#sahabat" class="text-gray-700 hover:text-yellow-600 font-medium transition duration-300 flex items-center">
                            Sahabat
                            <!-- dropdown icon -->
                            <svg class="w-4 h-4 ml-1 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>

                        <!-- dropdown menu -->
                        <div class="absolute left-0 top-full mt-2 w-44 bg-white shadow-lg rounded-lg opacity-0 invisible 
                                    group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="/checkstatus" class="block px-4 py-2 hover:bg-gray-100">Status Sahabat</a>
                        </div>
                    </div>

                    <a href="#us" class="text-gray-700 hover:text-yellow-600 font-medium transition duration-300">Tentang Kami</a>
                    <a href="#kolaborasi" class="text-gray-700 hover:text-yellow-600 font-medium transition duration-300">Kolaborasi</a>
                    <a href="#pakej" class="text-gray-700 hover:text-yellow-600 font-medium transition duration-300">Pakej</a>
                    <a href="#footer" class="text-gray-700 hover:text-yellow-600 font-medium transition duration-300">Hubungi</a>
                </div>

                <!-- CTA Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="/login" class="text-gray-700 hover:text-yellow-600 font-medium transition duration-300">Log Masuk</a>
                    <a href="/pilihan" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 px-4 py-2 rounded-lg font-medium transition duration-300 transform hover:scale-105">
                        Daftar Akaun
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="text-gray-700 hover:text-yellow-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    {{-- Hero Section --}}
    <section id="hero" class="hero-section relative min-h-screen flex items-center">
        <!-- Background image dengan cover -->
        <div class="absolute inset-0 z-0">
            <img 
                src="https://png.pngtree.com/thumb_back/fh260/background/20240703/pngtree-beautiful-daytime-view-of-masjid-al-nabawi-medina-saudi-arabia-image_15851970.jpg" 
                alt="Masjid Al Nabawi" 
                class="w-full h-full object-cover"
            >
            <!-- Overlay gelap untuk readability -->
            <div class="absolute inset-0 bg-black/50"></div>
        </div>

        <!-- Content di atas background -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-white py-20">
            <div class="flex flex-col items-start text-left max-w-4xl">
                <div class="flex items-center space-x-3 mb-6">
                    <img src="{{ asset('images/logos.png') }}" alt="Logo Masjid" class="h-16 w-auto drop-shadow-lg">
                    <h1 class="text-5xl font-extrabold tracking-tight">DJariah</h1>
                </div>

                <h1 class="text-6xl md:text-7xl mb-6 font-semibold">eKhairat</h1>
                
                <p class="text-xl md:text-2xl mb-8 leading-relaxed max-w-3xl">
                    Satu komuniti. Satu tujuan. Saling membantu ketika waktu memerlukan.<br>
                    Selamat datang ke Portal Rasmi Khairat Kematian. Sertai kami dalam usaha murni,<br>
                    membina jaringan sokongan sesama ahli.
                </p>
                
                <div class="flex gap-4 flex-wrap">
                    <a href="#us" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-3 px-6 rounded-lg transform transition duration-300 ease-out hover:scale-105">
                        Ketahui Lebih Lanjut
                    </a>
                   
                </div>
            </div>
        </div>
    </section>

    {{-- Top Sahabat Kariah --}}
    @include('partials.sahabat')
    

   {{-- How It Works Section --}}
<section id="us" class="py-24 bg-gradient-to-br from-gray-50 to-yellow-50/30">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-20">
      <div class="inline-flex items-center gap-2 bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm font-medium mb-6 border border-yellow-200">
        <i class="fas fa-lightbulb text-yellow-600"></i>
        Proses Mudah & Cepat
      </div>
      <h2 class="text-5xl font-bold text-gray-900 mb-6">
        Bagaimana <span class="text-yellow-600 relative">Djariah
          <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 10" fill="none">
            <path d="M0 8C50 2 150 2 200 8" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"/>
          </svg>
        </span> Membantu
      </h2>
      <p class="text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
        Transformasi urusan khairat tradisional kepada digital dengan proses yang lebih mudah, 
        pantas dan telus melalui platform kami.
      </p>
    </div>

    <!-- Desktop Timeline -->
    <div class="hidden lg:block relative">
      <!-- Connecting Line -->
      <div class="absolute top-20 left-0 right-0 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full"></div>
      
      <div class="grid grid-cols-4 gap-8 relative z-10">
        @php
          $steps = [
            [
              'number' => '1',
              'title' => 'Daftar Ahli Digital',
              'description' => 'Isi maklumat diri secara online dengan selamat dan pantas tanpa perlu borang fizikal.',
              'step' => 'langkah 1',
              'color' => 'yellow'
            ],
            [
              'number' => '2',
              'title' => 'Proses Pembayaran',
              'description' => 'Lengkapkan bayaran yuran, dan keahlian anda akan aktif dalam masa yang singkat',
              'step' => 'langkah 2',
              'color' => 'blue'
            ],
            [
              'number' => '3',
              'title' => 'Lindungan Aktif',
              'description' => 'Perlindungan khairat automatik aktif sejurus selepas pembayaran disahkan.',
              'step' => 'langkah 3',
              'color' => 'green'
            ],
            [
              'number' => '4',
              'title' => 'Tuntutan Pantas',
              'description' => 'Proses tuntutan yang lebih cepat, sistematik dan telus apabila diperlukan.',
              'step' => 'langkah 4',
              'color' => 'purple'
            ]
          ];
        @endphp

        @foreach($steps as $step)
        <div class="group text-center">
          <!-- Step Card -->
          <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 border border-gray-100 relative overflow-hidden">
            <!-- Hover Effect Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-{{ $step['color'] }}-50 to-white opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            

            <!-- Icon -->
           <!-- Step Number -->
          <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center 
            rounded-xl bg-{{ $step['color'] }}-100 text-{{ $step['color'] }}-600 
            text-2xl font-bold group-hover:scale-110 transition-transform duration-300">
                {{ $step['number'] }}
                      </div>


            <!-- Content -->
            <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10">{{ $step['title'] }}</h3>
            <p class="text-gray-600 leading-relaxed relative z-10">{{ $step['description'] }}</p>

           
          </div>

        </div>
        @endforeach
      </div>
    </div>

    <!-- Mobile Timeline -->
    <div class="lg:hidden space-y-8">
      @foreach($steps as $step)
      <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
        <div class="flex items-start gap-4">
          <!-- Step Number -->
          <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-2xl bg-{{ $step['color'] }}-500 text-white text-xl font-bold shadow-lg">
            {{ $step['number'] }}
          </div>
          
          <!-- Content -->
          <div class="flex-1">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-{{ $step['color'] }}-100 text-{{ $step['color'] }}-600">
                <i class="{{ $step['number'] }}"></i>
              </div>
              <h3 class="text-lg font-bold text-gray-900">{{ $step['title'] }}</h3>
            </div>
            <p class="text-gray-600 text-sm leading-relaxed">{{ $step['description'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- CTA Section -->
    
  </div>
</section>

 {{-- Mengapa Kami --}} 
 @include('partials.whyus')


    {{-- Manfaat Section --}} 
    <!-- <section class="py-20 gradient-grey">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
               
                <div class="text-center lg:text-left">
                    <h2 class="text-5xl font-extrabold leading-tight text-gray-900">
                        Manfaat Yang Anda <br> <span class="text-yellow-700">Perolehi</span>
                    </h2>
                </div>

               
                <div class="space-y-4">
                    @php
                        $benefits = [
                            'Mengurangkan kerja pentadbiran manual',
                            'Meningkatkan ketelusan dalam pengurusan dana',
                            'Memudahkan proses tuntutan khairat',
                            'Akses maklumat 24/7 di mana-mana',
                            'Keselamatan data yang terjamin',
                            'Laporan dan analisis yang komprehensif'
                        ];
                    @endphp
                    
                    @foreach($benefits as $benefit)
                    <div class="flex items-start gap-4 p-4 rounded-lg bg-white/50 backdrop-blur-sm border border-yellow-200 transition-all duration-200 hover:bg-white hover:shadow-md">
                        <span class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-yellow-500 text-white rounded-full mt-0.5">
                            <i class="fas fa-check text-sm"></i>
                        </span>
                        <div>
                            <span class="font-medium text-gray-900">{{ $benefit }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section> -->

     @include('partials.collab')

   {{-- Packages Section --}}
        @include('partials.pakej')


    {{-- Footer --}}
           <footer id="footer" class="bg-gray-900 text-white pt-12 pb-6">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Company Info -->
            <div class="md:col-span-2">
                <h3 class="text-xl font-bold mb-4">DJariah</h3>
                <p class="text-gray-300 mb-6 max-w-lg">
                    Platform digital khairat yang memudahkan pengurusan dana kematian dengan efisien, selamat dan telus.
                </p>
                <div class="flex space-x-6 mt-6">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-djariah-100 rounded flex items-center justify-center">
                            <i class="fas fa-shield-alt text-djariah-600 text-xs"></i>
                        </div>
                        <span class="text-gray-400 text-sm">Selamat</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-djariah-100 rounded flex items-center justify-center">
                            <i class="fas fa-bolt text-djariah-600 text-xs"></i>
                        </div>
                        <span class="text-gray-400 text-sm">Pantas</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-djariah-100 rounded flex items-center justify-center">
                            <i class="fas fa-mobile-alt text-djariah-600 text-xs"></i>
                        </div>
                        <span class="text-gray-400 text-sm">Mudah Alih</span>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Hubungi Kami</h4>
                <ul class="space-y-3">
                    <li class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-3 text-yellow-400 text-sm"></i>
                        <span class="text-gray-300 text-sm">Kuala Lumpur, Malaysia</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone mr-3 text-yellow-400 text-sm"></i>
                        <span class="text-gray-300 text-sm">+60 16-210 6434</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-3 text-yellow-400 text-sm"></i>
                        <span class="text-gray-300 text-sm">hello@djariah.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 mt-8 pt-6 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-400 text-sm mb-3 md:mb-0">
                &copy; 2024 DJariah. Hak Cipta Terpelihara.
            </p>
            <p class="text-gray-400 text-sm">
                Web Ini Di Sediakan Oleh DasarJati Sdn. Bhd.
            </p>
        </div>
    </div>
</footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const sections = document.querySelectorAll("section[id]");
        const navLinks = document.querySelectorAll("header nav a");

        // Function update active link
        function activateMenu() {
            let scrollY = window.pageYOffset;

            sections.forEach((sec) => {
                const sectionTop = sec.offsetTop - 80; // offset sikit bawah header
                const sectionHeight = sec.offsetHeight;
                const sectionId = sec.getAttribute("id");

                if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                    navLinks.forEach((link) => {
                        link.classList.remove("text-yellow-600", "font-bold");
                        link.classList.add("text-gray-700");
                        if (link.getAttribute("href") === "#" + sectionId) {
                            link.classList.add("text-yellow-600", "font-bold");
                            link.classList.remove("text-gray-700");
                        }
                    });
                }
            });
        }

        window.addEventListener("scroll", activateMenu);

        // Bila klik menu, highlight dia juga
        navLinks.forEach((link) => {
            link.addEventListener("click", () => {
                navLinks.forEach(l => l.classList.remove("text-yellow-600", "font-bold"));
                link.classList.add("text-yellow-600", "font-bold");
            });
        });
    });
          const wrapper = document.getElementById("carousel-wrapper");
        const carousel = document.getElementById("carousel");
        const items = carousel.querySelectorAll(".carousel-item");
        let currentIndex = 0;

        const prevBtn = document.getElementById("prev");
        const nextBtn = document.getElementById("next");

        function updateCarousel() {
            const cardWidth = items[0].offsetWidth + 20; // width + gap
            const visibleCards = Math.floor(wrapper.offsetWidth / cardWidth);
            const maxIndex = items.length - visibleCards;

            if (currentIndex < 0) currentIndex = 0;
            if (currentIndex > maxIndex) currentIndex = maxIndex;

            const offset = currentIndex * cardWidth;
            carousel.style.transform = `translateX(-${offset}px)`;

            prevBtn.disabled = currentIndex === 0;
            nextBtn.disabled = currentIndex === maxIndex;
        }

        nextBtn.addEventListener("click", () => {
            currentIndex++;
            updateCarousel();
        });

        prevBtn.addEventListener("click", () => {
            currentIndex--;
            updateCarousel();
        });

        // Handle window resize
        window.addEventListener('resize', updateCarousel);

        // Initialize
        updateCarousel();

        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const finalValue = parseInt(counter.getAttribute('data-final'));
                const duration = 2000;
                const step = finalValue / (duration / 10);
                let currentValue = 0;
                
                const timer = setInterval(() => {
                    currentValue += step;
                    if (currentValue >= finalValue) {
                        currentValue = finalValue;
                        clearInterval(timer);
                    }
                    counter.textContent = Math.floor(currentValue).toLocaleString();
                }, 16);
            });
        }

        document.addEventListener('DOMContentLoaded', animateCounters);


    </script>
</body>
</html>