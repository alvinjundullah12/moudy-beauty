@extends('layouts.app')

@section('title', 'Moudi Beauty — Nail Art & Eyelash Booking Ciracas Jakarta Timur')

@section('content')
@php
    use App\Support\BookingHelper;
@endphp

<!-- 1. Hero Section -->
<section class="relative overflow-hidden border-b border-[#F2D7E0]/70">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-5 pb-16 pt-10 sm:px-8 lg:grid-cols-12 lg:py-20">
        <div class="lg:col-span-6 space-y-6">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B83B6A]">
                Nail Art &amp; Eyelash Boutique · Ciracas, Jakarta Timur
            </p>
            <h1 class="font-serif text-4xl font-semibold leading-[1.1] tracking-tight text-[#3B0F1D] sm:text-5xl lg:text-[3.5rem]">
                Nail It, Lash It, <span class="italic text-[#B83B6A]">Love It!</span>
            </h1>
            <p class="max-w-xl text-base leading-relaxed text-[#5A4A4F] sm:text-lg">
                Tampil percaya diri dengan mata memikat dan jari terpikat. Pilih desain favorit Anda,
                cek 5 slot jadwal real-time tanpa bentrok, dan nikmati standar perawatan higienis khas
                Moudi Beauty.
            </p>

            <div class="flex flex-wrap items-center gap-3.5 pt-2">
                <a href="{{ route('booking.create') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-7 py-3.5 text-sm font-semibold text-white shadow-[0_12px_28px_-10px_rgba(184,59,106,0.65)] transition-all hover:bg-[#9E2D58]">
                    Booking Sekarang &rarr;
                </a>
                <a href="{{ route('services') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-[#4A1525]/25 bg-white px-7 py-3.5 text-sm font-semibold text-[#3B0F1D] transition-colors hover:border-[#B83B6A] hover:text-[#B83B6A]">
                    Lihat Layanan
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 pt-3 text-[13px] text-[#5A4A4F]">
                <span class="inline-flex items-center gap-1.5 font-medium text-[#3B0F1D]">
                    <span class="text-[#D4AF37]">&#9733;</span>
                    {{ $avgRating }}/5.0 · 1.200+ Pelanggan
                </span>
                <span class="hidden text-[#E8A0B8] sm:inline">·</span>
                <span>Slot 11:00–19:00 WIB</span>
                <span class="hidden text-[#E8A0B8] sm:inline">·</span>
                <span>DP {{ BookingHelper::formatRupiah($settings->default_dp_amount ?? 25000) }}</span>
            </div>
        </div>

        <div class="relative lg:col-span-6">
            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-[24px] border border-[#F2D7E0] bg-[#FCEBF1] shadow-[0_24px_56px_-22px_rgba(59,15,29,0.28)]">
                <img src="{{ asset('images/hero-studio.jpg') }}" alt="Interior butik studio kecantikan Moudi Beauty" class="h-full w-full object-cover">
            </div>
        </div>
    </div>
</section>

<!-- 2. Value Pillars & Live Today Slots -->
<section class="mx-auto max-w-7xl px-5 py-14 sm:px-8 space-y-10">
    <!-- Live Today Slots Bar -->
    <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6 sm:p-7 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Jadwal Real-Time Hari Ini</p>
                <h2 class="mt-1 font-serif text-2xl font-semibold text-[#3B0F1D]">Ketersediaan 5 Slot ({{ BookingHelper::formatDateId($todayIso) }})</h2>
            </div>
            <a href="{{ route('booking.create') }}" class="text-xs font-semibold text-[#B83B6A] hover:underline">
                Cek Tanggal Lain &rarr;
            </a>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-5">
            @foreach($todaySlots as $s)
                @php $avail = $s['status'] === 'available'; @endphp
                @if($avail)
                    <a href="{{ route('booking.create', ['date' => $todayIso, 'slot' => $s['slot_time']]) }}"
                       class="group rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 text-center transition-all hover:border-[#B83B6A] hover:bg-[#FCEBF1]/60">
                        <p class="text-base font-bold text-[#3B0F1D]">{{ $s['slot_time'] }} WIB</p>
                        <p class="mt-1 text-xs font-semibold text-emerald-700 group-hover:text-[#B83B6A]">Tersedia · Book &rarr;</p>
                        <div class="mt-2 flex justify-center gap-1.5 text-[10px]">
                            <span class="rounded-full px-2 py-0.5 {{ $s['nail_status'] === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-500' }}">Nail</span>
                            <span class="rounded-full px-2 py-0.5 {{ $s['lashes_status'] === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-500' }}">Lashes</span>
                        </div>
                    </a>
                @else
                    <div class="rounded-2xl border border-gray-200 bg-gray-100 p-4 text-center text-gray-400">
                        <p class="text-base font-bold">{{ $s['slot_time'] }} WIB</p>
                        <p class="mt-1 text-xs font-semibold">
                            {{ $s['status'] === 'booked' ? 'Terisi' : ($s['status'] === 'passed' ? 'Lewat' : 'Tutup') }}
                        </p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#B83B6A]">01 · Real-Time Slot</p>
            <h3 class="mt-2 font-serif text-xl font-semibold text-[#3B0F1D]">5 Slot Harian Anti-Bentrok</h3>
            <p class="mt-2 text-sm leading-relaxed text-[#5A4A4F]">Pilih jam 11:00, 13:00, 15:00, 17:00, atau 19:00 WIB secara transparan tanpa antre.</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#B83B6A]">02 · Higienis &amp; Steril</p>
            <h3 class="mt-2 font-serif text-xl font-semibold text-[#3B0F1D]">Standar Autoclave Klinik</h3>
            <p class="mt-2 text-sm leading-relaxed text-[#5A4A4F]">Peralatan manicure &amp; lash disterilkan setiap sesi dengan produk gel Jepang &amp; lem hypoallergenic.</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#B83B6A]">03 · Studio &amp; Home Service</p>
            <h3 class="mt-2 font-serif text-xl font-semibold text-[#3B0F1D]">Wedding &amp; Nail Tour</h3>
            <p class="mt-2 text-sm leading-relaxed text-[#5A4A4F]">Tersedia layanan di studio Ciracas, Home Treatment Wedding Jabodetabek, hingga pop-up Nail Tour.</p>
        </div>
    </div>
</section>

<!-- 3. Featured Treatments -->
<section class="border-y border-[#F2D7E0]/70 bg-[#FDF8F5] py-16">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Menu Kurasi</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">Layanan Unggulan Kami</h2>
            </div>
            <a href="{{ route('services') }}" class="text-sm font-semibold text-[#B83B6A] hover:underline">
                Lihat Semua Layanan &rarr;
            </a>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($featuredTreatments as $trt)
                <div class="group flex flex-col overflow-hidden rounded-3xl border border-[#F2D7E0] bg-white transition-all hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative aspect-[4/3] overflow-hidden bg-[#FCEBF1]">
                        <img src="{{ asset(ltrim($trt->image_url, '/')) }}" alt="{{ $trt->name }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[11px] font-semibold text-[#3B0F1D]">{{ $trt->badge_label }}</span>
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-5">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#B83B6A]">{{ BookingHelper::getCategoryLabel($trt->category) }}</p>
                            <h3 class="mt-1 font-serif text-lg font-semibold text-[#3B0F1D]">{{ $trt->name }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-[#5A4A4F]">{{ $trt->short_description }}</p>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-[#F2D7E0]/70 pt-4">
                            <div>
                                <p class="text-sm font-bold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($trt->price) }}</p>
                                <p class="text-[11px] text-[#5A4A4F]">{{ $trt->duration_minutes }} menit</p>
                            </div>
                            <a href="{{ route('treatments.show', $trt->slug) }}" class="rounded-full bg-[#FCEBF1] px-4 py-2 text-xs font-semibold text-[#3B0F1D] hover:bg-[#B83B6A] hover:text-white transition-colors">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Design Catalog Preview -->
<section class="mx-auto max-w-7xl px-5 py-16 sm:px-8">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Inspirasi Desain</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">Galeri Katalog Pilihan</h2>
        </div>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold text-[#B83B6A] hover:underline">
            Jelajahi Semua Desain &rarr;
        </a>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($previewDesigns as $dsn)
            <div class="overflow-hidden rounded-3xl border border-[#F2D7E0] bg-white">
                <div class="aspect-[4/3] overflow-hidden bg-[#FCEBF1]">
                    <img src="{{ asset(ltrim($dsn->image_url, '/')) }}" alt="{{ $dsn->title }}" class="h-full w-full object-cover">
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="rounded-full bg-[#FCEBF1] px-2.5 py-0.5 font-semibold text-[#B83B6A]">{{ BookingHelper::getStyleLabel($dsn->style) }}</span>
                        <span class="text-[#5A4A4F]">{{ $dsn->views_count }} dilihat</span>
                    </div>
                    <h3 class="mt-2 font-serif text-lg font-semibold text-[#3B0F1D]">{{ $dsn->title }}</h3>
                    <p class="mt-1 text-xs text-[#5A4A4F]">{{ $dsn->description }}</p>
                    <a href="{{ route('booking.create', ['design' => $dsn->id]) }}" class="mt-4 inline-block text-xs font-semibold text-[#B83B6A] hover:underline">
                        Pakai Desain Ini untuk Booking &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- 5. Testimonials Preview -->
<section class="border-t border-[#F2D7E0]/70 bg-[#FDF8F5] py-16">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Ulasan Pelanggan</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D]">Cerita Mereka Bersama Moudi Beauty</h2>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach($publishedTestimonials as $tst)
                <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
                    <div class="text-[#D4AF37] text-sm">
                        @for($i = 0; $i < $tst->rating; $i++) &#9733; @endfor
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-[#5A4A4F]">"{{ $tst->content }}"</p>
                    <div class="mt-4 border-t border-[#F2D7E0]/60 pt-3">
                        <p class="text-sm font-semibold text-[#3B0F1D]">{{ $tst->customer_name }}</p>
                        <p class="text-xs text-[#B83B6A]">{{ $tst->treatment_label }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
