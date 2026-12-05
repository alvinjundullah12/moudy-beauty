@extends('layouts.app')

@section('title', 'Booking Slot Real-Time — Moudi Beauty')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
@php
    use App\Support\BookingHelper;
    $defaultDp = $settings->default_dp_amount ?? 25000;
    $tomorrowIso = \Carbon\Carbon::parse($todayIso)->addDay()->toDateString();
    $dayAfterIso = \Carbon\Carbon::parse($todayIso)->addDays(2)->toDateString();
    $selectedDesignId = (string) old('design_reference_id', $preselectedDesign ?? '');
    $selectedSlot = (string) old('slot_time', $preselectedSlot ?? '');
    $selectedService = old('service_type', $preselectedServiceType);
@endphp

<section class="mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-12">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">Reservasi Online Real-Time</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">Booking Slot Perawatan</h1>
            <p class="mt-2 text-sm text-[#5A4A4F]">Ikuti 4 langkah mudah di bawah ini. Slot langsung terkunci setelah Anda menyelesaikan formulir dan mengunggah bukti DP.</p>
        </div>
        <a href="{{ route('booking.status') }}" class="inline-flex items-center gap-2 self-start rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-xs font-semibold text-[#3B0F1D] hover:border-[#B83B6A] hover:text-[#B83B6A]">
            Sudah Booking? Cek Status / Upload DP &rarr;
        </a>
    </div>

    <!-- Interactive Progress Indicator -->
    <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div id="step-ind-1" class="flex items-center gap-3 rounded-2xl border border-[#B83B6A]/40 bg-white px-4 py-3 text-xs">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#B83B6A] font-bold text-white">1</span>
            <div>
                <p class="font-semibold text-[#3B0F1D]">Jenis Layanan</p>
                <p id="step-sub-1" class="text-[11px] text-[#5A4A4F]">Studio / Home</p>
            </div>
        </div>
        <div id="step-ind-2" class="flex items-center gap-3 rounded-2xl border border-[#F2D7E0] bg-white px-4 py-3 text-xs">
            <span class="step-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FCEBF1] font-bold text-[#B83B6A]">2</span>
            <div>
                <p class="font-semibold text-[#3B0F1D]">Menu Treatment</p>
                <p id="step-sub-2" class="text-[11px] text-[#5A4A4F]">Belum dipilih</p>
            </div>
        </div>
        <div id="step-ind-3" class="flex items-center gap-3 rounded-2xl border border-[#F2D7E0] bg-white px-4 py-3 text-xs">
            <span class="step-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FCEBF1] font-bold text-[#B83B6A]">3</span>
            <div>
                <p class="font-semibold text-[#3B0F1D]">Tanggal &amp; Slot</p>
                <p id="step-sub-3" class="text-[11px] text-[#5A4A4F]">Pilih jam WIB</p>
            </div>
        </div>
        <div id="step-ind-4" class="flex items-center gap-3 rounded-2xl border border-[#F2D7E0] bg-white px-4 py-3 text-xs">
            <span class="step-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FCEBF1] font-bold text-[#B83B6A]">4</span>
            <div>
                <p class="font-semibold text-[#3B0F1D]">Data &amp; Desain</p>
                <p id="step-sub-4" class="text-[11px] text-[#5A4A4F]">Lengkapi kontak</p>
            </div>
        </div>
    </div>

    <form id="booking-form" action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
        @csrf

        <div class="lg:col-span-8 space-y-8">
            <!-- 1. Jenis Layanan -->
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6 space-y-5">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">1. Jenis Layanan &amp; Lokasi</h2>
                    <p class="mt-1 text-xs text-[#5A4A4F]">Pilih lokasi pelaksanaan perawatan Anda dan cek rute Google Maps secara langsung.</p>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @php
                        $serviceOptions = [
                            'studio' => ['label' => 'Studio (Ciracas)', 'desc' => 'Datang ke studio Jl. Masjid Nurul Hidayah No.70J, Klp. Dua Wetan, Ciracas'],
                            'wedding' => ['label' => 'Home Treatment Wedding', 'desc' => 'Artist datang ke rumah / hotel acara'],
                        ];
                    @endphp
                    @foreach($serviceOptions as $val => $info)
                        <label class="cursor-pointer rounded-2xl border p-4 transition-all has-[:checked]:border-[#B83B6A] has-[:checked]:bg-[#FCEBF1]/60 has-[:checked]:shadow-sm border-[#F2D7E0] hover:border-[#B83B6A]/50">
                            <input type="radio" name="service_type" value="{{ $val }}" {{ $selectedService === $val ? 'checked' : '' }} class="sr-only service-type-radio">
                            <p class="text-sm font-semibold text-[#3B0F1D]">{{ $info['label'] }}</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-[#5A4A4F]">{{ $info['desc'] }}</p>
                        </label>
                    @endforeach
                </div>

                <!-- Real-Time Google Maps Studio (when Studio is selected) -->
                @php
                    $studioMapsLink = $settings->maps_url ?? 'https://maps.app.goo.gl/QaJyRyDQgAszUXnM9';
                    $studioAddress = $settings->address ?? 'Jl. Masjid Nurul Hidayah No.70J, RT.11/RW.12, Klp. Dua Wetan, Kec. Ciracas, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13730, Indonesia';
                    $studioEmbedUrl = str_contains($studioMapsLink, 'output=embed')
                        ? $studioMapsLink
                        : 'https://www.google.com/maps?q=' . urlencode('Moudi Beauty, ' . $studioAddress) . '&z=17&output=embed';
                @endphp
                <div id="studio-maps-card" class="rounded-2xl border border-[#F2D7E0] bg-[#FDF8F5] p-4 space-y-4 {{ $selectedService === 'studio' ? '' : 'hidden' }}">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ asset('images/hero-studio.jpg') }}" alt="Moudi Beauty Nail Art & Eyelash Studio"
                                 class="h-16 w-20 shrink-0 rounded-xl border border-[#F2D7E0] object-cover shadow-sm">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">Moudi Beauty Studio</p>
                                    <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-[#3B0F1D] border border-[#F2D7E0]">&#9733; 5.0 · Nail &amp; Lash</span>
                                </div>
                                <p class="text-xs font-medium text-[#3B0F1D] mt-1 leading-relaxed">{{ $studioAddress }}</p>
                            </div>
                        </div>
                        <a href="{{ $studioMapsLink }}" target="_blank" rel="noopener"
                           class="shrink-0 inline-flex items-center justify-center gap-1.5 rounded-full bg-[#B83B6A] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#9E2D58]">
                            Buka Rute Google Maps &rarr;
                        </a>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-[#F2D7E0] h-64 bg-white shadow-inner">
                        <iframe src="{{ $studioEmbedUrl }}" class="h-full w-full border-0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <p class="text-[11px] text-[#5A4A4F]">Geser &amp; zoom peta di atas untuk melihat area sekitar studio, atau klik <strong>Buka Rute Google Maps</strong> untuk navigasi langsung.</p>
                </div>

                <!-- Customer Location & Travel Fee (Gojek-style Pin Map, when Home Treatment / Nail Tour is selected) -->
                <div id="home-location-card" class="rounded-2xl border border-[#B83B6A]/30 bg-[#FCEBF1]/30 p-5 space-y-4 {{ in_array($selectedService, ['wedding', 'nail_tour']) ? '' : 'hidden' }}">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">Titik Lokasi Pelanggan &amp; Biaya Perjalanan</p>
                            <p class="text-xs text-[#5A4A4F] mt-0.5">Cari alamat, geser/klik pin di peta seperti Gojek, atau gunakan GPS Anda.</p>
                        </div>
                        <button type="button" onclick="useCurrentGps()" class="inline-flex items-center gap-1.5 rounded-full bg-white border border-[#B83B6A]/40 px-3.5 py-1.5 text-xs font-semibold text-[#B83B6A] shadow-sm hover:bg-[#FCEBF1]">
                            <span>&#128205;</span> Gunakan Lokasi Saya (GPS)
                        </button>
                    </div>

                    <!-- Search Bar with Autocomplete -->
                    <div class="relative">
                        <label class="block text-xs font-semibold text-[#3B0F1D]">Cari Alamat / Nama Hotel / Perumahan</label>
                        <div class="mt-1 flex gap-2">
                            <input type="text" id="map-search-input" placeholder="Ketik nama jalan, hotel, atau perumahan (min. 3 huruf)..."
                                   class="flex-1 rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
                            <button type="button" onclick="searchAddressSuggestions()"
                                    class="shrink-0 rounded-xl bg-[#3B0F1D] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5A1E30]">
                                Cari Titik
                            </button>
                        </div>
                        <div id="map-search-results" class="hidden absolute left-0 right-0 z-[1000] mt-1 max-h-52 overflow-y-auto rounded-2xl border border-[#F2D7E0] bg-white shadow-xl divide-y divide-[#F2D7E0]/60 text-xs"></div>
                    </div>

                    <!-- Interactive Google Maps Pin-Drop (Gojek-style) -->
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-[#3B0F1D]">Titik Pin Lokasi di Peta (Klik atau Geser Pin Merah)</span>
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="toggleGoogleLayer()" id="gmap-layer-btn" class="rounded-full border border-[#F2D7E0] bg-white px-3 py-1 text-[11px] font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                                    Mode Satelit
                                </button>
                                <a id="customer-gmaps-link" href="https://www.google.com/maps?q=-6.3422,106.8835" target="_blank" rel="noopener"
                                   class="font-semibold text-[#B83B6A] hover:underline">
                                    Buka di Google Maps &rarr;
                                </a>
                            </div>
                        </div>
                        <div class="relative overflow-hidden rounded-2xl border border-[#F2D7E0] bg-white shadow-inner">
                            <div id="home-google-pin-map" class="h-72 w-full z-10"></div>
                            <div id="distance-badge" class="hidden absolute bottom-3 left-3 z-[500] rounded-full bg-[#3B0F1D]/90 px-3.5 py-1.5 text-[11px] font-semibold text-white shadow-md backdrop-blur-sm">
                                Jarak dari Studio: <span id="distance-km-text">0</span> km
                            </div>
                        </div>
                    </div>
                    <p class="text-[11px] text-[#5A4A4F]">Klik langsung pada peta atau geser pin merah ke titik rumah/hotel Anda. Alamat lengkap &amp; wilayah ongkos jalan akan terisi otomatis.</p>

                    <!-- Structured Address Details (like Gojek) -->
                    <div class="space-y-3 pt-1">
                        <div>
                            <label class="block text-xs font-semibold text-[#3B0F1D]">Wilayah Tujuan &amp; Ongkos Jalan <span class="text-[#B83B6A]">*</span></label>
                            <select id="travel_area" name="travel_area" class="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
                                <option value="">— Pilih Wilayah Tujuan —</option>
                                @foreach(BookingHelper::TRAVEL_ZONES as $zoneKey => $zone)
                                    <option value="{{ $zoneKey }}" data-fee="{{ $zone['fee'] }}" {{ old('travel_area') === $zoneKey ? 'selected' : '' }}>
                                        {{ $zone['label'] }} (+{{ BookingHelper::formatRupiah($zone['fee']) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#3B0F1D]">Alamat Lengkap (Jalan, Nomor, RT/RW, Kelurahan, Kota) <span class="text-[#B83B6A]">*</span></label>
                            <textarea id="event_location_street" rows="2" placeholder="Contoh: Jl. Kemang Raya No. 12, Bangka, Mampang Prapatan, Jakarta Selatan"
                                      class="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">{{ old('event_location') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#3B0F1D]">Patokan / Detail Tambahan (Opsional)</label>
                            <input type="text" id="event_location_landmark" placeholder="Contoh: Rumah pagar putih sebelah minimarket / Lantai 5 Kamar 502"
                                   class="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
                        </div>

                        <!-- Hidden combined field submitted to backend -->
                        <input type="hidden" id="event_location" name="event_location" value="{{ old('event_location') }}">
                    </div>
                </div>
            </div>

            <!-- 2. Pilih Treatment -->
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">2. Pilih Menu Treatment</h2>
                        <p class="mt-0.5 text-xs text-[#5A4A4F]">Anda dapat memilih lebih dari satu treatment sekaligus.</p>
                    </div>
                    <input type="text" id="treatment-search" placeholder="Cari treatment..."
                           class="w-full sm:w-52 rounded-full border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-1.5 text-xs focus:border-[#B83B6A] focus:outline-none">
                </div>

                <!-- Category Filter Pills -->
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach(['all' => 'Semua', 'nails' => 'Nails', 'lashes' => 'Lashes', 'additional' => 'Additional', 'wedding' => 'Wedding'] as $catKey => $catLabel)
                        <button type="button" data-cat="{{ $catKey }}"
                                class="cat-filter-btn rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $catKey === 'all' ? 'bg-[#B83B6A] text-white' : 'border border-[#F2D7E0] bg-white text-[#3B0F1D] hover:bg-[#FCEBF1]' }}">
                            {{ $catLabel }}
                        </button>
                    @endforeach
                </div>

                <div id="treatments-grid" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($treatments as $trt)
                        @php
                            $isChecked = in_array($trt->id, (array) old('treatment_ids', $preselectedTreatment ? [$preselectedTreatment] : []));
                        @endphp
                        <label data-category="{{ $trt->category }}" data-name="{{ strtolower($trt->name . ' ' . $trt->short_description) }}"
                               class="treatment-card flex cursor-pointer items-start gap-3 rounded-2xl border border-[#F2D7E0] p-3.5 transition-all hover:border-[#B83B6A]/50 has-[:checked]:border-[#B83B6A] has-[:checked]:bg-[#FCEBF1]/50">
                            <input type="checkbox" name="treatment_ids[]" value="{{ $trt->id }}"
                                   data-name="{{ $trt->name }}"
                                   data-category="{{ $trt->category }}"
                                   data-price="{{ $trt->price }}"
                                   data-duration="{{ $trt->duration_minutes }}"
                                   {{ $isChecked ? 'checked' : '' }}
                                   class="mt-1 h-4 w-4 accent-[#B83B6A] treatment-checkbox">
                            <img src="{{ asset(ltrim($trt->image_url, '/')) }}" alt="{{ $trt->name }}" class="h-12 w-12 shrink-0 rounded-xl object-cover bg-[#FCEBF1]">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full bg-[#FCEBF1] px-2 py-0.5 text-[10px] font-semibold text-[#B83B6A]">{{ BookingHelper::getCategoryLabel($trt->category) }}</span>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-[#3B0F1D] leading-snug">{{ $trt->name }}</p>
                                <p class="text-xs text-[#B83B6A] font-semibold mt-0.5">{{ BookingHelper::formatRupiah($trt->price) }} · {{ $trt->duration_minutes }} mnt</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 3. Tanggal & Slot Jam -->
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
                <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">3. Pilih Tanggal &amp; Slot Jam (WIB)</h2>

                <!-- Quick Date Shortcuts -->
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" data-quick-date="{{ $todayIso }}" class="quick-date-btn rounded-full border border-[#F2D7E0] px-3.5 py-1.5 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                        Hari Ini ({{ BookingHelper::formatDateId($todayIso) }})
                    </button>
                    <button type="button" data-quick-date="{{ $tomorrowIso }}" class="quick-date-btn rounded-full border border-[#F2D7E0] px-3.5 py-1.5 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                        Besok ({{ BookingHelper::formatDateId($tomorrowIso) }})
                    </button>
                    <button type="button" data-quick-date="{{ $dayAfterIso }}" class="quick-date-btn rounded-full border border-[#F2D7E0] px-3.5 py-1.5 text-xs font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                        Lusa ({{ BookingHelper::formatDateId($dayAfterIso) }})
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Tanggal Booking</label>
                        <input type="date" id="booking_date" name="booking_date" min="{{ $todayIso }}" value="{{ old('booking_date', $selectedDate) }}"
                               class="mt-1.5 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Jumlah Tamu / Orang</label>
                        <input type="number" id="guest_count" name="guest_count" min="1" max="15" value="{{ old('guest_count', 1) }}"
                               class="mt-1.5 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
                    </div>
                </div>

                <div class="mt-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">5 Slot Harian (<span id="slot-date-label">{{ BookingHelper::formatDateId(old('booking_date', $selectedDate)) }}</span>)</p>
                        <div class="flex items-center gap-2">
                            <span id="slot-team-badge" class="rounded-full bg-[#FCEBF1] px-3 py-0.5 text-[11px] font-semibold text-[#B83B6A]">Semua Tim (Nail &amp; Lashes)</span>
                            <span id="slots-loading" class="hidden text-xs font-medium text-[#B83B6A]">Memuat slot...</span>
                        </div>
                    </div>
                    <div id="slots-container" class="mt-2.5 grid grid-cols-2 gap-3 sm:grid-cols-5">
                        @foreach($slots as $s)
                            @php
                                $avail = $s['status'] === 'available';
                                $statusLabel = match($s['status']) {
                                    'available' => 'Tersedia',
                                    'booked' => 'Terisi',
                                    'passed' => 'Lewat',
                                    default => 'Tutup',
                                };
                            @endphp
                            <label class="rounded-2xl border p-3 text-center transition-all {{ $avail ? 'cursor-pointer border-[#F2D7E0] hover:border-[#B83B6A] has-[:checked]:border-[#B83B6A] has-[:checked]:bg-[#B83B6A] has-[:checked]:text-white' : 'cursor-not-allowed border-gray-200 bg-gray-100 text-gray-400' }}">
                                <input type="radio" name="slot_time" value="{{ $s['slot_time'] }}" {{ !$avail ? 'disabled' : '' }} {{ ($avail && $selectedSlot === $s['slot_time']) ? 'checked' : '' }} class="sr-only slot-radio">
                                <p class="text-sm font-bold">{{ $s['slot_time'] }}</p>
                                <p class="text-[11px] mt-0.5">{{ $statusLabel }}</p>
                            </label>
                        @endforeach
                    </div>
                    <p id="no-slots-msg" class="hidden mt-3 rounded-xl bg-amber-50 px-4 py-2.5 text-xs text-amber-800">
                        Semua slot pada tanggal ini sudah penuh atau terlewat. Silakan pilih tanggal lain di atas.
                    </p>
                </div>
            </div>

            <!-- 4. Referensi Desain & Data Pelanggan -->
            <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6 space-y-5">
                <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">4. Data Pelanggan &amp; Referensi Desain</h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-[#5A4A4F]">Nama Lengkap *</label>
                        <input type="text" id="customer_name" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Nama Anda"
                               class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#5A4A4F]">Nomor WhatsApp *</label>
                        <input type="text" id="customer_phone" name="customer_phone" required value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" placeholder="0812-xxxx-xxxx"
                               class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">
                    </div>
                </div>

                <!-- Visual Design Reference Picker -->
                <div>
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-[#5A4A4F]">Pilih Referensi Desain Katalog (Opsional)</label>
                        <button type="button" id="clear-design-btn" class="text-xs font-semibold text-[#B83B6A] hover:underline {{ $selectedDesignId ? '' : 'hidden' }}">
                            Hapus Pilihan Desain
                        </button>
                    </div>
                    <input type="hidden" name="design_reference_id" id="design_reference_id" value="{{ $selectedDesignId }}">
                    <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-4 max-h-64 overflow-y-auto pr-1">
                        @foreach($designs as $dsn)
                            <button type="button" data-design-id="{{ $dsn->id }}" data-design-title="{{ $dsn->title }}"
                                    class="design-pick-btn group flex flex-col overflow-hidden rounded-2xl border text-left transition-all {{ $selectedDesignId === (string) $dsn->id ? 'border-[#B83B6A] ring-2 ring-[#B83B6A]/30 bg-[#FCEBF1]/40' : 'border-[#F2D7E0] bg-white hover:border-[#B83B6A]/50' }}">
                                <img src="{{ asset(ltrim($dsn->image_url, '/')) }}" alt="{{ $dsn->title }}" class="aspect-[4/3] w-full object-cover bg-[#FCEBF1]">
                                <div class="p-2">
                                    <p class="truncate text-xs font-semibold text-[#3B0F1D]">{{ $dsn->title }}</p>
                                    <p class="text-[10px] text-[#B83B6A]">{{ BookingHelper::getStyleLabel($dsn->style) }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Custom Inspiration Photo with Preview -->
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Atau Upload Foto Inspirasi Custom (Opsional, maks 4MB)</label>
                    <div class="mt-1.5 flex flex-wrap items-center gap-4">
                        <input type="file" id="custom_design_file" name="custom_design_file" accept="image/*"
                               class="flex-1 rounded-xl border border-[#F2D7E0] px-3 py-2 text-xs">
                        <div id="custom-preview-wrap" class="hidden items-center gap-3">
                            <img id="custom-preview-img" src="#" alt="Preview inspirasi" class="h-16 w-16 rounded-xl border border-[#F2D7E0] object-cover">
                            <button type="button" id="clear-custom-file" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Catatan Tambahan</label>
                    <textarea name="notes" rows="2" placeholder="Misal: alergi lem sensitif, bentuk kuku almond, warna nude..."
                              class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm focus:border-[#B83B6A] focus:outline-none">{{ old('notes') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Kanal Pengingat Jadwal</label>
                    <div class="mt-2 flex gap-4 text-sm">
                        <label class="inline-flex items-center gap-2 cursor-pointer"><input type="radio" name="reminder_channel" value="whatsapp" {{ old('reminder_channel', 'whatsapp') === 'whatsapp' ? 'checked' : '' }} class="accent-[#B83B6A]"> WhatsApp</label>
                        <label class="inline-flex items-center gap-2 cursor-pointer"><input type="radio" name="reminder_channel" value="email" {{ old('reminder_channel') === 'email' ? 'checked' : '' }} class="accent-[#B83B6A]"> Email</label>
                    </div>
                </div>
            </div>

            <!-- 5. T&C / Rules Moudi Beauty -->
            <div class="rounded-3xl border border-[#B83B6A]/35 bg-[#FDF8F5] p-6 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">T&amp;C / Rules Moudi Beauty</h2>
                    <span class="rounded-full bg-[#FCEBF1] px-3 py-0.5 text-[11px] font-semibold text-[#B83B6A]">Wajib Dibaca</span>
                </div>
                <ol class="list-decimal pl-5 space-y-1.5 text-xs leading-relaxed text-[#5A4A4F]">
                    <li>Appointment per slot berlaku untuk <strong>1 orang dengan 1 treatment (tangan/kaki)</strong>.</li>
                    <li><strong>WAJIB</strong> melakukan payment booking fee (DP) sebesar <strong>{{ BookingHelper::formatRupiah($defaultDp) }} per SLOT</strong>.</li>
                    <li>Datang tepat waktu, <strong>minimal 10 menit</strong> sebelum jam appointment.</li>
                    <li>Keterlambatan lebih dari 15 menit hanya bisa request <strong>basic / simple nails</strong>.</li>
                    <li>Maksimal keterlambatan di hari-H <strong>15 menit</strong>. Lewat dari itu kami berhak <strong>CANCEL TREATMENT</strong>.</li>
                    <li>Maksimal <strong>reschedule H-1</strong> untuk <strong>1x reschedule</strong>.</li>
                    <li>Jika <strong>cancel di hari-H</strong>, DP yang sudah masuk hangus dan tidak bisa dikembalikan.</li>
                    <li>Mohon sudah menyiapkan <strong>design + warna</strong> yang diinginkan. Jika request design di luar IG kami, mohon konfirmasi terlebih dahulu via WA/DM.</li>
                </ol>
                <p class="pt-1 text-xs font-bold uppercase tracking-wider text-[#B83B6A]">
                    Jika sudah booking artinya bersedia mengikuti rules ini.
                </p>
            </div>
        </div>

        <!-- Summary Sidebar -->
        <div class="lg:col-span-4">
            <div class="sticky top-24 rounded-3xl border border-[#F2D7E0] bg-white p-6 shadow-sm space-y-5">
                <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Ringkasan Reservasi</h2>

                <div class="rounded-2xl bg-[#FDF8F5] p-3.5 text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-[#5A4A4F]">Layanan:</span>
                        <span id="summary-service" class="font-semibold text-[#3B0F1D]">Studio (Ciracas)</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#5A4A4F]">Jadwal:</span>
                        <span id="summary-schedule" class="font-semibold text-[#3B0F1D]">Pilih slot jam</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#5A4A4F]">Jumlah Tamu:</span>
                        <span id="summary-guests" class="font-semibold text-[#3B0F1D]">1 orang</span>
                    </div>
                </div>

                <!-- Selected Treatments List -->
                <div class="border-b border-[#F2D7E0] pb-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F] mb-2">Treatment Dipilih</p>
                    <ul id="summary-items" class="space-y-1.5 text-xs text-[#3B0F1D]">
                        <li class="text-[#5A4A4F] italic">Belum ada treatment dipilih</li>
                    </ul>
                </div>

                <div class="space-y-2 text-sm border-b border-[#F2D7E0] pb-4">
                    <div class="flex justify-between">
                        <span class="text-[#5A4A4F]">Estimasi Durasi</span>
                        <span id="summary-duration" class="font-semibold text-[#3B0F1D]">0 menit</span>
                    </div>
                    <div id="summary-travel-row" class="hidden flex justify-between">
                        <span class="text-[#5A4A4F]">Biaya Perjalanan</span>
                        <span id="summary-travel" class="font-semibold text-[#3B0F1D]">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#5A4A4F]">Total Biaya</span>
                        <span id="summary-total" class="font-bold text-[#3B0F1D]">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-[#B83B6A]">
                        <span>DP Pengunci Slot</span>
                        <span id="summary-dp" class="font-bold">{{ BookingHelper::formatRupiah($defaultDp) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#5A4A4F]">Sisa Pelunasan di Studio</span>
                        <span id="summary-remaining" class="font-semibold text-[#3B0F1D]">Rp 0</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#FDF8F5] p-4 text-xs leading-relaxed text-[#5A4A4F]">
                    <p class="font-semibold text-[#3B0F1D]">Rekening Transfer DP:</p>
                    <div class="mt-1 flex items-center justify-between gap-2">
                        <span>{{ $settings->bank_name ?? 'Bank BCA' }} · <strong id="bank-acc-text">{{ $settings->bank_account ?? '5475-8821-90' }}</strong></span>
                        <button type="button" onclick="copyText('{{ $settings->bank_account ?? '5475-8821-90' }}', this)" class="rounded-full bg-white border border-[#F2D7E0] px-2.5 py-0.5 text-[11px] font-semibold text-[#B83B6A] hover:bg-[#FCEBF1]">
                            Salin
                        </button>
                    </div>
                    <p class="mt-0.5">a.n. {{ $settings->bank_holder ?? 'Ayunda Putri (Moudi Beauty)' }}</p>
                </div>

                <label class="flex items-start gap-2.5 rounded-2xl border border-[#F2D7E0] bg-[#FDF8F5] p-3 text-xs text-[#3B0F1D] cursor-pointer">
                    <input type="checkbox" name="agree_tc" value="1" required {{ old('agree_tc') ? 'checked' : '' }} class="mt-0.5 h-4 w-4 shrink-0 accent-[#B83B6A]">
                    <span>Saya telah membaca dan bersedia mengikuti <strong>T&amp;C / Rules Moudi Beauty</strong>.</span>
                </label>

                <button type="submit" class="w-full rounded-full bg-[#B83B6A] py-3.5 text-sm font-semibold text-white shadow-md hover:bg-[#9E2D58] transition-colors">
                    Buat Booking Sekarang &rarr;
                </button>
                <p class="text-center text-[11px] text-[#5A4A4F]">Setelah klik, Anda akan diarahkan ke halaman upload bukti transfer DP.</p>
            </div>
        </div>
    </form>
</section>

<script>
function copyText(text, btn) {
    navigator.clipboard?.writeText(text).then(() => {
        const orig = btn.textContent;
        btn.textContent = 'Tersalin!';
        setTimeout(() => { btn.textContent = orig; }, 1500);
    });
}

const STUDIO_LAT = -6.3422;
const STUDIO_LNG = 106.8835;
let homeMap = null;
let homeMarker = null;
let googleRoadLayer = null;
let googleSatLayer = null;
let isSatMode = false;
let selectedCoordsText = '';

function haversineKm(lat1, lon1, lat2, lon2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function syncEventLocationValue() {
    const street = (document.getElementById('event_location_street')?.value || '').trim();
    const landmark = (document.getElementById('event_location_landmark')?.value || '').trim();
    const hidden = document.getElementById('event_location');
    if (!hidden) return;
    let combined = street;
    if (landmark) combined += (combined ? ' · Patokan: ' : '') + landmark;
    if (selectedCoordsText) combined += (combined ? ' ' : '') + selectedCoordsText;
    hidden.value = combined;
}

function autoMatchTravelZone(displayText) {
    const sel = document.getElementById('travel_area');
    if (!sel || !displayText) return;
    const lower = displayText.toLowerCase();
    let matched = '';
    if (lower.includes('jakarta timur') || lower.includes('ciracas') || lower.includes('cibubur')) matched = 'jakarta_timur';
    else if (lower.includes('jakarta selatan') || lower.includes('jakarta pusat')) matched = 'jakarta_selatan_pusat';
    else if (lower.includes('jakarta barat') || lower.includes('jakarta utara')) matched = 'jakarta_barat_utara';
    else if (lower.includes('depok') || lower.includes('bekasi') || lower.includes('cileungsi')) matched = 'depok_bekasi';
    else if (lower.includes('bogor') || lower.includes('tangerang')) matched = 'bogor_tangerang';
    if (matched) {
        sel.value = matched;
        sel.dispatchEvent(new Event('change'));
    }
}

function initHomeGooglePinMap() {
    const el = document.getElementById('home-google-pin-map');
    if (!el || typeof L === 'undefined') return;
    if (homeMap) {
        setTimeout(() => homeMap.invalidateSize(), 150);
        return;
    }
    homeMap = L.map('home-google-pin-map').setView([STUDIO_LAT, STUDIO_LNG], 13);

    googleRoadLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        attribution: '&copy; Google Maps'
    }).addTo(homeMap);

    googleSatLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        attribution: '&copy; Google Satellite'
    });

    homeMarker = L.marker([STUDIO_LAT, STUDIO_LNG], { draggable: true }).addTo(homeMap);
    homeMarker.on('dragend', () => {
        const pos = homeMarker.getLatLng();
        setPinLocation(pos.lat, pos.lng);
    });
    homeMap.on('click', (e) => {
        setPinLocation(e.latlng.lat, e.latlng.lng);
    });
}

function toggleGoogleLayer() {
    if (!homeMap || !googleRoadLayer || !googleSatLayer) return;
    const btn = document.getElementById('gmap-layer-btn');
    if (isSatMode) {
        homeMap.removeLayer(googleSatLayer);
        googleRoadLayer.addTo(homeMap);
        if (btn) btn.textContent = 'Mode Satelit';
    } else {
        homeMap.removeLayer(googleRoadLayer);
        googleSatLayer.addTo(homeMap);
        if (btn) btn.textContent = 'Mode Peta';
    }
    isSatMode = !isSatMode;
}

async function setPinLocation(lat, lng, customLabel = null) {
    initHomeGooglePinMap();
    if (!homeMap || !homeMarker) return;
    homeMarker.setLatLng([lat, lng]);
    homeMap.setView([lat, lng], 16);

    const km = (haversineKm(STUDIO_LAT, STUDIO_LNG, lat, lng) * 1.3).toFixed(1);
    const badge = document.getElementById('distance-badge');
    const kmText = document.getElementById('distance-km-text');
    if (badge && kmText) {
        kmText.textContent = km;
        badge.classList.remove('hidden');
    }
    const link = document.getElementById('customer-gmaps-link');
    if (link) {
        link.href = `https://www.google.com/maps?q=${lat.toFixed(6)},${lng.toFixed(6)}`;
    }
    selectedCoordsText = `(Pin: ${lat.toFixed(5)}, ${lng.toFixed(5)} · ±${km} km)`;

    if (customLabel) {
        const streetInput = document.getElementById('event_location_street');
        if (streetInput) streetInput.value = customLabel;
        autoMatchTravelZone(customLabel);
        syncEventLocationValue();
        return;
    }

    try {
        const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=id`);
        const data = await res.json();
        if (data?.display_name) {
            const streetInput = document.getElementById('event_location_street');
            if (streetInput) streetInput.value = data.display_name;
            autoMatchTravelZone(data.display_name);
        }
    } catch (e) {
        console.error(e);
    }
    syncEventLocationValue();
}

async function searchAddressSuggestions() {
    const q = (document.getElementById('map-search-input')?.value || '').trim();
    const box = document.getElementById('map-search-results');
    if (!box || q.length < 3) return;
    box.innerHTML = '<div class="px-4 py-3 text-[#5A4A4F]">Mencari alamat...</div>';
    box.classList.remove('hidden');
    try {
        const res = await fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&countrycodes=id&limit=5&q=${encodeURIComponent(q)}&accept-language=id`);
        const items = await res.json();
        if (!items.length) {
            box.innerHTML = '<div class="px-4 py-3 text-[#5A4A4F]">Lokasi tidak ditemukan. Silakan klik atau geser pin merah langsung di peta.</div>';
            return;
        }
        box.innerHTML = items.map(it => `
            <button type="button" onclick='selectSearchLocation(${it.lat}, ${it.lon}, ${JSON.stringify(it.display_name)})'
                    class="block w-full px-4 py-2.5 text-left hover:bg-[#FCEBF1]/60 text-[#3B0F1D]">
                ${it.display_name}
            </button>
        `).join('');
    } catch (e) {
        box.innerHTML = '<div class="px-4 py-3 text-rose-700">Gagal mencari lokasi. Silakan geser pin langsung di peta.</div>';
    }
}

function selectSearchLocation(lat, lng, label) {
    document.getElementById('map-search-results')?.classList.add('hidden');
    document.getElementById('map-search-input').value = label;
    setPinLocation(parseFloat(lat), parseFloat(lng), label);
}

function useCurrentGps() {
    if (!navigator.geolocation) {
        alert('Browser Anda tidak mendukung deteksi lokasi GPS.');
        return;
    }
    navigator.geolocation.getCurrentPosition((pos) => {
        setPinLocation(pos.coords.latitude, pos.coords.longitude);
    }, () => {
        alert('Izin lokasi ditolak. Silakan klik atau geser pin langsung di peta.');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const defaultDp = {{ (int) $defaultDp }};
    const serviceLabels = { studio: 'Studio (Ciracas)', wedding: 'Home Treatment Wedding', nail_tour: 'Program Nail Tour' };

    const serviceRadios = document.querySelectorAll('.service-type-radio');
    const studioMapsCard = document.getElementById('studio-maps-card');
    const homeLocationCard = document.getElementById('home-location-card');
    const travelAreaSelect = document.getElementById('travel_area');
    const eventLocationStreet = document.getElementById('event_location_street');
    const eventLocationLandmark = document.getElementById('event_location_landmark');
    const eventLocationInput = document.getElementById('event_location');
    const summaryTravelRow = document.getElementById('summary-travel-row');
    const summaryTravel = document.getElementById('summary-travel');

    const checkboxes = document.querySelectorAll('.treatment-checkbox');
    const treatmentCards = document.querySelectorAll('.treatment-card');
    const catBtns = document.querySelectorAll('.cat-filter-btn');
    const treatmentSearch = document.getElementById('treatment-search');

    const guestInput = document.getElementById('guest_count');
    const dateInput = document.getElementById('booking_date');
    const slotsContainer = document.getElementById('slots-container');
    const slotDateLabel = document.getElementById('slot-date-label');
    const slotTeamBadge = document.getElementById('slot-team-badge');
    const slotsLoading = document.getElementById('slots-loading');
    const noSlotsMsg = document.getElementById('no-slots-msg');

    const nameInput = document.getElementById('customer_name');
    const phoneInput = document.getElementById('customer_phone');

    const designInput = document.getElementById('design_reference_id');
    const designBtns = document.querySelectorAll('.design-pick-btn');
    const clearDesignBtn = document.getElementById('clear-design-btn');

    const customFile = document.getElementById('custom_design_file');
    const customPreviewWrap = document.getElementById('custom-preview-wrap');
    const customPreviewImg = document.getElementById('custom-preview-img');
    const clearCustomBtn = document.getElementById('clear-custom-file');

    let activeCategory = 'all';

    function formatRp(num) {
        return 'Rp ' + Math.max(0, Math.round(num)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function updateServiceUI() {
        const selected = document.querySelector('.service-type-radio:checked')?.value || 'studio';
        document.getElementById('summary-service').textContent = serviceLabels[selected] || selected;
        document.getElementById('step-sub-1').textContent = serviceLabels[selected] || selected;
        const isHome = selected === 'wedding' || selected === 'nail_tour';
        if (studioMapsCard) studioMapsCard.classList.toggle('hidden', isHome);
        if (homeLocationCard) homeLocationCard.classList.toggle('hidden', !isHome);
        if (isHome) {
            eventLocationStreet?.setAttribute('required', 'required');
            travelAreaSelect?.setAttribute('required', 'required');
            initHomeGooglePinMap();
        } else {
            eventLocationStreet?.removeAttribute('required');
            travelAreaSelect?.removeAttribute('required');
        }
        syncEventLocationValue();
        recalc();
    }

    function filterTreatments() {
        const q = (treatmentSearch.value || '').trim().toLowerCase();
        treatmentCards.forEach(card => {
            const catOk = activeCategory === 'all' || card.dataset.category === activeCategory;
            const searchOk = q === '' || card.dataset.name.includes(q);
            card.classList.toggle('hidden', !(catOk && searchOk));
        });
    }

    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.cat;
            catBtns.forEach(b => {
                const isActive = b === btn;
                b.className = isActive
                    ? 'cat-filter-btn rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors bg-[#B83B6A] text-white'
                    : 'cat-filter-btn rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors border border-[#F2D7E0] bg-white text-[#3B0F1D] hover:bg-[#FCEBF1]';
            });
            filterTreatments();
        });
    });
    treatmentSearch.addEventListener('input', filterTreatments);

    function updateStepIndicators(selectedCount, slotVal) {
        const s2 = document.getElementById('step-ind-2');
        const s3 = document.getElementById('step-ind-3');
        const s4 = document.getElementById('step-ind-4');

        document.getElementById('step-sub-2').textContent = selectedCount > 0 ? `${selectedCount} treatment dipilih` : 'Belum dipilih';
        s2.classList.toggle('border-[#B83B6A]/40', selectedCount > 0);
        s2.classList.toggle('border-[#F2D7E0]', selectedCount === 0);

        document.getElementById('step-sub-3').textContent = slotVal ? `${dateInput.value} · ${slotVal} WIB` : 'Pilih jam WIB';
        s3.classList.toggle('border-[#B83B6A]/40', !!slotVal);
        s3.classList.toggle('border-[#F2D7E0]', !slotVal);

        const contactOk = nameInput.value.trim().length > 1 && phoneInput.value.trim().length >= 8;
        document.getElementById('step-sub-4').textContent = contactOk ? nameInput.value.trim() : 'Lengkapi kontak';
        s4.classList.toggle('border-[#B83B6A]/40', contactOk);
        s4.classList.toggle('border-[#F2D7E0]', !contactOk);
    }

    function recalc() {
        const guests = Math.max(1, Math.min(15, parseInt(guestInput.value || '1', 10)));
        document.getElementById('summary-guests').textContent = `${guests} orang`;

        let total = 0;
        let duration = 0;
        const itemsHtml = [];
        let selectedCount = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                selectedCount++;
                const unitPrice = parseInt(cb.dataset.price || '0', 10);
                const sub = unitPrice * guests;
                total += sub;
                duration += parseInt(cb.dataset.duration || '0', 10);
                itemsHtml.push(`<li class="flex justify-between gap-2"><span class="truncate">${cb.dataset.name} (×${guests})</span><span class="shrink-0 font-semibold">${formatRp(sub)}</span></li>`);
            }
        });

        document.getElementById('summary-items').innerHTML = itemsHtml.length
            ? itemsHtml.join('')
            : '<li class="text-[#5A4A4F] italic">Belum ada treatment dipilih</li>';

        const selectedService = document.querySelector('.service-type-radio:checked')?.value || 'studio';
        const isHome = selectedService === 'wedding' || selectedService === 'nail_tour';
        const selectedZoneOpt = travelAreaSelect?.options[travelAreaSelect.selectedIndex];
        const travelFee = isHome && selectedZoneOpt ? parseInt(selectedZoneOpt.dataset.fee || '0', 10) : 0;

        if (summaryTravelRow && summaryTravel) {
            summaryTravelRow.classList.toggle('hidden', !(isHome && travelFee > 0));
            summaryTravel.textContent = formatRp(travelFee);
        }

        const grandTotal = total + travelFee;
        const dp = grandTotal > 0 ? Math.min(grandTotal, defaultDp) : defaultDp;
        const remaining = Math.max(0, grandTotal - dp);
        document.getElementById('summary-duration').textContent = duration + ' menit';
        document.getElementById('summary-total').textContent = formatRp(grandTotal);
        document.getElementById('summary-dp').textContent = formatRp(dp);
        document.getElementById('summary-remaining').textContent = formatRp(remaining);

        const checkedSlot = document.querySelector('input[name="slot_time"]:checked')?.value || '';
        document.getElementById('summary-schedule').textContent = checkedSlot
            ? `${slotDateLabel.textContent} · ${checkedSlot} WIB`
            : 'Pilih slot jam';

        updateStepIndicators(selectedCount, checkedSlot);
    }

    serviceRadios.forEach(r => r.addEventListener('change', updateServiceUI));
    travelAreaSelect?.addEventListener('change', recalc);
    eventLocationStreet?.addEventListener('input', syncEventLocationValue);
    eventLocationLandmark?.addEventListener('input', syncEventLocationValue);

    let searchDebounce = null;
    document.getElementById('map-search-input')?.addEventListener('input', () => {
        clearTimeout(searchDebounce);
        searchDebounce = setTimeout(searchAddressSuggestions, 500);
    });
    checkboxes.forEach(cb => cb.addEventListener('change', () => {
        recalc();
        loadSlotsForDate(dateInput.value);
    }));
    guestInput.addEventListener('input', recalc);
    nameInput.addEventListener('input', recalc);
    phoneInput.addEventListener('input', recalc);

    slotsContainer.addEventListener('change', (e) => {
        if (e.target.name === 'slot_time') recalc();
    });

    function getSelectedTrack() {
        let hasNail = false;
        let hasLashes = false;
        checkboxes.forEach(cb => {
            if (cb.checked) {
                if (cb.dataset.category === 'lashes') {
                    hasLashes = true;
                } else {
                    hasNail = true;
                }
            }
        });
        if (hasNail && hasLashes) return 'both';
        if (hasLashes) return 'lashes';
        if (hasNail) return 'nail';
        return 'all';
    }

    function updateTeamBadge(track) {
        const labels = {
            all: 'Semua Tim (Nail & Lashes)',
            nail: 'Tim Nail',
            lashes: 'Tim Eyelash',
            both: 'Tim Nail & Eyelash'
        };
        if (slotTeamBadge) slotTeamBadge.textContent = labels[track] || labels.all;
    }

    function checkEmptySlots() {
        const hasAvail = slotsContainer.querySelectorAll('input[name="slot_time"]:not([disabled])').length > 0;
        noSlotsMsg.classList.toggle('hidden', hasAvail);
    }

    async function loadSlotsForDate(dateVal) {
        if (!dateVal) return;
        const track = getSelectedTrack();
        updateTeamBadge(track);
        const previouslyChecked = document.querySelector('input[name="slot_time"]:checked')?.value || '';
        slotsLoading.classList.remove('hidden');
        try {
            const res = await fetch(`{{ route('api.slots') }}?date=${encodeURIComponent(dateVal)}&track=${encodeURIComponent(track)}`);
            const data = await res.json();
            slotDateLabel.textContent = data.date_label || dateVal;
            slotsContainer.innerHTML = data.slots.map(s => {
                const avail = s.status === 'available';
                const checkedAttr = (avail && previouslyChecked === s.slot_time) ? 'checked' : '';
                const label = avail ? 'Tersedia' : (s.status === 'booked' ? 'Terisi' : (s.status === 'passed' ? 'Lewat' : 'Tutup'));
                const cls = avail
                    ? 'cursor-pointer border-[#F2D7E0] hover:border-[#B83B6A] has-[:checked]:border-[#B83B6A] has-[:checked]:bg-[#B83B6A] has-[:checked]:text-white'
                    : 'cursor-not-allowed border-gray-200 bg-gray-100 text-gray-400';
                return `
                    <label class="rounded-2xl border p-3 text-center transition-all ${cls}">
                        <input type="radio" name="slot_time" value="${s.slot_time}" ${avail ? '' : 'disabled'} ${checkedAttr} class="sr-only slot-radio">
                        <p class="text-sm font-bold">${s.slot_time}</p>
                        <p class="text-[11px] mt-0.5">${label}</p>
                    </label>
                `;
            }).join('');
            checkEmptySlots();
            recalc();
        } catch (e) {
            console.error(e);
        } finally {
            slotsLoading.classList.add('hidden');
        }
    }

    dateInput.addEventListener('change', () => loadSlotsForDate(dateInput.value));
    document.querySelectorAll('.quick-date-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            dateInput.value = btn.dataset.quickDate;
            loadSlotsForDate(dateInput.value);
        });
    });

    // Visual design reference picker
    function setSelectedDesign(id) {
        designInput.value = id || '';
        clearDesignBtn.classList.toggle('hidden', !id);
        designBtns.forEach(b => {
            const isSel = b.dataset.designId === String(id);
            b.className = isSel
                ? 'design-pick-btn group flex flex-col overflow-hidden rounded-2xl border text-left transition-all border-[#B83B6A] ring-2 ring-[#B83B6A]/30 bg-[#FCEBF1]/40'
                : 'design-pick-btn group flex flex-col overflow-hidden rounded-2xl border text-left transition-all border-[#F2D7E0] bg-white hover:border-[#B83B6A]/50';
        });
    }
    designBtns.forEach(b => b.addEventListener('click', () => {
        const id = b.dataset.designId;
        setSelectedDesign(designInput.value === id ? '' : id);
    }));
    clearDesignBtn.addEventListener('click', () => setSelectedDesign(''));

    // Custom file preview
    customFile.addEventListener('change', () => {
        const file = customFile.files?.[0];
        if (!file) {
            customPreviewWrap.classList.add('hidden');
            customPreviewWrap.classList.remove('flex');
            return;
        }
        const reader = new FileReader();
        reader.onload = (ev) => {
            customPreviewImg.src = ev.target.result;
            customPreviewWrap.classList.remove('hidden');
            customPreviewWrap.classList.add('flex');
        };
        reader.readAsDataURL(file);
    });
    clearCustomBtn.addEventListener('click', () => {
        customFile.value = '';
        customPreviewWrap.classList.add('hidden');
        customPreviewWrap.classList.remove('flex');
    });

    updateServiceUI();
    checkEmptySlots();
    recalc();
});
</script>
@endsection
