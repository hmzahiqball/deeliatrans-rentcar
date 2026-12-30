<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Deelia Trans Rent Car</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">
    <!-- Top Navbar -->
    <header class="bg-slate-900 text-white border-b border-slate-800 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-bold tracking-tight">
                    <span class="w-9 h-9 rounded-lg bg-red-700 flex items-center justify-center text-white font-extrabold text-lg shadow">D</span>
                    <div class="leading-tight">
                        <div class="text-sm font-bold">DEELIA TRANS</div>
                        <div class="text-[11px] text-slate-400 font-normal">Rental Ops & Monitoring</div>
                    </div>
                </a>
                <nav class="hidden md:flex items-center gap-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        Monitoring
                    </a>
                    <a href="{{ route('admin.rentals.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.rentals.*') || request()->routeIs('admin.inspections.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        Transaksi Sewa
                    </a>
                    <a href="{{ route('admin.vehicles.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.vehicles.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        Armada & Kesehatan
                    </a>
                    @if(auth()->user()?->isSuperAdmin() && Route::has('admin.audit-logs.index'))
                        <a href="{{ route('admin.audit-logs.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.audit-logs.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            Audit Log
                        </a>
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.rentals.create') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-red-700 hover:bg-red-600 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                    + Buat Sewa Baru
                </a>
                <div class="text-right hidden sm:block">
                    <div class="text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] text-slate-400 uppercase">{{ auth()->user()->role }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-2 rounded-lg border border-slate-700">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
        <!-- Mobile nav -->
        <div class="md:hidden border-t border-slate-800 px-4 py-2 flex items-center gap-2 overflow-x-auto text-xs">
            <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1.5 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 font-semibold' : 'text-slate-300' }}">Monitoring</a>
            <a href="{{ route('admin.rentals.index') }}" class="px-2.5 py-1.5 rounded {{ request()->routeIs('admin.rentals.*') ? 'bg-slate-800 font-semibold' : 'text-slate-300' }}">Transaksi</a>
            <a href="{{ route('admin.vehicles.index') }}" class="px-2.5 py-1.5 rounded {{ request()->routeIs('admin.vehicles.*') ? 'bg-slate-800 font-semibold' : 'text-slate-300' }}">Armada</a>
            <a href="{{ route('admin.rentals.create') }}" class="px-2.5 py-1.5 rounded bg-red-700 font-semibold">+ Sewa Baru</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
            <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
                <div class="font-semibold mb-1">Periksa kembali input berikut:</div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
        Deelia Trans Tour N Travel Rent Car • Prototipe Sistem Operasional & Digital BAST (Laravel + Supabase Ready)
    </footer>

    @stack('scripts')
</body>
</html>
