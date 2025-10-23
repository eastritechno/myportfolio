<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyPortfolio — Pamerkan Karya Terbaikmu</title>

    {{-- gunakan CSS dari Vite --}}
    @vite('resources/css/app.css')

    {{-- Alpine.js untuk interaktivitas ringan --}}
    <script src="https://unpkg.com/alpinejs@3.x.x" defer></script>

    <style>
        @keyframes gradient-x {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .animate-gradient-x {
            background: linear-gradient(270deg, #f59e0b, #f97316, #ef4444, #8b5cf6);
            background-size: 400% 400%;
            animation: gradient-x 15s ease infinite;
        }
    </style>
</head>

<body class="text-gray-800 bg-white selection:bg-amber-400 selection:text-white">

    {{-- Konten utama --}}
    <main class="pt-10">
        @yield('content')
    </main>

    {{-- ✅ Navbar --}}
    <nav id="navbar" x-data="{ open: false }"
        class="fixed w-full z-50 top-0 left-0 bg-white/80 backdrop-blur-md shadow-sm transition-all duration-300">
        <div class="container mx-auto px-6 py-3 flex justify-between items-center">
            {{-- Logo --}}
            <a href="/" class="text-2xl font-bold text-amber-600 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-amber-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 8l7.89 5.26L3 18V8zm7.89 5.26L21 8v10l-10.11-4.74z" />
                </svg>
                MyPortfolio
            </a>

            <ul class="hidden md:flex font-medium">
                <div class="flex items-center gap-x-8 space-x-8">
                    <li><a href="/" class="hover:text-amber-600">Home</a></li>
                    <li><a href="/portfolio" class="hover:text-amber-600">Portfolio</a></li>

                    @auth
                    {{-- Jika sudah login, tampilkan Profile --}}
                    <li><a href="{{ route('profile.show') }}" class="hover:text-amber-600">Profile</a></li>
                    @else
                    {{-- Jika belum login, tampilkan About --}}
                    <li><a href="/about" class="hover:text-amber-600">About</a></li>
                    @endauth

                    <div class="flex items-center gap-x-6 space-x-8">
                        @auth
                        <li class="flex items-center gap-2 text-gray-700">
                            Halo, <span class="text-amber-600 font-semibold">{{ Auth::user()->name }}</span>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="bg-amber-500 text-white px-5 py-1 rounded-full hover:bg-amber-600 transition">
                                    LogOut
                                </button>
                            </form>
                        </li>
                        @else
                        <li><a href="{{ route('login') }}" class="hover:text-amber-600 text-sm">LogIn</a></li>
                        <li>
                            <a href="{{ route('register') }}"
                                class="bg-amber-500 text-white px-5 py-1 rounded-full hover:bg-amber-600 transition">
                                SignUp
                            </a>
                        </li>
                        @endauth
                    </div>
                </div>
            </ul>



            {{-- Hamburger Menu (Mobile) --}}
            <button @click="open = !open" class="md:hidden focus:outline-none">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Dropdown Mobile --}}
        <div x-show="open" class="md:hidden bg-white/95 backdrop-blur-sm border-t">
            <div x-show="open" class="md:hidden bg-white/95 backdrop-blur-sm border-t">
                <ul class="flex flex-col space-y-3 p-6 font-medium">
                    <li><a href="/" class="hover:text-amber-600">Home</a></li>
                    <li><a href="/portfolio" class="hover:text-amber-600">Portfolio</a></li>

                    @auth
                    <li><a href="{{ route('profile.show') }}" class="hover:text-amber-600">Profile</a></li>
                    @else
                    <li><a href="/about" class="hover:text-amber-600">About</a></li>
                    @endauth

                    @auth
                    <li class="text-gray-700">
                        Halo, <span class="text-amber-600 font-semibold">{{ Auth::user()->name }}</span>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="bg-amber-500 text-white px-5 py-2 rounded-full hover:bg-amber-600 transition">LogOut</button>
                        </form>
                    </li>
                    @else
                    <li><a href="{{ route('login') }}" class="hover:text-amber-600">LogIn</a></li>
                    <li>
                        <a href="{{ route('register') }}"
                            class="bg-amber-500 text-white px-5 py-2 rounded-full hover:bg-amber-600 transition">
                            SignUp
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>

        </div>
    </nav>
    {{-- NOTIF SUCCESS: berada di dalam wrapper yang sama agar selalu tampil bersama navbar --}}
    @if (session()->has('success'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)"
        x-show="show"
        x-transition.opacity.duration.300ms
        x-cloak
        class="fixed inset-0 flex items-top justify-center z-50 pointer-events-none"
        style="padding-top: 4%;color:orange;">
        {{ session('success') }}
    </div>
    @endif
    </div>
    {{-- ✅ Footer --}}
    <footer class="bg-gray-900 text-white text-center py-6 mt-10">
        <p>&copy; {{ date('Y') }} <span class="text-amber-400 font-semibold">MyPortfolio</span>. Semua hak dilindungi.</p>
    </footer>
</body>

</html>
<style>
    [x-cloak] {
        display: none !important;
    }

    [x-show="show"] {
        transition: all 0.5s ease-in-out;
    }
</style>