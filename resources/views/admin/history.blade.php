@extends('layouts.admin')

@section('title', 'Riwayat Pemesanan — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $statuses = ['all' => 'Semua Riwayat', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'];
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D]">Riwayat Pemesanan</h1>
            <p class="mt-1 text-sm text-[#5A4A4F]">Arsip pemesanan via website yang telah selesai maupun dibatalkan agar tidak tercampur dengan antrean aktif.</p>
        </div>
        <form method="GET" action="{{ route('admin.history') }}" class="flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode / nama / HP..." class="rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-sm focus:border-[#B83B6A] focus:outline-none">
            <button type="submit" class="rounded-full bg-[#3B0F1D] px-5 py-2 text-xs font-semibold text-white">Cari</button>
        </form>
    </div>

    <!-- KPI Ringkasan Riwayat -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Sesi Selesai</p>
            <p class="mt-1 font-serif text-3xl font-bold text-[#3B0F1D]">{{ $completedCount }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-rose-700">Dibatalkan / Ditolak</p>
            <p class="mt-1 font-serif text-3xl font-bold text-[#3B0F1D]">{{ $cancelledCount }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">Total Omzet Selesai</p>
            <p class="mt-1 font-serif text-2xl font-bold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($completedRevenue) }}</p>
        </div>
    </div>

    <!-- Filter Pills -->
    <div class="flex flex-wrap gap-2">
        @foreach($statuses as $k => $lbl)
            <a href="{{ route('admin.history', ['status' => $k, 'q' => $search]) }}"
               class="rounded-full px-4 py-1.5 text-xs font-semibold {{ $status === $k ? 'bg-[#B83B6A] text-white' : 'border border-[#F2D7E0] bg-white text-[#3B0F1D]' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <!-- Tabel Riwayat Pemesanan -->
    <div class="overflow-hidden rounded-3xl border border-[#F2D7E0] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#F2D7E0] bg-[#FDF8F5] text-xs uppercase text-[#5A4A4F]">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Layanan &amp; Treatment</th>
                        <th class="px-5 py-3.5">Jadwal Sesi</th>
                        <th class="px-5 py-3.5">Total / Terbayar</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F2D7E0]/60">
                    @forelse($bookings as $bk)
                        @php
                            $verifiedPaid = (int) $bk->payments->where('status', 'verified')->sum('amount');
                        @endphp
                        <tr class="hover:bg-[#FFFBF7]">
                            <td class="px-5 py-4 font-bold text-[#3B0F1D] whitespace-nowrap">#{{ $bk->booking_code }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#3B0F1D]">{{ $bk->customer_name }}</p>
                                <p class="text-xs text-[#5A4A4F]">{{ $bk->customer_phone }}</p>
                            </td>
                            <td class="px-5 py-4 max-w-xs">
                                <p class="text-xs font-semibold text-[#B83B6A]">{{ BookingHelper::getServiceTypeLabel($bk->service_type) }} ({{ $bk->guest_count }} org)</p>
                                <p class="text-xs text-[#3B0F1D] truncate">{{ $bk->details->pluck('treatment_name')->join(', ') }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs whitespace-nowrap">
                                {{ BookingHelper::formatDateId($bk->booking_date) }} · {{ $bk->slot_time }} WIB
                            </td>
                            <td class="px-5 py-4 text-xs whitespace-nowrap">
                                <p class="font-bold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($bk->total_price) }}</p>
                                <p class="text-emerald-700">Masuk: {{ BookingHelper::formatRupiah($verifiedPaid) }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ BookingHelper::getBookingStatusBadgeClass($bk->status) }}">
                                    {{ BookingHelper::getBookingStatusLabel($bk->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <form action="{{ route('admin.bookings.status', $bk) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    <select name="status" class="rounded-xl border border-[#F2D7E0] bg-white px-2.5 py-1 text-xs">
                                        @foreach(['selesai', 'ditolak', 'dibatalkan', 'dikonfirmasi'] as $st)
                                            <option value="{{ $st }}" {{ $bk->status === $st ? 'selected' : '' }}>{{ BookingHelper::getBookingStatusLabel($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-full bg-[#3B0F1D] px-3 py-1 text-[11px] font-semibold text-white">Ubah</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-[#5A4A4F]">
                                Belum ada riwayat pemesanan selesai atau dibatalkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
