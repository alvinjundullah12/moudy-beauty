@extends('layouts.app')

@section('title', $treatment->name . ' — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $serviceType = in_array($treatment->category, ['wedding', 'nail_tour']) ? $treatment->category : 'studio';
@endphp

<section class="mx-auto max-w-6xl px-5 py-12 sm:px-8">
    <a href="{{ route('services') }}" class="text-xs font-semibold text-[#B83B6A] hover:underline">&larr; Kembali ke Menu Layanan</a>

    <div class="mt-6 grid grid-cols-1 gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-3xl border border-[#F2D7E0] bg-[#FCEBF1]">
                <img src="{{ asset(ltrim($treatment->image_url, '/')) }}" alt="{{ $treatment->name }}" class="aspect-[4/3] w-full object-cover">
            </div>

            @if(!empty($treatment->inclusions))
                <div class="mt-6 rounded-3xl border border-[#F2D7E0] bg-white p-6">
                    <h3 class="font-serif text-lg font-semibold text-[#3B0F1D]">Sudah Termasuk</h3>
                    <ul class="mt-3 space-y-2 text-sm text-[#5A4A4F]">
                        @foreach($treatment->inclusions as $inc)
                            <li class="flex items-start gap-2">
                                <span class="text-[#B83B6A] font-bold">&#10003;</span>
                                <span>{{ $inc }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="lg:col-span-7 space-y-6">
            <div>
                <span class="inline-block rounded-full bg-[#FCEBF1] px-3 py-1 text-xs font-semibold text-[#B83B6A]">
                    {{ BookingHelper::getCategoryLabel($treatment->category) }} · {{ $treatment->badge_label }}
                </span>
                <h1 class="mt-3 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">{{ $treatment->name }}</h1>
                <div class="mt-4 flex flex-wrap items-center gap-6">
                    <p class="text-2xl font-bold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($treatment->price) }}</p>
                    <span class="text-sm text-[#5A4A4F]">Durasi ± {{ $treatment->duration_minutes }} menit</span>
                </div>
            </div>

            <p class="text-base leading-relaxed text-[#5A4A4F]">{{ $treatment->description }}</p>

            @if(!empty($treatment->ritual_steps))
                <div class="space-y-3 pt-2">
                    <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Tahapan Ritual Perawatan</h2>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach($treatment->ritual_steps as $step)
                            <div class="rounded-2xl border border-[#F2D7E0] bg-white p-4">
                                <p class="text-xs font-bold text-[#B83B6A]">{{ $step['step'] ?? '' }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-[#5A4A4F]">{{ $step['detail'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="pt-4">
                <a href="{{ route('booking.create', ['treatment' => $treatment->id, 'service_type' => $serviceType]) }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-8 py-3.5 text-sm font-semibold text-white shadow-md hover:bg-[#9E2D58]">
                    Booking Layanan Ini Sekarang &rarr;
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
