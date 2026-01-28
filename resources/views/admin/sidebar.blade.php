<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sidebar Dark Grey</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'gray': {
              50: '#f9fafb',
              100: '#f3f4f6',
              200: '#e5e7eb',
              300: '#d1d5db',
              400: '#9ca3af',
              500: '#6b7280',
              600: '#4b5563',
              700: '#374151',
              800: '#1f2937',
              900: '#111827',
            },
            'emerald': {
              50: '#ecfdf5',
              100: '#d1fae5',
              200: '#a7f3d0',
              300: '#6ee7b7',
              400: '#34d399',
              500: '#10b981',
              600: '#059669',
              700: '#047857',
              800: '#065f46',
              900: '#064e3b',
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gray-900">

  <aside 
      x-data="{ open: true, openCommittee: false, openPayment: false, openKhairat: false, openEvents: false, openHistory: false, openProfile: false }" 
      :class="open ? 'w-64' : 'w-20'" 
      class="bg-gradient-to-b from-gray-800 to-gray-900 h-screen shadow-xl flex flex-col transition-all duration-300 ease-in-out border-r border-gray-700 relative overflow-hidden">

    <!-- Header (Logo) -->
    <div class="flex items-center justify-center p-4 relative z-10">
        <a href="{{ route('pic.dashboard') }}"> 
            <div class="relative">
                <img src="{{ asset('images/logo.jpeg') }}" 
                     alt="Logo" 
                     class="h-12 w-12 rounded-full ring-2 ring-gray-600 shadow-lg hover:cursor-pointer hover:scale-105 transition duration-300 hover:ring-emerald-400">
                <div class="absolute -inset-1 rounded-full ring-2 ring-gray-500 opacity-40"></div>
            </div>
        </a>
    </div>

    <!-- Toggle button -->
    <button @click="open = !open" 
            class="p-2 rounded-lg hover:bg-gray-700 mx-2 transition-all duration-300 relative z-10 group"
            :class="open ? '' : 'mx-auto'">
        <div class="p-1.5 rounded-lg bg-gray-700 group-hover:bg-gray-600 transition-colors border border-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-5 w-5 text-gray-300" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </div>
    </button>

    <!-- Menu -->
    <nav class="flex-1 p-3 space-y-1 relative z-10">
        <!-- Dashboard -->

        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center p-3 rounded-xl hover:bg-gray-700 text-gray-200 font-medium transition-all duration-300 group shadow-sm hover:shadow-md border border-transparent hover:border-gray-600">
            <div class="p-1.5 rounded-lg bg-gray-700 group-hover:bg-emerald-500 transition-colors border border-gray-600 group-hover:border-emerald-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/>
              </svg>
            </div>
            <span x-show="open" x-transition class="ml-3 text-gray-200 group-hover:text-white">Laman Utama</span>
        </a>


       <div>
            <button @click="openPayment = !openPayment" 
                class="flex items-center w-full p-3 rounded-xl hover:bg-gray-700 text-gray-200 font-medium transition-all duration-300 group shadow-sm hover:shadow-md border border-transparent hover:border-gray-600">
                <div class="p-1.5 rounded-lg bg-gray-700 group-hover:bg-emerald-500 transition-colors border border-gray-600 group-hover:border-emerald-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M12 8c-2.21 0-4 .79-4 2s1.79 2 4 2 4 .79 4 2-1.79 2-4 2m0-10c2.21 0 4 .79 4 2s-1.79 2-4 2-4 .79-4 2 1.79 2 4 2"/>
                  </svg>
                </div>
                <span x-show="open" x-transition class="ml-3 flex-1 text-left text-gray-200 group-hover:text-white">Pengesahan</span>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" 
                     :class="openPayment ? 'rotate-180 transform transition duration-300 text-emerald-400' : 'transition duration-300 text-gray-400'" 
                     class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openPayment && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/admin/dashboard" class="block p-2 pl-3 rounded-lg hover:bg-gray-700 text-gray-300 text-sm transition-colors border border-transparent hover:border-gray-600">Masjid/Surau</a>
                <a href="/user-approval" class="block p-2 pl-3 rounded-lg hover:bg-gray-700 text-gray-300 text-sm transition-colors border border-transparent hover:border-gray-600">Ahli Kariah</a>
            </div>
        </div>

        <!-- <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center p-3 rounded-xl hover:bg-gray-700 text-gray-200 font-medium transition-all duration-300 group shadow-sm hover:shadow-md border border-transparent hover:border-gray-600">
            <div class="p-1.5 rounded-lg bg-gray-700 group-hover:bg-emerald-500 transition-colors border border-gray-600 group-hover:border-emerald-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/>
              </svg>
            </div>
            <span x-show="open" x-transition class="ml-3 text-gray-200 group-hover:text-white">Senarai Pengesahan</span>
        </a> -->

        <a href="{{ route('admin.list.masjid') }}" 
           class="flex items-center p-3 rounded-xl hover:bg-gray-700 text-gray-200 font-medium transition-all duration-300 group shadow-sm hover:shadow-md border border-transparent hover:border-gray-600">
            <div class="p-1.5 rounded-lg bg-gray-700 group-hover:bg-emerald-500 transition-colors border border-gray-600 group-hover:border-emerald-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/>
              </svg>
            </div>
            <span x-show="open" x-transition class="ml-3 text-gray-200 group-hover:text-white">Senarai Masjid/Surau</span>
        </a>
        <!-- Committee -->
        <div>
            <button @click="openCommittee = !openCommittee" 
                class="flex items-center w-full p-3 rounded-xl hover:bg-gray-700 text-gray-200 font-medium transition-all duration-300 group shadow-sm hover:shadow-md border border-transparent hover:border-gray-600">
                <div class="p-1.5 rounded-lg bg-gray-700 group-hover:bg-emerald-500 transition-colors border border-gray-600 group-hover:border-emerald-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8z"/>
                  </svg>
                </div>
                <span x-show="open" x-transition class="ml-3 flex-1 text-left text-gray-200 group-hover:text-white">Senarai ahli</span>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" 
                     :class="openCommittee ? 'rotate-180 transform transition duration-300 text-emerald-400' : 'transition duration-300 text-gray-400'" 
                     class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openCommittee && open" x-transition x-cloak class="ml-9 mt-1 space-y-1">
                <a href="/admin/approved" class="block p-2 pl-3 rounded-lg hover:bg-gray-700 text-gray-300 text-sm transition-colors border border-transparent hover:border-gray-600">Senarai Ahli Kariah</a>
            </div>
        </div>

    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-700 mt-auto relative z-10">
      <div class="flex items-center justify-center">
        <div class="h-1 w-12 bg-gradient-to-r from-emerald-400 to-emerald-500 rounded-full shadow-lg"></div>
      </div>
      <div x-show="open" class="text-center mt-2">
        <p class="text-gray-400 text-xs">© 2024 Sistem Kariah</p>
      </div>
    </div>
  </aside>

  <!-- Alpine.js -->
  <script src="//unpkg.com/alpinejs" defer></script>

  <style>
    /* Custom scrollbar untuk sidebar */
    nav::-webkit-scrollbar {
      width: 4px;
    }
    nav::-webkit-scrollbar-track {
      background: rgba(55, 65, 81, 0.3);
      border-radius: 10px;
    }
    nav::-webkit-scrollbar-thumb {
      background: rgba(16, 185, 129, 0.5);
      border-radius: 10px;
    }
    nav::-webkit-scrollbar-thumb:hover {
      background: rgba(16, 185, 129, 0.7);
    }
    
    /* Smooth transitions untuk semua elements */
    * {
      transition-property: color, background-color, border-color, transform, box-shadow;
      transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
      transition-duration: 200ms;
    }
  </style>
</body>
</html>