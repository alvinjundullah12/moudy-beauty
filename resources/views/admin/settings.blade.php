@extends('layouts.admin')

@section('title', 'Pengaturan Studio & Log — Moudi Beauty')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-[#3B0F1D]">Pengaturan Studio &amp; Audit Log</h1>
        <p class="mt-1 text-sm text-[#5A4A4F]">Perbarui informasi studio, rekening DP, dan template pengingat WhatsApp.</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="rounded-3xl border border-[#F2D7E0] bg-white p-6 space-y-5">
        @csrf
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Nama Studio</label>
                <input type="text" name="salon_name" value="{{ old('salon_name', $settings->salon_name) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Slogan</label>
                <input type="text" name="slogan" value="{{ old('slogan', $settings->slogan) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">WhatsApp Studio</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Email Studio</label>
                <input type="email" name="email" value="{{ old('email', $settings->email) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-[#5A4A4F]">Alamat Lengkap</label>
                <input type="text" name="address" value="{{ old('address', $settings->address) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Nama Bank</label>
                <input type="text" name="bank_name" value="{{ old('bank_name', $settings->bank_name) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Nomor Rekening</label>
                <input type="text" name="bank_account" value="{{ old('bank_account', $settings->bank_account) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#5A4A4F]">Atas Nama Rekening</label>
                <input type="text" name="bank_holder" value="{{ old('bank_holder', $settings->bank_holder) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Nominal DP (Rp)</label>
                    <input type="number" name="default_dp_amount" value="{{ old('default_dp_amount', $settings->default_dp_amount) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Toleransi Telat (mnt)</label>
                    <input type="number" name="late_tolerance_minutes" value="{{ old('late_tolerance_minutes', $settings->late_tolerance_minutes) }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">
                </div>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-[#5A4A4F]">Template Pengingat</label>
                <textarea name="reminder_template" rows="3" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-3.5 py-2 text-sm">{{ old('reminder_template', $settings->reminder_template) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="auto_reminder_enabled" value="1" {{ $settings->auto_reminder_enabled ? 'checked' : '' }} class="accent-[#B83B6A]">
                    Aktifkan Pengingat Otomatis
                </label>
            </div>
        </div>
        <button type="submit" class="rounded-full bg-[#B83B6A] px-7 py-2.5 text-sm font-semibold text-white hover:bg-[#9E2D58]">Simpan Pengaturan</button>
    </form>

    <div class="rounded-3xl border border-[#F2D7E0] bg-white p-6">
        <h2 class="font-serif text-xl font-semibold text-[#3B0F1D]">Audit Log Aktivitas</h2>
        <div class="mt-4 space-y-2.5 text-xs">
            @foreach($auditLogs as $log)
                <div class="flex flex-wrap justify-between gap-2 border-b border-[#F2D7E0]/60 pb-2">
                    <div>
                        <span class="font-semibold text-[#3B0F1D]">{{ $log->action }}</span> ·
                        <span class="text-[#B83B6A]">{{ $log->target }}</span> — {{ $log->summary }}
                    </div>
                    <span class="text-[#5A4A4F]">{{ $log->actor_name }} · {{ $log->created_at->format('d M Y H:i') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
