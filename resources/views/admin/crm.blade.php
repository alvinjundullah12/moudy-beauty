@extends('layouts.admin')

@section('title', 'Pelanggan & Testimoni — Moudi Beauty')

@section('content')
<div class="space-y-10">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D]">CRM Pelanggan &amp; Moderasi Testimoni</h1>
        <p class="mt-1 text-sm text-[#5A4A4F]">Daftar pelanggan terdaftar dan kontrol publikasi testimoni.</p>
    </div>

    <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
        <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Daftar Pelanggan ({{ $customers->count() }})</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#F2D7E0] text-xs uppercase text-[#5A4A4F]">
                    <tr>
                        <th class="py-3 pr-4">Nama</th>
                        <th class="py-3 pr-4">Email</th>
                        <th class="py-3 pr-4">WhatsApp</th>
                        <th class="py-3 pr-4">Total Booking</th>
                        <th class="py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F2D7E0]/60">
                    @foreach($customers as $c)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#3B0F1D]">{{ $c->name }}</td>
                            <td class="py-3 pr-4">{{ $c->email }}</td>
                            <td class="py-3 pr-4">{{ $c->phone }}</td>
                            <td class="py-3 pr-4 font-semibold">{{ $c->bookings_count }}</td>
                            <td class="py-3 text-xs text-[#5A4A4F]">{{ $c->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6 space-y-4">
        <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Testimoni Pelanggan</h2>
        <div class="space-y-3">
            @foreach($testimonials as $tst)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#F2D7E0] p-4">
                    <div class="max-w-2xl">
                        <p class="font-semibold text-[#3B0F1D]">{{ $tst->customer_name }} · <span class="text-xs text-[#B83B6A]">{{ $tst->treatment_label }}</span></p>
                        <p class="mt-1 text-xs text-[#5A4A4F]">"{{ $tst->content }}"</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.testimonials.toggle', $tst) }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full px-4 py-1.5 text-xs font-semibold {{ $tst->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $tst->is_published ? 'Dipublikasikan' : 'Disembunyikan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.testimonials.delete', $tst) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus testimoni dari {{ addslashes($tst->customer_name) }}?');">
                            @csrf
                            <button type="submit" class="rounded-full border border-rose-200 bg-rose-50 px-4 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
