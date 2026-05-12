<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'A2N SHOES')</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/a2n-logo.png') }}">
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <div class="border-b border-slate-200 bg-white/90 backdrop-blur-sm sticky top-0 z-50">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-lg text-slate-900">
                    <img src="{{ asset('assets/a2n-logo.png') }}" alt="A2N Shoes Logo" class="h-8 w-8 object-contain" />
                    A2N SHOES
                </a>
                <nav class="flex items-center gap-3 text-sm text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-slate-900">Beranda</a>
                    @auth
                        <a href="{{ route('cart.index') }}" class="hover:text-slate-900">Keranjang</a>
                        @if(!in_array(auth()->user()->role, ['admin', 'karyawan']))
                            <a href="{{ route('orders.index') }}" class="hover:text-slate-900">Pesanan</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="hover:text-slate-900">Dashboard</a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('users.index') }}" class="hover:text-slate-900">Kelola Akun</a>
                        @endif
                        @if(in_array(auth()->user()->role, ['admin', 'karyawan']))
                            <a href="{{ route('shoes.admin.index') }}" class="hover:text-slate-900">Kelola Sepatu</a>
                            <a href="{{ route('orders.process') }}" class="hover:text-slate-900">Kelola Pesanan</a>
                        @endif
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('reports.index') }}" class="hover:text-slate-900">Laporan</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="hover:text-slate-900">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:text-slate-900">Daftar</a>
                    @endauth
                </nav>
                @auth
                <div class="relative" id="profile-dropdown">
                    <button onclick="toggleDropdown()" class="flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 p-1 pr-3 transition hover:bg-slate-100">
                        @if(auth()->user()->photo)
                            <img src="{{ asset(auth()->user()->photo) }}" alt="Foto" class="h-8 w-8 rounded-full object-cover" />
                        @else
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-300 text-sm font-semibold text-slate-600">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
                        <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="dropdown-menu" class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white py-2 shadow-lg hidden">
                        <div class="border-b border-slate-100 px-4 py-2">
                            <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Edit Profil</a>
                        <a href="{{ route('logout.get') }}" class="block px-4 py-2 text-sm text-rose-600 hover:bg-slate-50">Logout</a>
                    </div>
                </div>
                <script>
                    function toggleDropdown() {
                        const menu = document.getElementById('dropdown-menu');
                        menu.classList.toggle('hidden');
                    }
                    document.addEventListener('click', function(event) {
                        const dropdown = document.getElementById('profile-dropdown');
                        const menu = document.getElementById('dropdown-menu');
                        if (!dropdown.contains(event.target)) {
                            menu.classList.add('hidden');
                        }
                    });
                </script>
                @endauth
            </div>
        </div>

        <main class="mx-auto max-w-7xl px-6 py-10 lg:px-8">
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-700">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </body>
</html>
