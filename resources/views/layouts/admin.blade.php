<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — Moudi Beauty')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; background-color: #FFFBF7; color: #5A4A4F; }
        h1, h2, h3, .font-serif { font-family: "Playfair Display", Georgia, serif; }
    </style>
</head>
<body class="min-h-screen bg-[#FFFBF7] text-[#5A4A4F]">
<div class="flex min-h-screen flex-col lg:flex-row">
    <!-- Sidebar -->
    <aside class="w-full lg:w-64 shrink-0 border-b lg:border-b-0 lg:border-r border-[#F2D7E0] bg-white px-5 py-6 flex flex-col justify-between">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="block font-serif text-2xl font-semibold text-[#3B0F1D]">
                Moudi <span class="italic text-[#B83B6A]">Admin</span>
            </a>
            <p class="mt-1 text-xs text-[#5A4A4F]">Studio &amp; Booking Control</p>

            <nav class="mt-7 space-y-1.5 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3.5 py-2.5 font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[#FCEBF1] text-[#3B0F1D] font-semibold' : 'text-[#5A4A4F] hover:bg-[#FDF8F5]' }}">
                    Dashboard Ringkasan
                </a>
                <a href="{{ route('admin.bookings') }}" class="block rounded-xl px-3.5 py-2.5 font-medium {{ request()->routeIs('admin.bookings') ? 'bg-[#FCEBF1] text-[#3B0F1D] font-semibold' : 'text-[#5A4A4F] hover:bg-[#FDF8F5]' }}">
                    Booking &amp; Pembayaran
                </a>
                <a href="{{ route('admin.history') }}" class="block rounded-xl px-3.5 py-2.5 font-medium {{ request()->routeIs('admin.history') ? 'bg-[#FCEBF1] text-[#3B0F1D] font-semibold' : 'text-[#5A4A4F] hover:bg-[#FDF8F5]' }}">
                    Riwayat Pemesanan
                </a>
                <a href="{{ route('admin.schedules') }}" class="block rounded-xl px-3.5 py-2.5 font-medium {{ request()->routeIs('admin.schedules') ? 'bg-[#FCEBF1] text-[#3B0F1D] font-semibold' : 'text-[#5A4A4F] hover:bg-[#FDF8F5]' }}">
                    Jadwal &amp; Slot Harian
                </a>
                <a href="{{ route('admin.services') }}" class="block rounded-xl px-3.5 py-2.5 font-medium {{ request()->routeIs('admin.services') ? 'bg-[#FCEBF1] text-[#3B0F1D] font-semibold' : 'text-[#5A4A4F] hover:bg-[#FDF8F5]' }}">
                    Layanan &amp; Katalog
                </a>
                <a href="{{ route('admin.crm') }}" class="block rounded-xl px-3.5 py-2.5 font-medium {{ request()->routeIs('admin.crm') ? 'bg-[#FCEBF1] text-[#3B0F1D] font-semibold' : 'text-[#5A4A4F] hover:bg-[#FDF8F5]' }}">
                    Pelanggan &amp; Testimoni
                </a>
                <a href="{{ route('admin.settings') }}" class="block rounded-xl px-3.5 py-2.5 font-medium {{ request()->routeIs('admin.settings') ? 'bg-[#FCEBF1] text-[#3B0F1D] font-semibold' : 'text-[#5A4A4F] hover:bg-[#FDF8F5]' }}">
                    Pengaturan &amp; Log
                </a>
            </nav>
        </div>

        <div class="mt-8 space-y-2 border-t border-[#F2D7E0] pt-4 text-sm">
            <a href="{{ route('home') }}" class="block rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-center font-medium text-[#3B0F1D] hover:bg-[#FCEBF1]">
                Lihat Website Pelanggan
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-xl px-3.5 py-2 text-center font-medium text-rose-700 hover:bg-rose-50">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-5 sm:p-8 lg:p-10">
        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-900">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm text-rose-900">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
