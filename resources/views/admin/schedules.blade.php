@extends('layouts.admin')

@section('title', 'Jadwal & Slot Harian — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
@endphp

<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D]">Jadwal &amp; Kontrol 5 Slot Harian</h1>
            <p class="mt-1 text-sm text-[#5A4A4F]">Blokir slot untuk sterilisasi atau tandai slot khusus Wedding / Nail Tour.</p>
        </div>
        <form method="GET" action="{{ route('admin.schedules') }}" class="flex items-center gap-2">
            <input type="date" name="date" value="{{ $date }}" class="rounded-xl border border-[#F2D7E0] bg-white px-4 py-2 text-sm">
            <button type="submit" class="rounded-full bg-[#B83B6A] px-5 py-2 text-xs font-semibold text-white">Lihat Tanggal</button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
        @foreach($slots as $s)
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-5 flex flex-col justify-between space-y-4">
                <div>
                    <p class="font-serif text-xl font-bold text-[#3B0F1D]">{{ $s['slot_time'] }} WIB</p>
                    <p class="mt-1 text-xs font-semibold uppercase {{ $s['status'] === 'available' ? 'text-emerald-700' : ($s['status'] === 'booked' ? 'text-[#B83B6A]' : 'text-gray-500') }}">
                        {{ $s['status'] }}
                    </p>
                    @if($s['booking'])
                        <p class="mt-2 text-xs text-[#3B0F1D]">#{{ $s['booking']->booking_code }} · {{ $s['booking']->customer_name }}</p>
                    @elseif($s['block_reason'])
                        <p class="mt-2 text-xs text-[#5A4A4F]">{{ $s['block_reason'] }}</p>
                    @elseif($s['event_title'])
                        <p class="mt-2 text-xs text-[#B83B6A]">{{ $s['event_title'] }}</p>
                    @endif
                </div>

                @if(!$s['booking'])
                    <form action="{{ route('admin.schedules.update') }}" method="POST" class="space-y-2 border-t border-[#F2D7E0]/70 pt-3">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="slot_time" value="{{ $s['slot_time'] }}">
                        @if($s['status'] === 'blocked')
                            <input type="hidden" name="status" value="available">
                            <button type="submit" class="w-full rounded-full bg-emerald-600 py-2 text-xs font-semibold text-white">Buka Slot</button>
                        @else
                            <input type="hidden" name="status" value="blocked">
                            <input type="text" name="block_reason" placeholder="Alasan tutup..." class="w-full rounded-lg border border-[#F2D7E0] px-2.5 py-1.5 text-xs">
                            <button type="submit" class="w-full rounded-full bg-gray-700 py-2 text-xs font-semibold text-white">Blokir Slot</button>
                        @endif
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
