@extends('layouts.app')

@section('title', 'Testimoni Pelanggan — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $ratingFilters = [
        'all' => 'Semua Rating',
        '5' => '★★★★★ 5 Bintang',
        '4' => '★★★★ 4 Bintang',
        '3' => '★★★ 3 Bintang',
    ];
@endphp

<section class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Rating {{ $avgRating }}/5.0</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">Testimoni Pelanggan Moudi Beauty</h1>
            <p class="mt-1.5 text-sm text-[#5A4A4F]">Ulasan terverifikasi dari pelanggan yang telah menyelesaikan sesi perawatan.</p>
        </div>
    </div>

    <!-- Filter Rating Bintang 5 - 3 -->
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach($ratingFilters as $key => $lbl)
            <a href="{{ route('testimonials', ['rating' => $key]) }}"
               class="rounded-full px-4 py-1.5 text-xs font-semibold transition-colors {{ $ratingFilter === (string) $key ? 'bg-[#B83B6A] text-white' : 'border border-[#F2D7E0] bg-white text-[#3B0F1D] hover:bg-[#FCEBF1]' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
        <!-- Daftar Testimoni (#1) -->
        <div class="lg:col-span-8 grid grid-cols-1 gap-6 sm:grid-cols-2 content-start">
            @forelse($testimonials as $tst)
                <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <div class="text-[#D4AF37] text-sm">
                                @for($i = 0; $i < $tst->rating; $i++) &#9733; @endfor
                            </div>
                            <span class="rounded-full bg-[#FDF8F5] border border-[#F2D7E0] px-2.5 py-0.5 text-[11px] font-semibold text-[#3B0F1D]">{{ $tst->rating }}.0/5</span>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-[#5A4A4F]">"{{ $tst->content }}"</p>
                    </div>
                    <div class="mt-5 border-t border-[#F2D7E0]/70 pt-3 space-y-1.5">
                        <p class="text-sm font-semibold text-[#3B0F1D]">{{ $tst->customer_name }}</p>
                        <p class="inline-block rounded-full bg-[#FCEBF1] px-3 py-0.5 text-[11px] font-semibold text-[#B83B6A]">
                            Layanan: {{ $tst->treatment_label }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-3xl border border-[#F2D7E0] bg-white p-10 text-center text-sm text-[#5A4A4F]">
                    Belum ada testimoni dengan filter rating ini.
                </div>
            @endforelse
        </div>

        <!-- Form Tulis Testimoni (#2) -->
        <div class="lg:col-span-4">
            <div class="sticky top-28 rounded-3xl border border-[#F2D7E0] bg-white p-6 shadow-sm space-y-4">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Tulis Testimoni Anda</h2>
                    <p class="mt-1 text-xs text-[#5A4A4F]">Hanya pelanggan yang telah menyelesaikan pesanan melalui website yang dapat memberikan ulasan (1 pesanan = 1 ulasan).</p>
                </div>

                @guest
                    <div class="rounded-2xl border border-[#F2D7E0] bg-[#FDF8F5] p-4 text-xs text-[#5A4A4F] space-y-3">
                        <p>Silakan masuk ke akun Anda untuk memilih pesanan yang telah selesai dan menulis testimoni.</p>
                        <div class="flex gap-2">
                            <a href="{{ route('login') }}" class="rounded-full bg-[#B83B6A] px-4 py-2 font-semibold text-white hover:bg-[#9E2D58]">Masuk Akun</a>
                            <a href="{{ route('register') }}" class="rounded-full border border-[#F2D7E0] bg-white px-4 py-2 font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">Daftar</a>
                        </div>
                    </div>
                @elseif($completedBookings->isEmpty())
                    <div class="rounded-2xl border border-[#F2D7E0] bg-[#FDF8F5] p-4 text-xs text-[#5A4A4F] space-y-3">
                        @if($reviewedCount > 0)
                            <p>Semua pesanan selesai Anda (<strong>{{ $reviewedCount }}</strong> pesanan) sudah diberi ulasan. Terima kasih atas ulasan Anda!</p>
                        @else
                            <p>Anda belum memiliki pesanan berstatus <strong>Selesai</strong> melalui website. Selesaikan sesi perawatan Anda terlebih dahulu untuk memberi ulasan.</p>
                        @endif
                        <a href="{{ route('booking.create') }}" class="inline-block rounded-full bg-[#B83B6A] px-4 py-2 font-semibold text-white hover:bg-[#9E2D58]">
                            Booking Sekarang &rarr;
                        </a>
                    </div>
                @else
                    @php
                        $selectedBookingCode = old('booking_code', '');
                        $selectedBookingObj = $completedBookings->firstWhere('booking_code', $selectedBookingCode);
                    @endphp
                    <form action="{{ route('testimonials.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-[#5A4A4F]">Nama Anda</label>
                            <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm focus:border-[#B83B6A] focus:outline-none">
                        </div>

                        <div class="relative">
                            <label class="block text-xs font-semibold text-[#5A4A4F]">Layanan yang Pernah Diselesaikan *</label>
                            <input type="hidden" id="selected_booking_code" name="booking_code" value="{{ $selectedBookingCode }}" required>
                            <button type="button" id="booking-dropdown-btn" onclick="toggleBookingDropdown()"
                                    class="mt-1 flex w-full items-center justify-between gap-2 rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2.5 text-left text-sm transition-colors hover:border-[#B83B6A]">
                                <span id="selected_booking_label" class="{{ $selectedBookingObj ? 'font-semibold text-[#3B0F1D]' : 'text-[#5A4A4F]' }} line-clamp-1">
                                    @if($selectedBookingObj)
                                        #{{ $selectedBookingObj->booking_code }} · {{ $selectedBookingObj->details->pluck('treatment_name')->join(', ') }}
                                    @else
                                        Pilih Booking Selesai Anda...
                                    @endif
                                </span>
                                <svg id="booking-dropdown-arrow" class="h-4 w-4 shrink-0 text-[#B83B6A] transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Dropdown List Kebawah -->
                            <div id="booking-dropdown-list" class="hidden mt-2 max-h-64 overflow-y-auto rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7] p-2 space-y-2 shadow-lg">
                                @foreach($completedBookings as $cb)
                                    @php $cbTreatments = $cb->details->pluck('treatment_name')->join(', '); @endphp
                                    <button type="button"
                                            onclick='selectCompletedBooking(@json($cb->booking_code), @json("#{$cb->booking_code} · {$cbTreatments}"), this)'
                                            class="booking-option-item w-full rounded-xl border p-3 text-left transition-all {{ $selectedBookingCode === $cb->booking_code ? 'border-[#B83B6A] bg-[#FCEBF1]/60' : 'border-[#F2D7E0] bg-white hover:border-[#B83B6A]/60 hover:bg-[#FCEBF1]/30' }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-serif text-sm font-bold text-[#3B0F1D]">#{{ $cb->booking_code }}</span>
                                            <span class="rounded-full bg-[#FCEBF1] px-2 py-0.5 text-[10px] font-semibold text-[#B83B6A]">
                                                {{ BookingHelper::formatDateId($cb->booking_date) }} · {{ $cb->slot_time }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-xs leading-relaxed text-[#5A4A4F]">{{ $cbTreatments }}</p>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#5A4A4F]">Rating</label>
                            <select name="rating" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm bg-white focus:border-[#B83B6A] focus:outline-none">
                                <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 Bintang — Sangat Puas</option>
                                <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 Bintang — Puas</option>
                                <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 Bintang — Cukup</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#5A4A4F]">Ulasan</label>
                            <textarea name="content" rows="4" required placeholder="Ceritakan pengalaman Anda di Moudi Beauty..." class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm focus:border-[#B83B6A] focus:outline-none">{{ old('content') }}</textarea>
                        </div>

                        <button type="submit" class="w-full rounded-full bg-[#B83B6A] py-3 text-sm font-semibold text-white hover:bg-[#9E2D58]">
                            Kirim Testimoni
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</section>

@if($completedBookings->count() > 0)
<script>
function toggleBookingDropdown() {
    const list = document.getElementById('booking-dropdown-list');
    const arrow = document.getElementById('booking-dropdown-arrow');
    if (!list) return;
    const isHidden = list.classList.contains('hidden');
    list.classList.toggle('hidden', !isHidden);
    if (arrow) arrow.classList.toggle('rotate-180', isHidden);
}

function selectCompletedBooking(code, label, btnEl) {
    const input = document.getElementById('selected_booking_code');
    const lbl = document.getElementById('selected_booking_label');
    if (input) input.value = code;
    if (lbl) {
        lbl.textContent = label;
        lbl.classList.remove('text-[#5A4A4F]');
        lbl.classList.add('font-semibold', 'text-[#3B0F1D]');
    }
    document.querySelectorAll('.booking-option-item').forEach(el => {
        el.className = 'booking-option-item w-full rounded-xl border p-3 text-left transition-all border-[#F2D7E0] bg-white hover:border-[#B83B6A]/60 hover:bg-[#FCEBF1]/30';
    });
    if (btnEl) {
        btnEl.className = 'booking-option-item w-full rounded-xl border p-3 text-left transition-all border-[#B83B6A] bg-[#FCEBF1]/60';
    }
    const list = document.getElementById('booking-dropdown-list');
    const arrow = document.getElementById('booking-dropdown-arrow');
    if (list) list.classList.add('hidden');
    if (arrow) arrow.classList.remove('rotate-180');
}
</script>
@endif
@endsection
