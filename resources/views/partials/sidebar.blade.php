<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sidebar Aesthetic</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'gold': {
              50: '#fefce8',
              100: '#fef9c3',
              200: '#fef08a',
              300: '#fde047',
              400: '#facc15',
              500: '#eab308',
              600: '#ca8a04',
              700: '#a16207',
              800: '#854d0e',
              900: '#713f12',
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gray-50">

  <aside 
      x-data="{ open: true, openCommittee: false, openPayment: false, openKhairat: false, openEvents: false, openHistory: false, openProfile: false }" 
      :class="open ? 'w-64' : 'w-20'" 
      class="bg-gradient-to-b from-white to-gray-50 h-screen shadow-lg flex flex-col transition-all duration-300 ease-in-out border-r border-gray-100">

    <!-- Header (Logo) -->
    <div class="flex items-center justify-center p-4">
        <a href="{{ route('pic.dashboard') }}"> 
            <img src="{{ asset('images/logo.jpeg') }}" 
                 alt="Logo" 
                 class="h-10 w-10 rounded-full ring-2 ring-gold-200 shadow-sm hover:cursor-pointer hover:scale-105 transition">
        </a>
    </div>

    <!-- Toggle button -->
    <button @click="open = !open" 
            class="p-2 rounded-lg hover:bg-gold-50 mx-2 transition-colors duration-200"
            :class="open ? '' : 'mx-auto'">
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="h-5 w-5 text-gold-600" 
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <!-- Menu -->
    <nav class="flex-1 p-3 space-y-1">
        <!-- Dashboard -->
        <a href="{{ route('pic.dashboard') }}" 
           class="flex items-center p-3 rounded-xl hover:bg-gold-50 text-gray-700 font-medium transition-all duration-200 group">
            <div class="p-1.5 rounded-lg bg-gold-50 group-hover:bg-gold-100 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/>
              </svg>
            </div>
            <span x-show="open" x-transition class="ml-3">Dashboard</span>
        </a>

          <!-- Profile -->
        <div>
            <button @click="openProfile = !openProfile" 
                class="flex items-center w-full p-3 rounded-xl hover:bg-gold-50 text-gray-700 font-medium transition-all duration-200 group">
                <div class="p-1.5 rounded-lg bg-gold-50 group-hover:bg-gold-100 transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                </div>
                <span x-show="open" x-transition class="ml-3 flex-1 text-left">Profile</span>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" 
                     :class="openProfile ? 'rotate-180 transform transition duration-200' : 'transition duration-200'" 
                     class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openProfile && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/pic/profile" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Profile</a>
            </div>
            <div x-show="openProfile && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/pic/IDlist" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">List of ID</a>
            </div>
        </div>

        <!-- Committee -->
        <div>
            <button @click="openCommittee = !openCommittee" 
                class="flex items-center w-full p-3 rounded-xl hover:bg-gold-50 text-gray-700 font-medium transition-all duration-200 group">
                <div class="p-1.5 rounded-lg bg-gold-50 group-hover:bg-gold-100 transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8z"/>
                  </svg>
                </div>
                <span x-show="open" x-transition class="ml-3 flex-1 text-left">Ahli Kariah</span>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" 
                     :class="openCommittee ? 'rotate-180 transform transition duration-200' : 'transition duration-200'" 
                     class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openCommittee && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/senaraiahli" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Senarai Ahli Kariah</a>
                <a href="/pic/members/create" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Tambah Ahli</a>
                <a href="/laporanahli" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Laporan Ahli</a>
            </div>
        </div>

        <!-- Payment -->
        <div>
            <button @click="openPayment = !openPayment" 
                class="flex items-center w-full p-3 rounded-xl hover:bg-gold-50 text-gray-700 font-medium transition-all duration-200 group">
                <div class="p-1.5 rounded-lg bg-gold-50 group-hover:bg-gold-100 transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M12 8c-2.21 0-4 .79-4 2s1.79 2 4 2 4 .79 4 2-1.79 2-4 2m0-10c2.21 0 4 .79 4 2s-1.79 2-4 2-4 .79-4 2 1.79 2 4 2"/>
                  </svg>
                </div>
                <span x-show="open" x-transition class="ml-3 flex-1 text-left">Kewangan</span>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" 
                     :class="openPayment ? 'rotate-180 transform transition duration-200' : 'transition duration-200'" 
                     class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openPayment && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/finance" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Kewangan dan Sumbangan</a>
                <a href="/report" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Laporan Transaksi</a>
            </div>
        </div>

        <!-- Khairat Claims -->
        <div>
            <button @click="openKhairat = !openKhairat" 
                class="flex items-center w-full p-3 rounded-xl hover:bg-gold-50 text-gray-700 font-medium transition-all duration-200 group">
                <div class="p-1.5 rounded-lg bg-gold-50 group-hover:bg-gold-100 transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M7 21h10a2 2 0 002-2V7l-5-5H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                  </svg>
                </div>
                <span x-show="open" x-transition class="ml-3 flex-1 text-left">Tuntutan</span>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" 
                     :class="openKhairat ? 'rotate-180 transform transition duration-200' : 'transition duration-200'" 
                     class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openKhairat && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/list" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Tuntutan Khairat</a>
                
            </div>
        </div>

        <!-- Events -->
        <div>
            <button @click="openEvents = !openEvents" 
                class="flex items-center w-full p-3 rounded-xl hover:bg-gold-50 text-gray-700 font-medium transition-all duration-200 group">
                <div class="p-1.5 rounded-lg bg-gold-50 group-hover:bg-gold-100 transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <span x-show="open" x-transition class="ml-3 flex-1 text-left">Events & Announcements</span>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" 
                     :class="openEvents ? 'rotate-180 transform transition duration-200' : 'transition duration-200'" 
                     class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openEvents && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/pic/events/add" class="block p-2 pl-3 rounded-lg hover:bg-gold-50 text-gray-600 text-sm transition-colors">Add Events</a>
            </div>
        </div>

     
      
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-100 mt-auto">
      <div class="flex items-center justify-center">
        <div class="h-1 w-12 bg-gold-200 rounded-full"></div>
      </div>
    </div>
  </aside>

  <!-- Alpine.js -->
  <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>