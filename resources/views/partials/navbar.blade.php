<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar Aesthetic</title>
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
<body class="">

  <nav class="bg-gradient-to-b from-white to-gray-50 px-6 py-4 flex justify-between shadow-md items-center border-b border-gray-100">
    <!-- Nama Masjid -->
    <span class="text-xl font-semibold text-gold-700 ml-4 tracking-wide">Surau Al-Hidayah</span>

    <!-- Profile -->
    <div class="flex items-center space-x-4 relative mr-6" x-data="{ open: false }">
      <span class="text-gray-700 font-medium">Welcome, <span class="text-gold-600 font-semibold">MdNoor</span></span>
      <a href="{{ url('/pic/profile') }}">
        <img src="https://i.pravatar.cc/100"
             alt="Profile Picture"
             class="w-10 h-10 rounded-full border-2 border-gold-400 shadow-sm object-cover hover:scale-105 transition-transform duration-200">
      </a>
      <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="w-4 h-4 text-gold-600 transition-transform duration-200"
             :class="open ? 'rotate-180' : 'rotate-0'" 
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>

      <!-- Dropdown -->
      <div 
        x-show="open" 
        @click.outside="open = false"
        x-transition
        class="absolute right-0 top-14 w-48 bg-white border border-gold-200 rounded-xl shadow-lg py-2 z-50"
      >
        <a href="/pic/editprofile" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gold-50 rounded-md transition-colors duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
          </svg>
          Edit Profile
        </a>
        <a href="#" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded-md transition-colors duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
          Log Out
        </a>
      </div>
    </div>
  </nav>

  <!-- Alpine.js -->
  <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>