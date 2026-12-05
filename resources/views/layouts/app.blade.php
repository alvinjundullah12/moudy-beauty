<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Moudi Beauty — Nail Art & Eyelash Booking Ciracas Jakarta Timur')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-serif: "Playfair Display", Georgia, serif;
            --font-sans: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
        }
        body {
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
            background-color: #FFFBF7;
            color: #5A4A4F;
        }
        h1, h2, h3, .font-serif {
            font-family: "Playfair Display", Georgia, serif;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FFFBF7] text-[#5A4A4F] antialiased selection:bg-[#FCEBF1] selection:text-[#3B0F1D]">
@php
    $navSettings = \App\Models\SalonSetting::first();
@endphp

<!-- Navbar -->
<header class="sticky top-0 z-40 bg-[#FFFBF7]/95 backdrop-blur-md border-b border-[#F2D7E0]">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
        <a href="{{ route('home') }}" class="shrink-0 whitespace-nowrap font-serif text-2xl font-semibold tracking-tight text-[#3B0F1D] hover:opacity-85 transition-opacity">
            Moudi <span class="italic text-[#B83B6A]">Beauty</span>
        </a>

        <nav class="hidden items-center gap-7 lg:flex">
            <a href="{{ route('home') }}" class="relative py-1 text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'text-[#B83B6A]' : 'text-[#5A4A4F] hover:text-[#3B0F1D]' }}">
                Beranda
                @if(request()->routeIs('home')) <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-[#B83B6A]"></span> @endif
            </a>
            <a href="{{ route('services') }}" class="relative py-1 text-sm font-medium transition-colors {{ request()->routeIs('services', 'treatments.show') ? 'text-[#B83B6A]' : 'text-[#5A4A4F] hover:text-[#3B0F1D]' }}">
                Layanan
                @if(request()->routeIs('services', 'treatments.show')) <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-[#B83B6A]"></span> @endif
            </a>
            <a href="{{ route('catalog') }}" class="relative py-1 text-sm font-medium transition-colors {{ request()->routeIs('catalog') ? 'text-[#B83B6A]' : 'text-[#5A4A4F] hover:text-[#3B0F1D]' }}">
                Katalog
                @if(request()->routeIs('catalog')) <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-[#B83B6A]"></span> @endif
            </a>
            <a href="{{ route('booking.status') }}" class="relative py-1 text-sm font-medium transition-colors {{ request()->routeIs('booking.status') ? 'text-[#B83B6A]' : 'text-[#5A4A4F] hover:text-[#3B0F1D]' }}">
                Cek Booking
                @if(request()->routeIs('booking.status')) <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-[#B83B6A]"></span> @endif
            </a>
            <a href="{{ route('testimonials') }}" class="relative py-1 text-sm font-medium transition-colors {{ request()->routeIs('testimonials') ? 'text-[#B83B6A]' : 'text-[#5A4A4F] hover:text-[#3B0F1D]' }}">
                Testimoni
                @if(request()->routeIs('testimonials')) <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-[#B83B6A]"></span> @endif
            </a>
            <a href="{{ route('about') }}" class="relative py-1 text-sm font-medium transition-colors {{ request()->routeIs('about') ? 'text-[#B83B6A]' : 'text-[#5A4A4F] hover:text-[#3B0F1D]' }}">
                Tentang Kami
                @if(request()->routeIs('about')) <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-[#B83B6A]"></span> @endif
            </a>
        </nav>

        <div class="hidden items-center gap-4 lg:flex">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-[#4A1525] hover:text-[#B83B6A] transition-colors">
                        Admin Panel
                    </a>
                @else
                    <a href="{{ route('profile') }}" class="text-sm font-medium text-[#4A1525] hover:text-[#B83B6A] transition-colors">
                        Halo, {{ explode(' ', auth()->user()->name)[0] }}
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-[#4A1525] hover:text-[#B83B6A] transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-sm font-medium text-[#3B0F1D] hover:border-[#B83B6A] hover:text-[#B83B6A] transition-colors">
                    Daftar
                </a>
            @endauth

            <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-5 py-2.5 text-sm font-semibold text-white shadow-[0_8px_20px_-8px_rgba(184,59,106,0.55)] transition-all hover:bg-[#9E2D58]">
                Booking Sekarang
            </a>
        </div>

        <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="lg:hidden rounded-xl border border-[#F2D7E0] p-2 text-[#3B0F1D]">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-[#F2D7E0] bg-[#FFFBF7] px-5 py-4 lg:hidden space-y-2">
        <a href="{{ route('home') }}" class="block py-2 text-sm font-medium text-[#3B0F1D]">Beranda</a>
        <a href="{{ route('services') }}" class="block py-2 text-sm font-medium text-[#3B0F1D]">Layanan</a>
        <a href="{{ route('catalog') }}" class="block py-2 text-sm font-medium text-[#3B0F1D]">Katalog</a>
        <a href="{{ route('booking.status') }}" class="block py-2 text-sm font-medium text-[#3B0F1D]">Cek Booking</a>
        <a href="{{ route('testimonials') }}" class="block py-2 text-sm font-medium text-[#3B0F1D]">Testimoni</a>
        <a href="{{ route('about') }}" class="block py-2 text-sm font-medium text-[#3B0F1D]">Tentang Kami</a>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm font-semibold text-[#B83B6A]">Admin Panel</a>
            @else
                <a href="{{ route('profile') }}" class="block py-2 text-sm font-semibold text-[#B83B6A]">Profil Saya</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="block py-2 text-sm font-semibold text-[#4A1525]">Masuk</a>
            <a href="{{ route('register') }}" class="block py-2 text-sm font-semibold text-[#B83B6A]">Daftar Akun Baru</a>
        @endauth
        <a href="{{ route('booking.create') }}" class="mt-2 block w-full rounded-full bg-[#B83B6A] px-5 py-2.5 text-center text-sm font-semibold text-white">Booking Sekarang</a>
    </div>
</header>

@if(session('success'))
    <div class="mx-auto mt-4 w-full max-w-7xl px-5 sm:px-8">
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-900">
            {{ session('success') }}
        </div>
    </div>
@endif

@if($errors->any())
    <div class="mx-auto mt-4 w-full max-w-7xl px-5 sm:px-8">
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm text-rose-900">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<main class="flex-1">
    @yield('content')
</main>

<!-- Footer -->
@php
    $waFooter = \App\Support\BookingHelper::buildWhatsAppUrl(
        $navSettings->whatsapp_number ?? '+62 877-7654-0999',
        'Halo Moudi Beauty, saya ingin bertanya seputar layanan & reservasi.'
    );
@endphp
<footer class="print:hidden border-t border-[#F2D7E0]/30 bg-[#3B0F1D] text-[#FCEBF1]">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-5 py-14 sm:px-8 md:grid-cols-2 lg:grid-cols-12">
        <!-- Brand & Social Icon Logos -->
        <div class="space-y-4 lg:col-span-4">
            <a href="{{ route('home') }}" class="inline-block font-serif text-2xl font-semibold tracking-tight text-white">
                Moudi <span class="italic text-[#E8A0B8]">Beauty</span>
            </a>
            <p class="max-w-xs text-sm leading-relaxed text-[#FCEBF1]/75">
                {{ $navSettings->sub_slogan ?? 'Tampil Percaya Diri, Mata Memikat, Jari Terpikat' }}.
            </p>
            <div class="text-xs leading-relaxed text-[#E8A0B8]">
                <p>{{ $navSettings->address ?? 'Jl. Masjid Nurul Hidayah No.70J, RT.11/RW.12, Klp. Dua Wetan, Kec. Ciracas, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13730, Indonesia' }}</p>
                @if(!empty($navSettings->maps_url))
                    <a href="{{ $navSettings->maps_url }}" target="_blank" rel="noopener" class="mt-1.5 inline-block font-semibold text-white/90 underline decoration-[#E8A0B8]/50 underline-offset-4 hover:text-[#E8A0B8]">
                        Lihat di Google Maps &rarr;
                    </a>
                @endif
            </div>
            <!-- Social Media Logo Buttons -->
            <div class="flex items-center gap-3 pt-1">
                <a href="https://www.instagram.com/moudi.beauty/" target="_blank" rel="noopener" aria-label="Instagram Moudi Beauty" title="Instagram @moudi.beauty"
                   class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition-all hover:border-[#E8A0B8] hover:bg-[#B83B6A]">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5Zm9.65 1.45a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4Z"/></svg>
                </a>
                <a href="https://www.tiktok.com/@moudi.beauty" target="_blank" rel="noopener" aria-label="TikTok Moudi Beauty" title="TikTok @moudi.beauty"
                   class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition-all hover:border-[#E8A0B8] hover:bg-[#B83B6A]">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1Z"/></svg>
                </a>
                <a href="https://wa.me/6287776540999" target="_blank" rel="noopener" aria-label="WhatsApp Moudi Beauty" title="WhatsApp +62 877-7654-0999"
                   class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition-all hover:border-[#E8A0B8] hover:bg-[#B83B6A]">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.76 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.14-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3s.75-2.12 1.01-2.41c.27-.29.58-.36.77-.36h.56c.18 0 .42-.07.66.5.24.58.82 2.01.89 2.16.07.14.12.31.02.5-.1.19-.15.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.58.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.41.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.39-.24.65-.14.27.1 1.69.8 1.98.94.29.14.48.22.55.34.07.12.07.7-.17 1.38Z"/></svg>
                </a>
            </div>
        </div>

        <!-- Layanan & Reservasi -->
        <div class="space-y-3 text-sm lg:col-span-3">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#E8A0B8]">Layanan &amp; Reservasi</p>
            <ul class="space-y-2 text-[#FCEBF1]/80">
                <li><a href="{{ route('services') }}" class="transition-colors hover:text-white">Menu Layanan</a></li>
                <li><a href="{{ route('catalog') }}" class="transition-colors hover:text-white">Katalog Desain</a></li>
                <li><a href="{{ route('booking.create') }}" class="transition-colors hover:text-white">Booking Slot</a></li>
                <li><a href="{{ route('booking.status') }}" class="transition-colors hover:text-white">Cek Status Booking</a></li>
            </ul>
        </div>

        <!-- Bantuan & Studio -->
        <div class="space-y-3 text-sm lg:col-span-2">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#E8A0B8]">Informasi &amp; Bantuan</p>
            <ul class="space-y-2 text-[#FCEBF1]/80">
                <li><a href="{{ route('faq') }}" class="transition-colors hover:text-white">FAQ</a></li>
                <li><a href="{{ route('faq') }}#tc" class="transition-colors hover:text-white">Terms &amp; Conditions (T&amp;C)</a></li>
                <li><a href="{{ route('testimonials') }}" class="transition-colors hover:text-white">Testimoni</a></li>
                <li><a href="{{ route('about') }}" class="transition-colors hover:text-white">Tentang Kami</a></li>
                @guest
                    <li><a href="{{ route('login') }}" class="transition-colors hover:text-white">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="transition-colors hover:text-white">Daftar Akun</a></li>
                @else
                    <li><a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('profile') }}" class="transition-colors hover:text-white">Akun Saya</a></li>
                @endguest
            </ul>
        </div>

        <!-- Jam & Kontak -->
        <div class="space-y-3 text-sm lg:col-span-3">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#E8A0B8]">Jam Operasional &amp; Kontak</p>
            <div class="space-y-1 text-xs text-[#FCEBF1]/80">
                <p>{{ $navSettings->weekday_hours ?? 'Selasa - Minggu | 11:00 - 21:00 WIB' }}</p>
                <p>{{ $navSettings->sunday_hours ?? 'Senin | Tutup' }}</p>
            </div>
            <div class="space-y-1.5 pt-2 text-xs">
                <a href="{{ $waFooter }}" target="_blank" rel="noopener" class="block font-medium text-[#E8A0B8] hover:text-white">
                    WhatsApp: {{ $navSettings->whatsapp_number ?? '+62 877-7654-0999' }}
                </a>
                <a href="mailto:{{ $navSettings->email ?? 'its.moudibeauty@gmail.com' }}" class="block font-medium text-[#E8A0B8] hover:text-white">
                    Email: {{ $navSettings->email ?? 'its.moudibeauty@gmail.com' }}
                </a>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-5 py-5 text-xs text-[#FCEBF1]/60 sm:flex-row sm:px-8">
            <p>&copy; {{ date('Y') }} {{ $navSettings->salon_name ?? 'Moudi Beauty' }} · Ciracas, Jakarta Timur.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('faq') }}" class="hover:text-white">FAQ</a>
                <span>·</span>
                <a href="{{ route('faq') }}#tc" class="hover:text-white">Terms &amp; Conditions</a>
                <span>·</span>
                <span class="italic text-[#E8A0B8]/80">{{ $navSettings->slogan ?? 'Nail It, Lash It, Love It!' }}</span>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
