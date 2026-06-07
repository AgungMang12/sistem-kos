<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kost</title>
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-link:hover { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .active-link { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col fixed h-full z-10">
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-home text-white"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-sm">Kost Manager</h1>
                        <p class="text-xs text-gray-400">Sistem Manajemen</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active-link' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-chart-pie w-4"></i> Dashboard
                </a>
                <a href="{{ route('kamar.index') }}" class="sidebar-link {{ request()->routeIs('kamar.*') ? 'active-link' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-door-open w-4"></i> Kamar
                </a>
                <a href="{{ route('fasilitas.index') }}" class="sidebar-link {{ request()->routeIs('fasilitas.*') ? 'active-link' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-wifi w-4"></i> Fasilitas
                </a>
                <a href="{{ route('penghuni.index') }}" class="sidebar-link {{ request()->routeIs('penghuni.*') ? 'active-link' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-users w-4"></i> Penghuni
                </a>
                <a href="{{ route('pembayaran.index') }}" class="sidebar-link {{ request()->routeIs('pembayaran.*') ? 'active-link' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-money-bill w-4"></i> Pembayaran
                </a>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-purple-500 flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xs font-semibold">{{ optional(Auth::user())->name }}
                        <p class="text-xs text-gray-400">Admin</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2 rounded-xl text-sm text-red-400 hover:bg-red-900 transition-all">
                        <i class="fas fa-sign-out-alt w-4"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm px-8 py-4 sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">@yield('title', 'Dashboard')</h2>
                        <p class="text-xs text-gray-500">Sistem Manajemen Kost</p>
                    </div>
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </div>
                </div>
            </header>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
