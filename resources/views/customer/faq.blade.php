@extends('layouts.app')

@section('title', 'FAQ & Kebijakan Reservasi — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
    $waLink = BookingHelper::buildWhatsAppUrl($settings->whatsapp_number ?? '0877-7654-0999', 'Halo Moudi Beauty, saya ingin bertanya seputar reservasi.');
@endphp

<section class="mx-auto max-w-4xl px-5 py-12 sm:px-8 space-y-10">
    <div class="text-center max-w-2xl mx-auto">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Pusat Bantuan</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">Pertanyaan yang Sering Diajukan (FAQ)</h1>
        <p class="mt-2 text-sm text-[#5A4A4F]">Informasi lengkap seputar cara booking, DP pengunci slot, keterlambatan, reschedule, dan standar studio Moudi Beauty.</p>
    </div>

    @php
        $faqs = [
            [
                'q' => 'Bagaimana cara melakukan booking di Moudi Beauty?',
                'a' => 'Daftar atau masuk ke akun Anda terlebih dahulu, lalu buka menu Booking Sekarang. Pilih jenis layanan (Studio Ciracas atau Home Treatment Wedding), pilih menu treatment, pilih tanggal & slot jam WIB yang tersedia, lengkapi data, lalu unggah bukti transfer DP di halaman Cek Status Booking.'
            ],
            [
                'q' => 'Berapa nominal DP pengunci slot dan apakah bisa dikembalikan?',
                'a' => 'DP pengunci slot (booking fee) sebesar ' . BookingHelper::formatRupiah($settings->default_dp_amount ?? 25000) . ' per SLOT (dibayarkan via Transfer Bank atau QRIS). DP akan memotong total tagihan saat pelunasan di studio. Jika cancel di hari-H, DP yang sudah masuk hangus dan tidak bisa dikembalikan.'
            ],
            [
                'q' => 'Apakah layanan Nail Art dan Eyelash bisa di jam yang sama?',
                'a' => 'Ya! Moudi Beauty memiliki 1 tim khusus Nail (ditangani langsung bersama Owner) dan 1 tim khusus Eyelash yang terpisah, sehingga slot jam untuk Nail dan Lashes berjalan paralel.'
            ],
            [
                'q' => 'Bagaimana aturan keterlambatan dan pengajuan Reschedule?',
                'a' => 'Harap datang minimal 10 menit sebelum jam appointment. Keterlambatan lebih dari 15 menit hanya bisa request basic / simple nails, dan maksimal keterlambatan di hari-H adalah 15 menit (lewat dari itu studio berhak membatalkan treatment). Reschedule dapat diajukan maksimal H-1 untuk 1x reschedule.'
            ],
            [
                'q' => 'Apakah tersedia layanan Home Treatment (datang ke rumah/hotel)?',
                'a' => 'Tersedia melalui layanan Home Treatment Wedding. Anda cukup memilih wilayah tujuan pada form booking (biaya perjalanan otomatis dihitung berdasarkan wilayah) dan menandai titik lokasi alamat Anda di peta.'
            ],
            [
                'q' => 'Bagaimana cara memberikan testimoni setelah perawatan?',
                'a' => 'Pelanggan yang telah login dan memiliki riwayat pesanan berstatus Selesai melalui website dapat langsung memilih pesanannya di halaman Testimoni untuk memberikan rating dan ulasan (1 pesanan berlaku untuk 1 ulasan).'
            ],
        ];
    @endphp

    <div id="kebijakan" class="space-y-3">
        @foreach($faqs as $idx => $item)
            <details class="group rounded-3xl border border-[#F2D7E0] bg-white p-6 shadow-sm" {{ $idx === 0 ? 'open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-serif text-lg font-semibold text-[#3B0F1D]">
                    <span>{{ $item['q'] }}</span>
                    <span class="shrink-0 rounded-full bg-[#FCEBF1] px-2.5 py-0.5 text-xs font-bold text-[#B83B6A] transition-transform group-open:rotate-45">+</span>
                </summary>
                <p class="mt-3 text-sm leading-relaxed text-[#5A4A4F]">{{ $item['a'] }}</p>
            </details>
        @endforeach
    </div>

    <div id="tc" class="rounded-3xl border border-[#B83B6A]/35 bg-white p-7 shadow-sm space-y-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Aturan Studio</p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#3B0F1D]">Terms &amp; Conditions (T&amp;C) Moudi Beauty</h2>
        </div>
        <ol class="list-decimal pl-5 space-y-2 text-sm leading-relaxed text-[#5A4A4F]">
            <li>Appointment per slot berlaku untuk <strong>1 orang dengan 1 treatment (tangan/kaki)</strong>.</li>
            <li><strong>WAJIB</strong> untuk melakukan payment booking fee sebesar <strong>{{ BookingHelper::formatRupiah($settings->default_dp_amount ?? 25000) }} per SLOT</strong>.</li>
            <li>Datang tepat waktu, <strong>minimal 10 menit</strong> sebelum jam appointment.</li>
            <li>Keterlambatan lebih dari 15 menit hanya bisa request <strong>basic / simple nails</strong>.</li>
            <li>Maksimal keterlambatan di hari-H <strong>15 menit</strong>. Lewat dari itu kami berhak <strong>CANCEL TREATMENT</strong>.</li>
            <li>Maksimal <strong>reschedule H-1</strong> untuk <strong>1x reschedule</strong>.</li>
            <li>Jika <strong>cancel di hari-H</strong>, DP yang sudah masuk hangus dan tidak bisa dikembalikan.</li>
            <li>Mohon sudah menyiapkan <strong>design + warna</strong> yang diinginkan. Jika request design di luar dari IG kami (<strong>@moudi.beauty</strong>), mohon dikonfirmasi terlebih dahulu via WA/DM.</li>
        </ol>
        <p class="rounded-2xl bg-[#FCEBF1]/70 px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#3B0F1D]">
            Jika sudah booking artinya bersedia mengikuti rules ini. Please be on time, dear!
        </p>
    </div>

    <div class="rounded-3xl border border-[#F2D7E0] bg-[#FDF8F5] p-7 text-center space-y-3">
        <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Masih ada pertanyaan lain?</h2>
        <p class="text-sm text-[#5A4A4F]">Tim Admin Moudi Beauty siap membantu konsultasi desain maupun jadwal Anda.</p>
        <div class="pt-1">
            <a href="{{ $waLink }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-6 py-3 text-xs font-semibold text-white hover:bg-[#9E2D58]">
                Hubungi Admin via WhatsApp &rarr;
            </a>
        </div>
    </div>
</section>
@endsection
