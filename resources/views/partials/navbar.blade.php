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
    <span class="text-xl font-semibold text-gold-700 ml-4 tracking-wide">
      @auth
      @if(auth()->user()->role == 1) {{-- AJK/Masjid Admin --}}
        {{ optional(auth()->user()->masjid)->nama ?? 'Masjid' }}
      @elseif(auth()->user()->role == 2) {{-- Ahli Kariah --}}
      {{-- You might want to show something else for kariah users --}}
      eKhairat Djariah
      @elseif(auth()->user()->role == 0) {{-- Super Admin --}}
      Admin Panel
      @endif
      @else
      eKhairat Djariah
      @endauth
    </span>


    <!-- Profile -->
    <div class="flex items-center space-x-4 relative mr-6" x-data="{ open: false }">
      @auth
      <span class="text-gray-700 font-medium">
        Welcome,
        <span class="text-gold-600 font-semibold">
          @if(auth()->user()->role == 1) {{-- AJK/Masjid Admin --}}
          {{ auth()->user()->nama ?? 'AJK User' }}
          @elseif(auth()->user()->role == 2) {{-- Ahli Kariah --}}
          {{ auth()->user()->nama ?? auth()->user()->name ?? 'Ahli Kariah' }}
          @elseif(auth()->user()->role == 0) {{-- Super Admin --}}
          {{ auth()->user()->name ?? 'Admin' }}
          @endif
        </span>
      </span>

      <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
        <!-- User Avatar/Icon -->
        <div class="w-8 h-8 bg-gold-100 rounded-full flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </div>

        <svg xmlns="http://www.w3.org/2000/svg"
          class="w-4 h-4 text-gold-600 transition-transform duration-200"
          :class="open ? 'rotate-180' : 'rotate-0'"
          fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>
      @endauth

      <!-- Dropdown Menu (Only show when authenticated) -->
      @auth
      <div
        x-show="open"
        @click.outside="open = false"
        x-transition
        class="absolute right-0 top-14 w-48 bg-white border border-gold-200 rounded-xl shadow-lg py-2 z-50">
        <!-- Show different options based on user role -->
        @if(auth()->user()->role == 1) {{-- AJK/Masjid Admin --}}
          <a href="{{ route('ajk.profile') }}"
            class="flex items-center px-4 py-2 rounded-md transition-colors duration-200
            {{ request()->routeIs('ajk.profile') ? 'bg-gold-50 text-gold-700' : 'text-gray-700 hover:bg-gold-50' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 {{ request()->routeIs('ajk.profile') ? 'text-gold-600' : 'text-gray-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Profil AJK
          </a>

        <a href="/pic/editprofile" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gold-50 rounded-md transition-colors duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          Edit Profil
        </a>
        <div class="border-t border-gray-100 my-1"></div>
        @endif

        @if(auth()->user()->role == 2) {{-- Ahli Kariah --}}
        <a href="/user/profile" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gold-50 rounded-md transition-colors duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
          Profil Saya
        </a>
        <div class="border-t border-gray-100 my-1"></div>
        @endif

        <!-- Logout Button (for all authenticated users) -->
        <form method="POST" action="{{ route('logout') }}" class="w-full">
          @csrf
          <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded-md transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            Log Keluar
          </button>
        </form>
      </div>
      @endauth
    </div>
  </nav>

  <!-- Alpine.js -->
  <script src="//unpkg.com/alpinejs" defer></script>
</body>

</html>