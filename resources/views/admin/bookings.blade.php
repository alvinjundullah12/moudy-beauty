@extends('layouts.admin')

@section('title', 'Kelola Booking & Pembayaran — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $statuses = ['all' => 'Semua Aktif', 'menunggu_dp' => 'Menunggu DP', 'verifikasi_admin' => 'Verifikasi Admin', 'dikonfirmasi' => 'Dikonfirmasi'];
    $defaultTemplate = $settings->reminder_template ?? 'Halo {nama}, pengingat sesi Moudi Beauty Anda (#{kode}) pada {tanggal} pukul {jam} WIB.';
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D]">Booking Berjalan &amp; Pembayaran</h1>
            <p class="mt-1 text-sm text-[#5A4A4F]">Kelola reservasi aktif yang sedang diproses. Pesanan selesai atau batal tersimpan di <a href="{{ route('admin.history') }}" class="font-semibold text-[#B83B6A] hover:underline">Riwayat Pemesanan</a>.</p>
        </div>
        <form method="GET" action="{{ route('admin.bookings') }}" class="flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode / nama / HP..." class="rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-sm">
            <button type="submit" class="rounded-full bg-[#3B0F1D] px-5 py-2 text-xs font-semibold text-white">Cari</button>
        </form>
    </div>

    <div class="flex flex-wrap gap-2">
        @foreach($statuses as $k => $lbl)
            <a href="{{ route('admin.bookings', ['status' => $k, 'q' => $search]) }}"
               class="rounded-full px-4 py-1.5 text-xs font-semibold {{ $status === $k ? 'bg-[#B83B6A] text-white' : 'border border-[#F2D7E0] bg-white text-[#3B0F1D]' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($bookings as $bk)
            @php
                $verifiedPaid = (int) $bk->payments->where('status', 'verified')->sum('amount');
                $remaining = max(0, (int) $bk->total_price - $verifiedPaid);
                $reminderText = str_replace(
                    ['{nama}', '{kode}', '{tanggal}', '{jam}', '{layanan}'],
                    [$bk->customer_name, $bk->booking_code, BookingHelper::formatDateId($bk->booking_date), $bk->slot_time, $bk->details->pluck('treatment_name')->join(', ')],
                    $defaultTemplate
                );
                $waReminderUrl = BookingHelper::buildWhatsAppUrl($bk->customer_phone, $reminderText);
            @endphp
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="font-serif text-xl font-bold text-[#3B0F1D]">#{{ $bk->booking_code }} · {{ $bk->customer_name }}</h2>
                            <span class="rounded-full border px-3 py-0.5 text-xs font-semibold {{ BookingHelper::getBookingStatusBadgeClass($bk->status) }}">
                                {{ BookingHelper::getBookingStatusLabel($bk->status) }}
                            </span>
                        </div>
                        <p class="text-xs text-[#5A4A4F]">
                            {{ $bk->customer_phone }} · {{ BookingHelper::getServiceTypeLabel($bk->service_type) }} · {{ BookingHelper::formatDateId($bk->booking_date) }} {{ $bk->slot_time }} WIB · {{ $bk->guest_count }} org
                        </p>
                        <p class="text-xs text-[#3B0F1D] font-medium">
                            Treatment: {{ $bk->details->pluck('treatment_name')->join(', ') }}
                        </p>
                        <p class="text-xs text-[#5A4A4F]">
                            Total: <strong class="text-[#3B0F1D]">{{ BookingHelper::formatRupiah($bk->total_price) }}</strong> ·
                            Terbayar: <strong class="text-emerald-700">{{ BookingHelper::formatRupiah($verifiedPaid) }}</strong> ·
                            Sisa: <strong class="text-[#B83B6A]">{{ BookingHelper::formatRupiah($remaining) }}</strong>
                        </p>
                        @if($bk->event_location)
                            <p class="text-xs text-[#B83B6A]">
                                Lokasi Acara: {{ $bk->event_location }}
                                @if(($bk->travel_fee ?? 0) > 0)
                                    · {{ BookingHelper::getTravelZoneLabel($bk->travel_area) }} (Ongkos: {{ BookingHelper::formatRupiah($bk->travel_fee) }})
                                @endif
                            </p>
                        @endif
                        @if($bk->notes)
                            <p class="text-xs text-amber-800 bg-amber-50 inline-block rounded-lg px-2.5 py-1 mt-1">Catatan: {{ $bk->notes }}</p>
                        @endif
                    </div>

                    <div class="flex flex-col items-end gap-2">
                        <form action="{{ route('admin.bookings.status', $bk) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <select name="status" class="rounded-xl border border-[#F2D7E0] bg-white px-3 py-1.5 text-xs">
                                @foreach(['menunggu_dp', 'verifikasi_admin', 'dikonfirmasi', 'selesai', 'dibatalkan'] as $st)
                                    <option value="{{ $st }}" {{ $bk->status === $st ? 'selected' : '' }}>{{ BookingHelper::getBookingStatusLabel($st) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-full bg-[#3B0F1D] px-4 py-1.5 text-xs font-semibold text-white">Simpan</button>
                        </form>

                        @if($bk->designReference || $bk->custom_design_preview)
                            @php
                                $dImg = $bk->custom_design_preview ?: $bk->designReference?->image_url;
                                $dTitle = $bk->custom_design_preview ? 'Custom Upload' : $bk->designReference?->title;
                            @endphp
                            <div class="flex items-center gap-2 text-[11px] text-[#5A4A4F]">
                                @if($dImg)
                                    <a href="{{ asset(ltrim($dImg, '/')) }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl border border-[#F2D7E0] px-2.5 py-1 hover:bg-[#FCEBF1]">
                                        <img src="{{ asset(ltrim($dImg, '/')) }}" alt="{{ $dTitle }}" class="h-5 w-5 rounded object-cover">
                                        <span>Desain: {{ $dTitle }}</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                @if($bk->reschedule_status === 'pending')
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs">
                        <div>
                            <p class="font-bold text-amber-900">Permintaan Reschedule: {{ BookingHelper::formatDateId($bk->reschedule_requested_date) }} · {{ $bk->reschedule_requested_slot }} WIB</p>
                            <p class="text-amber-800 mt-0.5">Alasan: {{ $bk->reschedule_reason }}</p>
                        </div>
                        <div class="flex gap-2">
                            <form action="{{ route('admin.bookings.reschedule', $bk) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="rounded-full bg-emerald-600 px-4 py-1.5 font-semibold text-white">Setujui</button>
                            </form>
                            <form action="{{ route('admin.bookings.reschedule', $bk) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="rounded-full bg-rose-600 px-4 py-1.5 font-semibold text-white">Tolak</button>
                            </form>
                        </div>
                    </div>
                @endif

                @if($bk->payments->count() > 0)
                    <div class="border-t border-[#F2D7E0]/70 pt-3 space-y-2">
                        @foreach($bk->payments as $pay)
                            <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
                                <span>
                                    Pembayaran <strong>{{ strtoupper($pay->payment_type) }}</strong> ({{ str_replace('_', ' ', $pay->method) }}) · {{ BookingHelper::formatRupiah($pay->amount) }} · Status: <strong>{{ $pay->status }}</strong>
                                    @if($pay->proof_url)
                                        · <a href="{{ asset(ltrim($pay->proof_url, '/')) }}" target="_blank" class="text-[#B83B6A] underline">Lihat Bukti</a>
                                    @endif
                                    @if($pay->rejection_note)
                                        · <span class="text-rose-600">Catatan: {{ $pay->rejection_note }}</span>
                                    @endif
                                </span>
                                @if($pay->status === 'pending')
                                    <div class="flex flex-wrap items-center gap-2">
                                        <form action="{{ route('admin.payments.verify', $pay) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="rounded-full bg-emerald-600 px-3 py-1 font-semibold text-white">Verifikasi</button>
                                        </form>
                                        <form action="{{ route('admin.payments.verify', $pay) }}" method="POST" class="flex items-center gap-1.5">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <input type="text" name="rejection_note" placeholder="Alasan tolak..." class="rounded-full border border-[#F2D7E0] px-2.5 py-1 text-[11px] w-32">
                                            <button type="submit" class="rounded-full bg-rose-600 px-3 py-1 font-semibold text-white">Tolak</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Pelunasan & WhatsApp Reminder Actions -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#F2D7E0]/70 pt-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ $waReminderUrl }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3.5 py-1.5 font-semibold text-white hover:bg-emerald-700">
                            Kirim Pengingat WA
                        </a>
                        <form action="{{ route('admin.bookings.reminder', $bk) }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full border border-[#F2D7E0] px-3 py-1.5 font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                                {{ $bk->reminder_sent_at ? 'Terkirim: ' . $bk->reminder_sent_at : 'Tandai Pengingat Terkirim' }}
                            </button>
                        </form>
                    </div>

                    @if($bk->status === 'dikonfirmasi' && $remaining > 0)
                        <form action="{{ route('admin.bookings.pelunasan', $bk) }}" method="POST" class="flex flex-wrap items-center gap-2">
                            @csrf
                            <input type="hidden" name="mark_completed" value="1">
                            <select name="method" class="rounded-full border border-[#F2D7E0] bg-white px-3 py-1.5 text-xs">
                                <option value="tunai">Tunai di Studio</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer_bank">Transfer Bank</option>
                            </select>
                            <button type="submit" class="rounded-full bg-[#B83B6A] px-4 py-1.5 font-semibold text-white hover:bg-[#9E2D58]">
                                Catat Pelunasan ({{ BookingHelper::formatRupiah($remaining) }}) &amp; Selesai
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-10 text-center text-sm text-[#5A4A4F]">
                Tidak ada booking yang sesuai filter saat ini.
            </div>
        @endforelse
    </div>
</div>
@endsection
