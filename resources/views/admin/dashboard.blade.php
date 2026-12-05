@extends('layouts.admin')

@section('title', 'Dashboard Admin — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
@endphp

<div class="space-y-8">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D]">Dashboard Studio</h1>
        <p class="mt-1 text-sm text-[#5A4A4F]">Ringkasan operasional Moudi Beauty hari ini ({{ BookingHelper::formatDateId($todayIso) }}).</p>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Total Booking</p>
            <p class="mt-2 font-serif text-3xl font-bold text-[#3B0F1D]">{{ $totalBookings }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky-700">Verifikasi DP Pending</p>
            <p class="mt-2 font-serif text-3xl font-bold text-sky-800">{{ $pendingVerifications }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Permintaan Reschedule</p>
            <p class="mt-2 font-serif text-3xl font-bold text-amber-800">{{ $pendingReschedules }}</p>
        </div>
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">Pendapatan Terverifikasi</p>
            <p class="mt-2 font-serif text-2xl font-bold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($verifiedRevenue) }}</p>
        </div>
    </div>

    <!-- Today's 5 Slots -->
    <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Status 5 Slot Hari Ini</h2>
            <a href="{{ route('admin.schedules') }}" class="text-xs font-semibold text-[#B83B6A] hover:underline">Kelola Jadwal &rarr;</a>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-5">
            @foreach($todaySlots as $s)
                <div class="rounded-2xl border p-4 {{ $s['status'] === 'available' ? 'border-emerald-200 bg-emerald-50/50' : ($s['status'] === 'booked' ? 'border-[#F2D7E0] bg-[#FCEBF1]/60' : 'border-gray-200 bg-gray-100') }}">
                    <p class="text-sm font-bold text-[#3B0F1D]">{{ $s['slot_time'] }} WIB</p>
                    <div class="mt-2 space-y-1 text-[11px]">
                        <p class="truncate">
                            <span class="font-semibold text-[#3B0F1D]">Nail:</span>
                            @if($s['nail_booking'])
                                <span class="text-[#B83B6A] font-medium">{{ $s['nail_booking']->customer_name }}</span>
                            @else
                                <span class="{{ $s['nail_status'] === 'available' ? 'text-emerald-700' : 'text-gray-500' }}">{{ ucfirst($s['nail_status']) }}</span>
                            @endif
                        </p>
                        <p class="truncate">
                            <span class="font-semibold text-[#3B0F1D]">Lashes:</span>
                            @if($s['lashes_booking'])
                                <span class="text-[#B83B6A] font-medium">{{ $s['lashes_booking']->customer_name }}</span>
                            @else
                                <span class="{{ $s['lashes_status'] === 'available' ? 'text-emerald-700' : 'text-gray-500' }}">{{ ucfirst($s['lashes_status']) }}</span>
                            @endif
                        </p>
                    </div>
                    @if($s['block_reason'])
                        <p class="mt-1 text-[10px] text-gray-500 truncate">{{ $s['block_reason'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Pending Verifications -->
    @if($pendingPaymentBookings->count() > 0)
        <div class="rounded-3xl border border-sky-200 bg-white p-6">
            <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Menunggu Verifikasi DP</h2>
            <div class="mt-4 space-y-3">
                @foreach($pendingPaymentBookings as $bk)
                    @php $latestPay = $bk->payments->where('status', 'pending')->last(); @endphp
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#F2D7E0] p-4">
                        <div class="flex items-center gap-4">
                            @if($latestPay && $latestPay->proof_url)
                                <button type="button" onclick="openProofModal('{{ asset(ltrim($latestPay->proof_url, '/')) }}', '#{{ $bk->booking_code }} · {{ $bk->customer_name }} ({{ BookingHelper::formatRupiah($latestPay->amount) }})')"
                                        class="group relative h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-[#F2D7E0] bg-[#FCEBF1]">
                                    <img src="{{ asset(ltrim($latestPay->proof_url, '/')) }}" alt="Bukti DP #{{ $bk->booking_code }}" class="h-full w-full object-cover transition-transform group-hover:scale-105">
                                    <span class="absolute inset-x-0 bottom-0 bg-[#3B0F1D]/80 py-0.5 text-[9px] font-semibold text-white">Perbesar</span>
                                </button>
                            @endif
                            <div>
                                <p class="font-semibold text-[#3B0F1D]">#{{ $bk->booking_code }} · {{ $bk->customer_name }}</p>
                                <p class="text-xs text-[#5A4A4F]">
                                    {{ BookingHelper::formatDateId($bk->booking_date) }} {{ $bk->slot_time }} WIB · DP {{ BookingHelper::formatRupiah($bk->dp_amount) }}
                                    @if($latestPay)
                                        · <span class="font-semibold uppercase text-[#B83B6A]">{{ str_replace('_', ' ', $latestPay->method) }}</span>
                                    @endif
                                </p>
                                @if($latestPay && $latestPay->proof_url)
                                    <div class="mt-1 flex items-center gap-3 text-xs">
                                        <button type="button" onclick="openProofModal('{{ asset(ltrim($latestPay->proof_url, '/')) }}', '#{{ $bk->booking_code }} · {{ $bk->customer_name }} ({{ BookingHelper::formatRupiah($latestPay->amount) }})')"
                                                class="font-semibold text-[#B83B6A] hover:underline">
                                            Cek Bukti Transfer
                                        </button>
                                        <a href="{{ asset(ltrim($latestPay->proof_url, '/')) }}" target="_blank" class="text-[#5A4A4F] hover:underline">
                                            Buka Tab Baru &rarr;
                                        </a>
                                    </div>
                                @elseif($latestPay)
                                    <p class="mt-1 text-[11px] text-amber-700">Belum ada file bukti terlampir.</p>
                                @endif
                            </div>
                        </div>
                        @if($latestPay)
                            <div class="flex flex-wrap items-center gap-2">
                                <form action="{{ route('admin.payments.verify', $latestPay) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="verify">
                                    <button type="submit" class="rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Verifikasi DP</button>
                                </form>
                                <form action="{{ route('admin.payments.verify', $latestPay) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <input type="text" name="rejection_note" placeholder="Alasan tolak..." class="w-32 rounded-full border border-[#F2D7E0] px-3 py-1.5 text-xs focus:border-[#B83B6A] focus:outline-none">
                                    <button type="submit" class="rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Lightbox Modal Bukti Pembayaran -->
    <div id="proof-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#260812]/80 p-4 backdrop-blur-sm" onclick="if(event.target===this) closeProofModal()">
        <div class="w-full max-w-lg overflow-hidden rounded-3xl border border-[#F2D7E0] bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#F2D7E0] px-5 py-3.5">
                <p id="proof-modal-title" class="text-sm font-semibold text-[#3B0F1D]">Bukti Pembayaran</p>
                <button type="button" onclick="closeProofModal()" class="rounded-full border border-[#F2D7E0] px-3 py-1 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">Tutup</button>
            </div>
            <div class="bg-[#FDF8F5] p-4 flex items-center justify-center">
                <img id="proof-modal-img" src="" alt="Bukti Pembayaran" class="max-h-[70vh] w-auto rounded-2xl object-contain">
            </div>
        </div>
    </div>

    <script>
    function openProofModal(url, title) {
        document.getElementById('proof-modal-img').src = url;
        document.getElementById('proof-modal-title').textContent = title || 'Bukti Pembayaran';
        const modal = document.getElementById('proof-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeProofModal() {
        const modal = document.getElementById('proof-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    </script>

    <!-- Pending Reschedules -->
    @if($pendingRescheduleBookings->count() > 0)
        <div class="rounded-3xl border border-amber-200 bg-white p-6">
            <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Permintaan Reschedule Menunggu Persetujuan</h2>
            <div class="mt-4 space-y-3">
                @foreach($pendingRescheduleBookings as $rbk)
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#F2D7E0] p-4">
                        <div>
                            <p class="font-semibold text-[#3B0F1D]">#{{ $rbk->booking_code }} · {{ $rbk->customer_name }}</p>
                            <p class="text-xs text-[#5A4A4F]">Dari {{ BookingHelper::formatDateId($rbk->booking_date) }} {{ $rbk->slot_time }} WIB &rarr; <strong class="text-[#B83B6A]">{{ BookingHelper::formatDateId($rbk->reschedule_requested_date) }} {{ $rbk->reschedule_requested_slot }} WIB</strong></p>
                            <p class="text-xs text-amber-800 mt-0.5">Alasan: {{ $rbk->reschedule_reason }}</p>
                        </div>
                        <div class="flex gap-2">
                            <form action="{{ route('admin.bookings.reschedule', $rbk) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Setujui</button>
                            </form>
                            <form action="{{ route('admin.bookings.reschedule', $rbk) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">Tolak</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recent Bookings -->
    <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Booking Terbaru</h2>
            <a href="{{ route('admin.bookings') }}" class="text-xs font-semibold text-[#B83B6A] hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#F2D7E0] text-xs uppercase text-[#5A4A4F]">
                    <tr>
                        <th class="py-3 pr-4">Kode</th>
                        <th class="py-3 pr-4">Pelanggan</th>
                        <th class="py-3 pr-4">Jadwal</th>
                        <th class="py-3 pr-4">Total</th>
                        <th class="py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F2D7E0]/60">
                    @foreach($recentBookings as $bk)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#3B0F1D]">#{{ $bk->booking_code }}</td>
                            <td class="py-3 pr-4">{{ $bk->customer_name }}</td>
                            <td class="py-3 pr-4">{{ BookingHelper::formatDateId($bk->booking_date) }} · {{ $bk->slot_time }}</td>
                            <td class="py-3 pr-4 font-semibold">{{ BookingHelper::formatRupiah($bk->total_price) }}</td>
                            <td class="py-3">
                                <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ BookingHelper::getBookingStatusBadgeClass($bk->status) }}">
                                    {{ BookingHelper::getBookingStatusLabel($bk->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
