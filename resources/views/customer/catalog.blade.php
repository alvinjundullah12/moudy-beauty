@extends('layouts.app')

@section('title', 'Katalog Desain — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $styles = ['all' => 'Semua Gaya', 'minimalist' => 'Minimalist', 'glitter' => 'Glitter', 'french' => 'French', 'flower' => 'Flower', 'marble' => 'Marble', 'custom' => 'Custom Art'];
@endphp

<section class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Galeri Inspirasi</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">Katalog Desain Nail Art &amp; Lashes</h1>
        </div>
        <form method="GET" action="{{ route('catalog') }}" class="flex gap-2">
            <input type="hidden" name="style" value="{{ $style }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari desain (mis. Berry, French)..."
                   class="rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-sm focus:border-[#B83B6A] focus:outline-none">
            <button type="submit" class="rounded-full bg-[#3B0F1D] px-5 py-2 text-xs font-semibold text-white">Cari</button>
        </form>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        @foreach($styles as $key => $label)
            <a href="{{ route('catalog', ['style' => $key, 'q' => $search]) }}"
               class="rounded-full px-4 py-1.5 text-xs font-semibold {{ $style === $key ? 'bg-[#B83B6A] text-white' : 'border border-[#F2D7E0] bg-white text-[#3B0F1D] hover:bg-[#FCEBF1]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($designs as $dsn)
            <div class="overflow-hidden rounded-3xl border border-[#F2D7E0] bg-white shadow-sm">
                <div class="aspect-[4/3] bg-[#FCEBF1]">
                    <img src="{{ asset(ltrim($dsn->image_url, '/')) }}" alt="{{ $dsn->title }}" class="h-full w-full object-cover">
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="rounded-full bg-[#FCEBF1] px-2.5 py-0.5 font-semibold text-[#B83B6A]">{{ BookingHelper::getStyleLabel($dsn->style) }}</span>
                        <span class="text-[#5A4A4F]">{{ BookingHelper::getCategoryLabel($dsn->category) }}</span>
                    </div>
                    <h2 class="mt-2 font-serif text-lg font-semibold text-[#3B0F1D]">{{ $dsn->title }}</h2>
                    <p class="mt-1 text-xs leading-relaxed text-[#5A4A4F]">{{ $dsn->description }}</p>
                    <a href="{{ route('booking.create', ['design' => $dsn->id]) }}"
                       class="mt-4 inline-flex items-center rounded-full bg-[#FCEBF1] px-4 py-2 text-xs font-semibold text-[#3B0F1D] hover:bg-[#B83B6A] hover:text-white transition-colors">
                        Pilih Desain Ini &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-3xl border border-[#F2D7E0] bg-white p-10 text-center text-sm text-[#5A4A4F]">
                Belum ada desain yang sesuai filter pencarian Anda.
            </div>
        @endforelse
    </div>
</section>
@endsection
