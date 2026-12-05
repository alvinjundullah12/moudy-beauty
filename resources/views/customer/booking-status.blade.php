@extends('layouts.app')

@section('title', 'Cek Status Booking — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $studioWa = $settings->whatsapp_number ?? '0812-8890-2410';
@endphp

<section class="mx-auto max-w-4xl px-5 py-12 sm:px-8">
    <div class="text-center print:hidden">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Pelacakan Reservasi</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D]">Cek Status &amp; Upload Bukti DP</h1>
        <p class="mt-2 text-sm text-[#5A4A4F]">Masukkan kode booking (contoh: <span class="font-semibold">MB-2601</span>) atau nomor WhatsApp lengkap Anda.</p>

        <form action="{{ route('booking.status') }}" method="GET" class="mx-auto mt-6 flex max-w-md gap-2">
            <input type="text" name="code" value="{{ $searchCode }}" placeholder="Contoh: MB-2601"
                   class="flex-1 rounded-full border border-[#F2D7E0] bg-white px-5 py-3 text-sm focus:border-[#B83B6A] focus:outline-none">
            <button type="submit" class="rounded-full bg-[#B83B6A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#9E2D58]">
                Cari
            </button>
        </form>

        @if($recentBookings->count() > 0 && !$booking)
            <div class="mx-auto mt-6 max-w-lg text-left">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F] mb-2">Reservasi Terakhir Anda</p>
                <div class="space-y-2">
                    @foreach($recentBookings as $rb)
                        <a href="{{ route('booking.status', ['code' => $rb->booking_code]) }}"
                           class="flex items-center justify-between rounded-2xl border border-[#F2D7E0] bg-white px-4 py-3 text-xs hover:border-[#B83B6A]">
                            <span class="font-bold text-[#3B0F1D]">#{{ $rb->booking_code }} · {{ BookingHelper::formatDateId($rb->booking_date) }} ({{ $rb->slot_time }} WIB)</span>
                            <span class="rounded-full border px-2.5 py-0.5 font-semibold {{ BookingHelper::getBookingStatusBadgeClass($rb->status) }}">
                                {{ BookingHelper::getBookingStatusLabel($rb->status) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @if($booking)
        @php
            $stepIdx = BookingHelper::getBookingStepIndex($booking->status);
            $verifiedPaid = (int) $booking->payments->where('status', 'verified')->sum('amount');
            $remainingBalance = max(0, (int) $booking->total_price - $verifiedPaid);
            $waMessage = "Halo Moudi Beauty, saya ingin konfirmasi reservasi #{$booking->booking_code} atas nama {$booking->customer_name} pada " . BookingHelper::formatDateId($booking->booking_date) . " pukul {$booking->slot_time} WIB.";
            $waLink = BookingHelper::buildWhatsAppUrl($studioWa, $waMessage);
        @endphp

        <div class="mt-10 rounded-3xl border border-[#F2D7E0] bg-white p-6 sm:p-8 shadow-sm space-y-6">
            <!-- Header -->
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#F2D7E0] pb-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">Kode Booking</p>
                    <div class="flex items-center gap-2.5 mt-0.5">
                        <h2 class="font-serif text-2xl font-bold text-[#3B0F1D]">#{{ $booking->booking_code }}</h2>
                        <button type="button" onclick="navigator.clipboard?.writeText('{{ $booking->booking_code }}'); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin', 1500);"
                                class="print:hidden rounded-full border border-[#F2D7E0] px-2.5 py-0.5 text-[11px] font-semibold text-[#B83B6A] hover:bg-[#FCEBF1]">
                            Salin
                        </button>
                    </div>
                    <p class="text-sm text-[#5A4A4F] mt-1">{{ $booking->customer_name }} · {{ $booking->customer_phone }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full border px-4 py-1.5 text-xs font-semibold {{ BookingHelper::getBookingStatusBadgeClass($booking->status) }}">
                        {{ BookingHelper::getBookingStatusLabel($booking->status) }}
                    </span>
                    <button type="button" onclick="window.print()" class="print:hidden rounded-full border border-[#F2D7E0] px-3.5 py-1.5 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                        Cetak E-Tiket
                    </button>
                </div>
            </div>

            <!-- 4-Step Visual Progress Tracker -->
            @if(!in_array($booking->status, ['dibatalkan', 'ditolak']))
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach([1 => '1. Menunggu DP', 2 => '2. Verifikasi Admin', 3 => '3. Dikonfirmasi', 4 => '4. Selesai'] as $idx => $lbl)
                        @php $done = $stepIdx >= $idx; @endphp
                        <div class="rounded-2xl border px-3.5 py-2.5 text-xs {{ $done ? 'border-[#B83B6A] bg-[#FCEBF1]/60 text-[#3B0F1D]' : 'border-[#F2D7E0] bg-white text-[#5A4A4F]/70' }}">
                            <p class="font-semibold">{{ $lbl }}</p>
                            <p class="text-[10px] mt-0.5">{{ $done ? ($stepIdx === $idx ? 'Tahap saat ini' : 'Selesai') : 'Menunggu' }}</p>
                        </div>
                    @endforeach
                </div>
            @elseif($booking->status === 'ditolak')
                @php $lastRejected = $booking->payments->where('status', 'rejected')->last(); @endphp
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-rose-300 bg-rose-50 px-5 py-4 text-xs text-rose-900">
                    <div>
                        <p class="font-bold text-sm text-rose-950">Pembayaran &amp; Reservasi Ditolak</p>
                        <p class="mt-0.5">
                            @if($lastRejected?->rejection_note)
                                Alasan: <strong>{{ $lastRejected->rejection_note }}</strong>.
                            @endif
                            Slot jadwal telah dibuka kembali. Silakan lakukan pemesanan ulang.
                        </p>
                    </div>
                    <a href="{{ route('booking.create') }}" class="print:hidden shrink-0 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]">
                        Buat Pesanan Ulang &rarr;
                    </a>
                </div>
            @else
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-900">
                    Reservasi ini telah <strong>dibatalkan</strong>. Slot jadwal telah dibuka kembali untuk pelanggan lain.
                </div>
            @endif

            <!-- Core Info Grid -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                <div class="rounded-2xl bg-[#FDF8F5] p-4">
                    <p class="text-xs text-[#5A4A4F]">Jadwal Sesi</p>
                    <p class="mt-1 font-semibold text-[#3B0F1D]">{{ BookingHelper::formatDateId($booking->booking_date) }} · {{ $booking->slot_time }} WIB</p>
                </div>
                <div class="rounded-2xl bg-[#FDF8F5] p-4">
                    <p class="text-xs text-[#5A4A4F]">Jenis Layanan</p>
                    <p class="mt-1 font-semibold text-[#3B0F1D]">{{ BookingHelper::getServiceTypeLabel($booking->service_type) }} ({{ $booking->guest_count }} org)</p>
                    @if($booking->event_location)
                        <p class="mt-1 text-xs text-[#B83B6A]">Lokasi: {{ $booking->event_location }}</p>
                    @endif
                </div>
                <div class="rounded-2xl bg-[#FDF8F5] p-4">
                    <p class="text-xs text-[#5A4A4F]">Total / Sisa Tagihan</p>
                    <p class="mt-1 font-semibold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($booking->total_price) }}</p>
                    <p class="text-xs text-[#5A4A4F]">Terbayar: {{ BookingHelper::formatRupiah($verifiedPaid) }} · Sisa: <strong class="text-[#B83B6A]">{{ BookingHelper::formatRupiah($remainingBalance) }}</strong></p>
                </div>
            </div>

            <!-- Treatment Details -->
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Rincian Treatment</p>
                <ul class="mt-2 divide-y divide-[#F2D7E0]/60 text-sm">
                    @foreach($booking->details as $d)
                        <li class="flex justify-between py-2">
                            <span>{{ $d->treatment_name }} (&times;{{ $d->quantity }})</span>
                            <span class="font-semibold text-[#3B0F1D]">{{ BookingHelper::formatRupiah($d->subtotal) }}</span>
                        </li>
                    @endforeach
                    @if(($booking->travel_fee ?? 0) > 0)
                        <li class="flex justify-between py-2 text-[#B83B6A]">
                            <span>Biaya Perjalanan ({{ BookingHelper::getTravelZoneLabel($booking->travel_area) }})</span>
                            <span class="font-semibold">{{ BookingHelper::formatRupiah($booking->travel_fee) }}</span>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Design Reference & Notes -->
            @if($booking->designReference || $booking->custom_design_preview || $booking->notes)
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 rounded-2xl border border-[#F2D7E0] p-4 text-xs">
                    @if($booking->designReference || $booking->custom_design_preview)
                        <div class="flex items-center gap-3">
                            @php
                                $designImg = $booking->custom_design_preview ?: ($booking->designReference?->image_url ?? null);
                                $designTitle = $booking->custom_design_preview ? 'Inspirasi Custom Pelanggan' : ($booking->designReference?->title ?? '-');
                            @endphp
                            @if($designImg)
                                <img src="{{ asset(ltrim($designImg, '/')) }}" alt="{{ $designTitle }}" class="h-14 w-14 rounded-xl object-cover border border-[#F2D7E0]">
                            @endif
                            <div>
                                <p class="text-[#5A4A4F]">Referensi Desain</p>
                                <p class="font-semibold text-[#3B0F1D]">{{ $designTitle }}</p>
                            </div>
                        </div>
                    @endif
                    @if($booking->notes)
                        <div>
                            <p class="text-[#5A4A4F]">Catatan Pelanggan</p>
                            <p class="mt-0.5 font-medium text-[#3B0F1D]">{{ $booking->notes }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Payment History -->
            @if($booking->payments->count() > 0)
                <div class="space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Riwayat Pembayaran</p>
                    @foreach($booking->payments as $pay)
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border px-4 py-3 text-xs {{ $pay->status === 'rejected' ? 'border-rose-200 bg-rose-50/60' : 'border-[#F2D7E0] bg-[#FDF8F5]/60' }}">
                            <div>
                                <span class="font-semibold text-[#3B0F1D]">{{ strtoupper($pay->payment_type) }} · {{ BookingHelper::formatRupiah($pay->amount) }}</span>
                                <span class="text-[#5A4A4F]"> ({{ str_replace('_', ' ', $pay->method) }})</span>
                                @if($pay->status === 'rejected' && $pay->rejection_note)
                                    <p class="mt-0.5 text-rose-700 font-medium">Ditolak: {{ $pay->rejection_note }}</p>
                                @elseif($pay->verified_at)
                                    <p class="mt-0.5 text-emerald-700">Diverifikasi pada {{ $pay->verified_at }}</p>
                                @endif
                            </div>
                            <span class="rounded-full px-3 py-0.5 font-semibold uppercase {{ $pay->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($pay->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-sky-100 text-sky-800') }}">
                                {{ $pay->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Upload Proof (when menunggu_dp) -->
            @if($booking->status === 'menunggu_dp')
                <div class="print:hidden rounded-2xl border border-amber-200 bg-amber-50/70 p-5">
                    <h3 class="font-serif text-lg font-semibold text-[#3B0F1D]">Unggah Bukti Transfer DP ({{ BookingHelper::formatRupiah($booking->dp_amount) }})</h3>
                    <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-[#5A4A4F]">
                        <span>Transfer ke {{ $settings->bank_name ?? 'Bank BCA' }} <strong>{{ $settings->bank_account ?? '5475-8821-90' }}</strong> a.n. {{ $settings->bank_holder ?? 'Ayunda Putri' }}</span>
                        <button type="button" onclick="navigator.clipboard?.writeText('{{ $settings->bank_account ?? '5475-8821-90' }}'); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin Rekening', 1500);"
                                class="rounded-full bg-white border border-amber-300 px-2.5 py-0.5 text-[11px] font-semibold text-[#3B0F1D]">
                            Salin Rekening
                        </button>
                    </div>
                    <form action="{{ route('booking.upload-proof', $booking) }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-col sm:flex-row gap-3">
                        @csrf
                        <select name="method" class="rounded-xl border border-[#F2D7E0] bg-white px-3 py-2 text-sm">
                            <option value="transfer_bank">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                        </select>
                        <input type="file" name="proof_file" required accept="image/*" class="flex-1 rounded-xl border border-[#F2D7E0] bg-white px-3 py-2 text-xs">
                        <button type="submit" class="rounded-full bg-[#B83B6A] px-6 py-2 text-xs font-semibold text-white hover:bg-[#9E2D58]">
                            Kirim Bukti DP
                        </button>
                    </form>
                </div>
            @endif

            <!-- Reschedule -->
            @if(in_array($booking->status, ['menunggu_dp', 'verifikasi_admin', 'dikonfirmasi']) && in_array($booking->reschedule_status, ['none', 'rejected']))
                <details class="print:hidden rounded-2xl border border-[#F2D7E0] p-4">
                    <summary class="cursor-pointer text-sm font-semibold text-[#3B0F1D]">Ajukan Perubahan Jadwal (Reschedule)</summary>
                    <form action="{{ route('booking.reschedule', $booking) }}" method="POST" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        @csrf
                        <input type="date" id="reschedule_date" name="reschedule_requested_date" min="{{ $todayIso }}" value="{{ $todayIso }}" required class="rounded-xl border border-[#F2D7E0] px-3 py-2 text-sm">
                        <select id="reschedule_slot" name="reschedule_requested_slot" required class="rounded-xl border border-[#F2D7E0] px-3 py-2 text-sm bg-white">
                            @foreach($rescheduleSlots as $rs)
                                <option value="{{ $rs['slot_time'] }}" {{ $rs['status'] !== 'available' ? 'disabled' : '' }}>
                                    {{ $rs['slot_time'] }} WIB {{ $rs['status'] === 'available' ? '(Tersedia)' : '(' . ucfirst($rs['status']) . ')' }}
                                </option>
                            @endforeach
                        </select>
                        <input type="text" name="reschedule_reason" required placeholder="Alasan reschedule..." class="rounded-xl border border-[#F2D7E0] px-3 py-2 text-sm">
                        <button type="submit" class="sm:col-span-3 rounded-full bg-[#3B0F1D] py-2.5 text-xs font-semibold text-white hover:bg-[#5A1E30]">Kirim Permintaan Reschedule</button>
                    </form>
                </details>
            @elseif($booking->reschedule_status !== 'none')
                <div class="rounded-2xl bg-[#FCEBF1]/60 p-4 text-xs text-[#3B0F1D]">
                    Status Reschedule: <span class="font-bold uppercase">{{ $booking->reschedule_status }}</span>
                    ({{ BookingHelper::formatDateId($booking->reschedule_requested_date) }} · {{ $booking->reschedule_requested_slot }} WIB)
                </div>
            @endif

            <!-- Action Footer: WhatsApp & Self-Cancel -->
            <div class="print:hidden flex flex-wrap items-center justify-between gap-3 border-t border-[#F2D7E0] pt-4">
                <a href="{{ $waLink }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">
                    Chat Admin via WhatsApp
                </a>

                @if(in_array($booking->status, ['menunggu_dp', 'verifikasi_admin']))
                    <form action="{{ route('booking.cancel', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan reservasi #{{ $booking->booking_code }}? Slot akan dibuka kembali.');">
                        @csrf
                        <button type="submit" class="rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                            Batalkan Booking
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @elseif($searchCode !== '')
        <div class="mt-8 rounded-3xl border border-rose-200 bg-rose-50 p-6 text-center text-sm text-rose-900">
            Booking dengan kode atau nomor <strong>{{ $searchCode }}</strong> tidak ditemukan. Pastikan kode (misal: <strong>MB-2601</strong>) atau nomor WhatsApp minimal 8 digit sudah benar.
        </div>
    @endif
</section>

@if($booking)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const resDate = document.getElementById('reschedule_date');
    const resSlot = document.getElementById('reschedule_slot');
    if (resDate && resSlot) {
        resDate.addEventListener('change', async () => {
            if (!resDate.value) return;
            try {
                const res = await fetch(`{{ route('api.slots') }}?date=${encodeURIComponent(resDate.value)}&exclude_booking={{ $booking->id }}`);
                const data = await res.json();
                resSlot.innerHTML = data.slots.map(s => {
                    const avail = s.status === 'available';
                    const lbl = avail ? 'Tersedia' : (s.status === 'booked' ? 'Terisi' : (s.status === 'passed' ? 'Lewat' : 'Tutup'));
                    return `<option value="${s.slot_time}" ${avail ? '' : 'disabled'}>${s.slot_time} WIB (${lbl})</option>`;
                }).join('');
            } catch (e) {
                console.error(e);
            }
        });
    }
});
</script>
@endif
@endsection
