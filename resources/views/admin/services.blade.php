@extends('layouts.admin')

@section('title', 'Layanan & Katalog — Moudi Beauty')

@section('content')
@php
    use App\Support\BookingHelper;
@endphp

<div class="space-y-12">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D]">Layanan Treatment &amp; Katalog Desain</h1>
        <p class="mt-1 text-sm text-[#5A4A4F]">Tambah, edit detail, unggah foto layanan baru, serta kelola foto katalog desain pelanggan.</p>
    </div>

    <!-- SECTION 1: LAYANAN TREATMENT -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <!-- List Treatments -->
        <div class="lg:col-span-7 space-y-3">
            <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Daftar Layanan ({{ $treatments->count() }})</h2>
            @foreach($treatments as $trt)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#F2D7E0] bg-white p-4">
                    <div class="flex items-center gap-3.5 min-w-0 flex-1">
                        <img src="{{ asset(ltrim($trt->image_url, '/')) }}" alt="{{ $trt->name }}"
                             class="h-14 w-14 shrink-0 rounded-xl border border-[#F2D7E0] object-cover bg-[#FCEBF1]">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-[#3B0F1D] truncate">{{ $trt->name }}</p>
                                @if($trt->is_featured)
                                    <span class="rounded-full bg-[#FCEBF1] px-2 py-0.5 text-[10px] font-semibold text-[#B83B6A]">Unggulan</span>
                                @endif
                            </div>
                            <p class="text-xs text-[#5A4A4F]">{{ BookingHelper::getCategoryLabel($trt->category) }} · {{ BookingHelper::formatRupiah($trt->price) }} · {{ $trt->duration_minutes }} mnt</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                                onclick='openEditTreatment(@json($trt))'
                                class="rounded-full border border-[#F2D7E0] px-3.5 py-1.5 text-xs font-semibold text-[#3B0F1D] hover:border-[#B83B6A] hover:text-[#B83B6A]">
                            Edit
                        </button>
                        <form action="{{ route('admin.services.treatment.toggle', $trt) }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $trt->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500' }}">
                                {{ $trt->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.services.treatment.delete', $trt) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan {{ addslashes($trt->name) }}?');">
                            @csrf
                            <button type="submit" class="rounded-full border border-rose-200 bg-rose-50 px-3.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Add Treatment Form -->
        <div class="lg:col-span-5">
            <div class="sticky top-6 rounded-3xl border border-[#F2D7E0] bg-white p-6 space-y-4">
                <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Tambah Layanan Baru</h2>
                <form action="{{ route('admin.services.treatment.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-[#5A4A4F] mb-1">Foto Layanan (Opsional, maks 4MB)</label>
                        <div class="flex items-center gap-3">
                            <img id="new-trt-preview" src="{{ asset('images/treatment-nail-art.jpg') }}" alt="Preview Foto Layanan"
                                 class="h-16 w-16 shrink-0 rounded-xl border border-[#F2D7E0] object-cover bg-[#FCEBF1]">
                            <input type="file" name="image_file" accept="image/*"
                                   onchange="previewFile(this, 'new-trt-preview')"
                                   class="w-full rounded-xl border border-[#F2D7E0] px-3 py-2 text-xs">
                        </div>
                    </div>

                    <input type="text" name="name" required placeholder="Nama Layanan" class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2">
                    <div class="grid grid-cols-2 gap-3">
                        <select name="category" class="rounded-xl border border-[#F2D7E0] px-3 py-2 bg-white">
                            <option value="nails">Nails</option>
                            <option value="lashes">Lashes</option>
                            <option value="additional">Additional</option>
                            <option value="wedding">Wedding</option>
                            <option value="nail_tour">Nail Tour</option>
                        </select>
                        <input type="text" name="badge_label" required value="Baru" placeholder="Badge" class="rounded-xl border border-[#F2D7E0] px-3 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="number" name="price" required placeholder="Harga (Rp)" class="rounded-xl border border-[#F2D7E0] px-3 py-2">
                        <input type="number" name="duration_minutes" required value="60" placeholder="Durasi (mnt)" class="rounded-xl border border-[#F2D7E0] px-3 py-2">
                    </div>
                    <input type="text" name="short_description" required placeholder="Ringkasan singkat" class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2">
                    <textarea name="description" rows="3" required placeholder="Deskripsi lengkap..." class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2"></textarea>

                    <label class="inline-flex items-center gap-2 text-xs text-[#5A4A4F] cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="accent-[#B83B6A]">
                        Tampilkan sebagai layanan unggulan di Beranda
                    </label>

                    <button type="submit" class="w-full rounded-full bg-[#B83B6A] py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]">Simpan Layanan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- SECTION 2: KATALOG DESAIN -->
    <div class="border-t border-[#F2D7E0] pt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7 space-y-4">
            <div>
                <h2 class="font-serif text-2xl font-semibold text-[#3B0F1D]">Katalog Desain ({{ $designs->count() }})</h2>
                <p class="text-xs text-[#5A4A4F]">Kelola inspirasi desain nail art &amp; lashes atau ganti foto katalog.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach($designs as $dsn)
                    <div class="overflow-hidden rounded-2xl border border-[#F2D7E0] bg-white flex flex-col">
                        <div class="relative aspect-[4/3] bg-[#FCEBF1]">
                            <img src="{{ asset(ltrim($dsn->image_url, '/')) }}" alt="{{ $dsn->title }}" class="h-full w-full object-cover">
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-white/95 px-2.5 py-0.5 text-[10px] font-semibold text-[#B83B6A]">
                                {{ BookingHelper::getStyleLabel($dsn->style) }} · {{ BookingHelper::getCategoryLabel($dsn->category) }}
                            </span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <p class="font-semibold text-sm text-[#3B0F1D]">{{ $dsn->title }}</p>
                                <p class="mt-1 text-xs text-[#5A4A4F] line-clamp-2">{{ $dsn->description }}</p>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#F2D7E0]/60 pt-3">
                                <button type="button"
                                        onclick='openEditDesign(@json($dsn))'
                                        class="rounded-full border border-[#F2D7E0] px-3 py-1 text-xs font-semibold text-[#3B0F1D] hover:border-[#B83B6A] hover:text-[#B83B6A]">
                                    Edit / Ganti Foto
                                </button>
                                <div class="flex items-center gap-1.5">
                                    <form action="{{ route('admin.services.design.toggle', $dsn) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="rounded-full px-3 py-1 text-xs font-semibold {{ $dsn->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500' }}">
                                            {{ $dsn->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.services.design.delete', $dsn) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus desain {{ addslashes($dsn->title) }}?');">
                                        @csrf
                                        <button type="submit" class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Add Design Form -->
        <div class="lg:col-span-5">
            <div class="sticky top-6 rounded-3xl border border-[#F2D7E0] bg-white p-6 space-y-4">
                <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Tambah Desain Katalog</h2>
                <form action="{{ route('admin.services.design.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-[#5A4A4F] mb-1">Foto Desain (Opsional, maks 4MB)</label>
                        <div class="flex items-center gap-3">
                            <img id="new-dsn-preview" src="{{ asset('images/gallery-berry.jpg') }}" alt="Preview Desain"
                                 class="h-16 w-16 shrink-0 rounded-xl border border-[#F2D7E0] object-cover bg-[#FCEBF1]">
                            <input type="file" name="image_file" accept="image/*"
                                   onchange="previewFile(this, 'new-dsn-preview')"
                                   class="w-full rounded-xl border border-[#F2D7E0] px-3 py-2 text-xs">
                        </div>
                    </div>

                    <input type="text" name="title" required placeholder="Judul Desain (mis. Velvet Berry French)" class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2">
                    <div class="grid grid-cols-2 gap-3">
                        <select name="category" class="rounded-xl border border-[#F2D7E0] px-3 py-2 bg-white">
                            <option value="nails">Nails</option>
                            <option value="lashes">Lashes</option>
                            <option value="wedding">Wedding</option>
                            <option value="nail_tour">Nail Tour</option>
                        </select>
                        <select name="style" class="rounded-xl border border-[#F2D7E0] px-3 py-2 bg-white">
                            <option value="minimalist">Minimalist</option>
                            <option value="glitter">Glitter</option>
                            <option value="french">French</option>
                            <option value="flower">Flower</option>
                            <option value="marble">Marble</option>
                            <option value="custom">Custom Art</option>
                        </select>
                    </div>
                    <textarea name="description" rows="3" required placeholder="Deskripsi inspirasi desain..." class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2"></textarea>
                    <button type="submit" class="w-full rounded-full bg-[#3B0F1D] py-2.5 text-xs font-semibold text-white hover:bg-[#5A1E30]">Tambah ke Katalog</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Treatment -->
<div id="edit-treatment-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#260812]/70 p-4 backdrop-blur-sm" onclick="if(event.target===this) closeModal('edit-treatment-modal')">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl border border-[#F2D7E0] bg-white p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-[#F2D7E0] pb-3">
            <h3 class="font-serif text-xl font-semibold text-[#3B0F1D]">Edit Layanan Treatment</h3>
            <button type="button" onclick="closeModal('edit-treatment-modal')" class="rounded-full border border-[#F2D7E0] px-3 py-1 text-xs font-semibold text-[#3B0F1D]">Tutup</button>
        </div>
        <form id="edit-treatment-form" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
            @csrf
            <div class="flex items-center gap-3">
                <img id="edit-trt-preview" src="" alt="Foto Layanan" class="h-16 w-16 shrink-0 rounded-xl border border-[#F2D7E0] object-cover bg-[#FCEBF1]">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-[#5A4A4F] mb-1">Ganti Foto Layanan (Opsional)</label>
                    <input type="file" name="image_file" accept="image/*" onchange="previewFile(this, 'edit-trt-preview')" class="w-full rounded-xl border border-[#F2D7E0] px-3 py-1.5 text-xs">
                </div>
            </div>
            <input type="text" id="edit-trt-name" name="name" required class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2" placeholder="Nama Layanan">
            <div class="grid grid-cols-2 gap-3">
                <select id="edit-trt-category" name="category" class="rounded-xl border border-[#F2D7E0] px-3 py-2 bg-white">
                    <option value="nails">Nails</option>
                    <option value="lashes">Lashes</option>
                    <option value="additional">Additional</option>
                    <option value="wedding">Wedding</option>
                    <option value="nail_tour">Nail Tour</option>
                </select>
                <input type="text" id="edit-trt-badge" name="badge_label" required class="rounded-xl border border-[#F2D7E0] px-3 py-2" placeholder="Badge">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <input type="number" id="edit-trt-price" name="price" required class="rounded-xl border border-[#F2D7E0] px-3 py-2" placeholder="Harga (Rp)">
                <input type="number" id="edit-trt-duration" name="duration_minutes" required class="rounded-xl border border-[#F2D7E0] px-3 py-2" placeholder="Durasi (mnt)">
            </div>
            <input type="text" id="edit-trt-short" name="short_description" required class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2" placeholder="Ringkasan singkat">
            <textarea id="edit-trt-desc" name="description" rows="3" required class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2" placeholder="Deskripsi lengkap"></textarea>
            <label class="inline-flex items-center gap-2 text-xs text-[#5A4A4F] cursor-pointer">
                <input type="checkbox" id="edit-trt-featured" name="is_featured" value="1" class="accent-[#B83B6A]">
                Tampilkan sebagai layanan unggulan di Beranda
            </label>
            <button type="submit" class="w-full rounded-full bg-[#B83B6A] py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]">Simpan Perubahan</button>
        </form>
    </div>
</div>

<!-- Modal Edit Design -->
<div id="edit-design-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#260812]/70 p-4 backdrop-blur-sm" onclick="if(event.target===this) closeModal('edit-design-modal')">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl border border-[#F2D7E0] bg-white p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-[#F2D7E0] pb-3">
            <h3 class="font-serif text-xl font-semibold text-[#3B0F1D]">Edit &amp; Ganti Foto Katalog</h3>
            <button type="button" onclick="closeModal('edit-design-modal')" class="rounded-full border border-[#F2D7E0] px-3 py-1 text-xs font-semibold text-[#3B0F1D]">Tutup</button>
        </div>
        <form id="edit-design-form" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
            @csrf
            <div class="flex items-center gap-3">
                <img id="edit-dsn-preview" src="" alt="Foto Desain" class="h-20 w-20 shrink-0 rounded-xl border border-[#F2D7E0] object-cover bg-[#FCEBF1]">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-[#5A4A4F] mb-1">Ganti Foto Katalog (Opsional)</label>
                    <input type="file" name="image_file" accept="image/*" onchange="previewFile(this, 'edit-dsn-preview')" class="w-full rounded-xl border border-[#F2D7E0] px-3 py-1.5 text-xs">
                </div>
            </div>
            <input type="text" id="edit-dsn-title" name="title" required class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2" placeholder="Judul Desain">
            <div class="grid grid-cols-2 gap-3">
                <select id="edit-dsn-category" name="category" class="rounded-xl border border-[#F2D7E0] px-3 py-2 bg-white">
                    <option value="nails">Nails</option>
                    <option value="lashes">Lashes</option>
                    <option value="wedding">Wedding</option>
                    <option value="nail_tour">Nail Tour</option>
                </select>
                <select id="edit-dsn-style" name="style" class="rounded-xl border border-[#F2D7E0] px-3 py-2 bg-white">
                    <option value="minimalist">Minimalist</option>
                    <option value="glitter">Glitter</option>
                    <option value="french">French</option>
                    <option value="flower">Flower</option>
                    <option value="marble">Marble</option>
                    <option value="custom">Custom Art</option>
                </select>
            </div>
            <textarea id="edit-dsn-desc" name="description" rows="3" required class="w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2" placeholder="Deskripsi desain"></textarea>
            <button type="submit" class="w-full rounded-full bg-[#3B0F1D] py-2.5 text-xs font-semibold text-white hover:bg-[#5A1E30]">Simpan Perubahan Katalog</button>
        </form>
    </div>
</div>

<script>
function previewFile(input, imgId) {
    const file = input.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        document.getElementById(imgId).src = e.target.result;
    };
    reader.readAsDataURL(file);
}

function openModal(id) {
    const m = document.getElementById(id);
    m.classList.remove('hidden');
    m.classList.add('flex');
}

function closeModal(id) {
    const m = document.getElementById(id);
    m.classList.add('hidden');
    m.classList.remove('flex');
}

function openEditTreatment(trt) {
    document.getElementById('edit-treatment-form').action = `/admin/services/treatment/${trt.id}/update`;
    document.getElementById('edit-trt-name').value = trt.name || '';
    document.getElementById('edit-trt-category').value = trt.category || 'nails';
    document.getElementById('edit-trt-badge').value = trt.badge_label || '';
    document.getElementById('edit-trt-price').value = trt.price || 0;
    document.getElementById('edit-trt-duration').value = trt.duration_minutes || 60;
    document.getElementById('edit-trt-short').value = trt.short_description || '';
    document.getElementById('edit-trt-desc').value = trt.description || '';
    document.getElementById('edit-trt-featured').checked = !!trt.is_featured;
    const imgPath = (trt.image_url || '/images/treatment-nail-art.jpg').replace(/^\/+/, '');
    document.getElementById('edit-trt-preview').src = `/${imgPath}`;
    openModal('edit-treatment-modal');
}

function openEditDesign(dsn) {
    document.getElementById('edit-design-form').action = `/admin/services/design/${dsn.id}/update`;
    document.getElementById('edit-dsn-title').value = dsn.title || '';
    document.getElementById('edit-dsn-category').value = dsn.category || 'nails';
    document.getElementById('edit-dsn-style').value = dsn.style || 'minimalist';
    document.getElementById('edit-dsn-desc').value = dsn.description || '';
    const imgPath = (dsn.image_url || '/images/gallery-berry.jpg').replace(/^\/+/, '');
    document.getElementById('edit-dsn-preview').src = `/${imgPath}`;
    openModal('edit-design-modal');
}
</script>
@endsection
