@extends('layouts.app')

@section('title', 'Profil Saya — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $totalCount = $bookings->count();
    $completedCount = $bookings->where('status', 'selesai')->count();
    $activeCount = $bookings->whereIn('status', ['menunggu_dp', 'verifikasi_admin', 'dikonfirmasi'])->count();
@endphp

<section class="mx-auto max-w-5xl px-5 py-12 sm:px-8 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#F2D7E0] bg-white p-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">Akun Pelanggan</p>
            <h1 class="font-serif text-2xl font-semibold text-[#3B0F1D]">{{ $user->name }}</h1>
            <p class="text-sm text-[#5A4A4F]">{{ $user->email }} · {{ $user->phone }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('booking.create') }}" class="rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]">Booking Baru</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-full border border-[#F2D7E0] px-5 py-2.5 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">Keluar</button>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4">
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-5">
            <p class="text-xs text-[#5A4A4F]">Total Reservasi</p>
            <p class="mt-1 font-serif text-2xl font-bold text-[#3B0F1D]">{{ $totalCount }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-5">
            <p class="text-xs text-[#5A4A4F]">Booking Aktif</p>
            <p class="mt-1 font-serif text-2xl font-bold text-[#B83B6A]">{{ $activeCount }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-5">
            <p class="text-xs text-[#5A4A4F]">Sesi Selesai</p>
            <p class="mt-1 font-serif text-2xl font-bold text-emerald-700">{{ $completedCount }}</p>
        </div>
    </div>

    <!-- Edit Profile -->
    <details class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
        <summary class="cursor-pointer font-serif text-lg font-semibold text-[#3B0F1D]">Pengaturan Profil &amp; Kata Sandi</summary>
        <form action="{{ route('profile.update') }}" method="POST" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Nomor WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                       class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter"
                       class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru"
                       class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="rounded-full bg-[#3B0F1D] px-6 py-2.5 text-xs font-semibold text-white hover:bg-[#5A1E30]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </details>

    <!-- Booking History -->
    <div class="space-y-4">
        <h2 class="font-serif text-2xl font-semibold text-[#3B0F1D]">Riwayat Reservasi Saya</h2>
        @forelse($bookings as $bk)
            @php $firstTreatmentId = $bk->details->first()?->treatment_id; @endphp
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#F2D7E0] bg-white p-5">
                <div>
                    <p class="font-bold text-[#3B0F1D]">#{{ $bk->booking_code }} · {{ BookingHelper::formatDateId($bk->booking_date) }} ({{ $bk->slot_time }} WIB)</p>
                    <p class="text-xs text-[#5A4A4F] mt-1">{{ $bk->details->pluck('treatment_name')->join(', ') }} · Total {{ BookingHelper::formatRupiah($bk->total_price) }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ BookingHelper::getBookingStatusBadgeClass($bk->status) }}">
                        {{ BookingHelper::getBookingStatusLabel($bk->status) }}
                    </span>
                    @if($firstTreatmentId)
                        <a href="{{ route('booking.create', ['treatment' => $firstTreatmentId, 'service_type' => $bk->service_type]) }}"
                           class="rounded-full border border-[#F2D7E0] px-3 py-1 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                            Pesan Lagi
                        </a>
                    @endif
                    <a href="{{ route('booking.status', ['code' => $bk->booking_code]) }}" class="text-xs font-semibold text-[#B83B6A] hover:underline">
                        Detail &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-8 text-center text-sm text-[#5A4A4F]">
                Belum ada riwayat booking. <a href="{{ route('booking.create') }}" class="font-semibold text-[#B83B6A] underline">Buat booking pertama Anda!</a>
            </div>
        @endforelse
    </div>
</section>
@endsection
