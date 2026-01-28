<nav class="bg-gradient-to-b from-white to-gray-50 px-8 py-4 flex justify-between items-center shadow-sm border-b border-gray-100">

    <!-- KIRI : INFO MASJID & KEAHLIAN -->
    @if(Auth::guard('web')->check())
        <div class="flex flex-col">
            <!-- Status & Tempoh -->
            <div class="flex items-center gap-3 text-sm text-gray-600 mt-2">
                <span>
                    Status:
                    <span class="font-semibold
                        {{ Auth::guard('web')->user()->status === 'ACTIVE' ? 'text-green-600' : 'text-red-600' }}">
                        {{ Auth::guard('web')->user()->status }}
                    </span>
                </span>

                <span class="text-gray-300">|</span>

                <span>
                    Tempoh Keahlian:
                    <span class="font-medium text-gray-700">
                        {{ Auth::guard('web')->user()->membership_start
                            ? \Carbon\Carbon::parse(Auth::guard('web')->user()->membership_start)->format('d/m/Y')
                            : '-' }}
                        –
                        {{ Auth::guard('web')->user()->membership_end
                            ? \Carbon\Carbon::parse(Auth::guard('web')->user()->membership_end)->format('d/m/Y')
                            : '-' }}
                    </span>
                </span>
            </div>

        </div>
    @endif

    <!-- KANAN : PROFILE -->
    <div class="flex items-center gap-4 relative" x-data="{ open: false }">

        @if(Auth::guard('web')->check())
            <div class="text-right leading-tight">
                <p class="text-xs text-gray-500">Welcome</p>
                <p class="text-sm font-semibold text-gray-800">
                    {{ Auth::guard('web')->user()->nama }}
                </p>
            </div>
        @endif

        <!-- Dropdown Button -->
        <button
            @click="open = !open"
            class="flex items-center justify-center w-9 h-9 rounded-full bg-gold-100 hover:bg-gold-200 transition"
        >
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4 text-gold-700 transition-transform duration-200"
                 :class="open ? 'rotate-180' : 'rotate-0'"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <!-- Dropdown Menu -->
        <div
            x-show="open"
            @click.outside="open = false"
            x-transition
            class="absolute right-0 top-12 w-48 bg-white border border-gold-200 rounded-xl shadow-lg py-2 z-50"
        >
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4 text-red-500 mr-2"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>
