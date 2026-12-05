@extends('layouts.app')

@section('title', 'Tentang Kami — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $waNumber = $settings->whatsapp_number ?? '+62 877-7654-0999';
    $waGeneralUrl = BookingHelper::buildWhatsAppUrl($waNumber, 'Halo Moudi Beauty, saya ingin bertanya lebih lanjut seputar layanan & jadwal studio.');
    $waNailTourUrl = BookingHelper::buildWhatsAppUrl($waNumber, 'Halo Moudi Beauty, saya ingin menanyakan info lebih lanjut tentang Program Nail Tour.');
@endphp
<section class="mx-auto max-w-6xl px-5 py-12 sm:px-8 space-y-12">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 items-center">
        <div class="lg:col-span-6 space-y-5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Tentang Studio</p>
            <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">{{ $settings->salon_name ?? 'Moudi Beauty' }}</h1>
            <p class="text-sm font-semibold italic text-[#B83B6A]">"{{ $settings->slogan ?? 'Nail It, Lash It, Love It!' }}"</p>
            <p class="text-sm leading-relaxed text-[#5A4A4F]">{{ $settings->about_story ?? '' }}</p>
        </div>
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-3xl border border-[#F2D7E0]">
                <img src="{{ asset('images/hero-studio.jpg') }}" alt="Studio Moudi Beauty Ciracas" class="aspect-[4/3] w-full object-cover">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7">
            <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Visi Kami</h2>
            <p class="mt-3 text-sm leading-relaxed text-[#5A4A4F]">{{ $settings->vision ?? '' }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7">
            <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Misi Kami</h2>
            <ul class="mt-3 space-y-2 text-sm text-[#5A4A4F]">
                @foreach(($settings->missions ?? []) as $m)
                    <li class="flex items-start gap-2"><span class="text-[#B83B6A] font-bold">&#10003;</span><span>{{ $m }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Struktur Tim & Penanganan Layanan -->
    <div class="rounded-3xl border border-[#F2D7E0] bg-[#FDF8F5] p-7 sm:p-8">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Tim Profesional Kami</p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#3B0F1D]">Penanganan Khusus di Setiap Sesi</h2>
            <p class="mt-1.5 text-sm text-[#5A4A4F]">Layanan Nail dan Eyelash ditangani oleh tim terpisah agar fokus, higienis, dan tepat waktu.</p>
        </div>
        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-[#F2D7E0] bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">1 Admin Studio</p>
                <h3 class="mt-1 font-serif text-lg font-semibold text-[#3B0F1D]">Admin &amp; Reservasi</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-[#5A4A4F]">Mengelola jadwal 5 slot harian, verifikasi bukti DP, pengingat WhatsApp, dan konsultasi awal.</p>
            </div>
            <div class="rounded-2xl border border-[#F2D7E0] bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">1 Tim Nail &amp; Owner</p>
                <h3 class="mt-1 font-serif text-lg font-semibold text-[#3B0F1D]">Nail Art &amp; Wedding</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-[#5A4A4F]">Dikerjakan oleh 1 tim Nail khusus dan ditangani langsung oleh Owner Moudi Beauty untuk hasil presisi.</p>
            </div>
            <div class="rounded-2xl border border-[#F2D7E0] bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">1 Tim Eyelash</p>
                <h3 class="mt-1 font-serif text-lg font-semibold text-[#3B0F1D]">Lashes Specialist</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-[#5A4A4F]">Ditangani oleh 1 tim khusus Eyelash Extension &amp; Lash Lift yang berpengalaman dan higienis.</p>
            </div>
        </div>
    </div>

    <!-- Artikel Program Nail Tour -->
    <article class="rounded-3xl border border-[#F2D7E0] bg-white p-7 sm:p-8 grid grid-cols-1 gap-8 lg:grid-cols-12 items-center">
        <div class="lg:col-span-5 overflow-hidden rounded-2xl border border-[#F2D7E0] bg-[#FCEBF1]">
            <img src="{{ asset('images/treatment-nail-art.jpg') }}" alt="Program Nail Tour Moudi Beauty" class="aspect-[4/3] w-full object-cover">
        </div>
        <div class="lg:col-span-7 space-y-3">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Program Spesial &amp; Artikel Studio</p>
            <h2 class="font-serif text-2xl font-semibold text-[#3B0F1D]">Mengenal Program Nail Tour Moudi Beauty</h2>
            <p class="text-sm leading-relaxed text-[#5A4A4F]">
                Selain melayani perawatan harian di Studio Ciracas dan layanan Home Treatment Wedding, Moudi Beauty juga memiliki <strong>Program Nail Tour</strong> — yaitu program kunjungan dan pop-up booth kecantikan ke berbagai kota, acara komunitas, bazar kreatif, hingga gathering perusahaan.
            </p>
            <p class="text-sm leading-relaxed text-[#5A4A4F]">
                Melalui Program Nail Tour, tim artist Moudi Beauty membawa perlengkapan steril berstandar klinik dan koleksi warna gel pilihan langsung ke lokasi acara untuk memberikan pengalaman manicure &amp; nail art ekspres yang berkesan. Jadwal kota dan event Nail Tour diumumkan secara berkala melalui Instagram resmi kami (<strong>{{ $settings->instagram_handle ?? '@moudi.beauty' }}</strong>) atau dapat dikonsultasikan langsung lewat WhatsApp Admin.
            </p>
            <div class="pt-2">
                <a href="{{ $waNailTourUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">
                    Hubungi Admin untuk Info Nail Tour via WhatsApp &rarr;
                </a>
            </div>
        </div>
    </article>

    <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7 grid grid-cols-1 gap-6 md:grid-cols-2 items-center">
        <div class="space-y-3 text-sm">
            <h2 class="font-serif text-2xl font-semibold text-[#3B0F1D]">Lokasi &amp; Kontak Studio</h2>
            <p class="text-[#5A4A4F]">{{ $settings->address ?? '' }}</p>
            <p class="text-[#3B0F1D] font-medium">{{ $settings->weekday_hours ?? '' }}</p>
            <p class="text-[#3B0F1D] font-medium">{{ $settings->sunday_hours ?? '' }}</p>
            <p class="text-[#B83B6A] font-semibold">
                WhatsApp: <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener" class="underline hover:text-[#9E2D58]">{{ $waNumber }}</a>
            </p>
            <p class="text-[#5A4A4F]">Instagram: {{ $settings->instagram_handle ?? '@moudi.beauty' }} · TikTok: {{ $settings->tiktok_handle ?? '@moudi.beauty' }}</p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ $settings->maps_url ?? 'https://maps.app.goo.gl/QaJyRyDQgAszUXnM9' }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]">
                    Buka Rute di Google Maps &rarr;
                </a>
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">
                    Hubungi WhatsApp Langsung &rarr;
                </a>
            </div>
        </div>
        @php
            $rawMaps = $settings->maps_url ?? '';
            $embedMaps = str_contains($rawMaps, 'output=embed')
                ? $rawMaps
                : 'https://www.google.com/maps?q=' . urlencode('Moudi Beauty, ' . ($settings->address ?? 'Jl. Masjid Nurul Hidayah No.70J, Klp. Dua Wetan, Ciracas, Jakarta Timur')) . '&z=17&output=embed';
        @endphp
        <div class="overflow-hidden rounded-2xl border border-[#F2D7E0] h-64 bg-[#FDF8F5]">
            <iframe src="{{ $embedMaps }}" class="h-full w-full border-0" loading="lazy"></iframe>
        </div>
    </div>
</section>
@endsection
