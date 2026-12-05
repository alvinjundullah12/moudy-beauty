@extends('layouts.app')

@section('title', 'Menu Layanan — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $categories = [
        'all' => 'Semua Layanan',
        'nails' => 'Nails',
        'lashes' => 'Lashes',
        'additional' => 'Additional',
        'wedding' => 'Home Treatment Wedding',
    ];
@endphp

<section class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
    <div class="max-w-2xl">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Menu Perawatan Lengkap</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">Layanan Studio, Wedding &amp; Nail Tour</h1>
        <p class="mt-2 text-sm text-[#5A4A4F]">Pilih perawatan kuku, bulu mata, atau paket khusus acara spesial Anda.</p>
    </div>

    <!-- Category Filter -->
    <div class="mt-8 flex flex-wrap gap-2.5">
        @foreach($categories as $key => $label)
            <a href="{{ route('services', ['category' => $key]) }}"
               class="rounded-full px-4 py-2 text-xs font-semibold transition-colors {{ $category === $key ? 'bg-[#B83B6A] text-white' : 'border border-[#F2D7E0] bg-white text-[#3B0F1D] hover:bg-[#FCEBF1]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($treatments as $trt)
            <div class="flex flex-col overflow-hidden rounded-3xl border border-[#F2D7E0] bg-white shadow-sm">
                <div class="relative aspect-[4/3] bg-[#FCEBF1]">
                    <img src="{{ asset(ltrim($trt->image_url, '/')) }}" alt="{{ $trt->name }}" class="h-full w-full object-cover">
                    <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[11px] font-semibold text-[#3B0F1D]">{{ $trt->badge_label }}</span>
                </div>
                <div class="flex flex-1 flex-col justify-between p-6">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#B83B6A]">{{ BookingHelper::getCategoryLabel($trt->category) }}</p>
                        <h2 class="mt-1 font-serif text-xl font-semibold text-[#3B0F1D]">{{ $trt->name }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#5A4A4F]">{{ $trt->short_description }}</p>
                    </div>
                    <div class="mt-6 flex items-center justify-between border-t border-[#F2D7E0] pt-4">
                        <div>
                            <p class="text-base font-bold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($trt->price) }}</p>
                            <p class="text-xs text-[#5A4A4F]">Estimasi {{ $trt->duration_minutes }} menit</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('treatments.show', $trt->slug) }}" class="rounded-full border border-[#F2D7E0] px-4 py-2 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                                Detail
                            </a>
                            <a href="{{ route('booking.create', ['treatment' => $trt->id, 'service_type' => in_array($trt->category, ['wedding', 'nail_tour']) ? $trt->category : 'studio']) }}"
                               class="rounded-full bg-[#B83B6A] px-4 py-2 text-xs font-semibold text-white hover:bg-[#9E2D58]">
                                Booking
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
