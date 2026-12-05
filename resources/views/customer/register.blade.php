@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan — Moudi Beauty')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFFBF7] via-[#FDF5F8] to-[#FCEBF1]/70 py-12 sm:py-16">
    <div class="pointer-events-none absolute -right-24 top-10 h-72 w-72 rounded-full bg-[#E8A0B8]/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -left-24 bottom-10 h-80 w-80 rounded-full bg-[#D4AF37]/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-5xl px-5 sm:px-8">
        <div class="grid grid-cols-1 overflow-hidden rounded-[32px] border border-[#F2D7E0] bg-white shadow-[0_30px_80px_-24px_rgba(59,15,29,0.22)] lg:grid-cols-12">

            <!-- Left Editorial Luxury Panel -->
            <div class="relative hidden flex-col justify-between overflow-hidden bg-[#3B0F1D] p-10 text-white lg:col-span-5 lg:flex">
                <img src="{{ asset('images/treatment-nail-art.jpg') }}" alt="Moudi Beauty Nail Art"
                     class="absolute inset-0 h-full w-full object-cover opacity-55">
                <div class="absolute inset-0 bg-gradient-to-t from-[#260812] via-[#3B0F1D]/75 to-[#3B0F1D]/35"></div>

                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#FCEBF1] backdrop-blur-md">
                        <span class="text-[#D4AF37]">&#10022;</span> Keanggotaan Gratis
                    </span>
                </div>

                <div class="relative z-10 space-y-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#E8A0B8]">Join Moudi Beauty</p>
                        <h2 class="mt-2 font-serif text-3xl font-semibold leading-tight text-white">
                            Jadwal Privat, <span class="italic text-[#E8A0B8]">Tanpa Antre.</span>
                        </h2>
                    </div>
                    <ul class="space-y-3 text-xs text-[#FCEBF1]/85">
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#D4AF37] font-bold">&#10003;</span>
                            <span>Riwayat treatment &amp; referensi desain tersimpan otomatis.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#D4AF37] font-bold">&#10003;</span>
                            <span>Pesan ulang treatment favorit hanya dengan 1 klik.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#D4AF37] font-bold">&#10003;</span>
                            <span>Pantau status verifikasi DP &amp; pengajuan reschedule real-time.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Register Form Panel -->
            <div class="p-7 sm:p-11 lg:col-span-7 flex flex-col justify-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B83B6A]">Pelanggan Baru</p>
                    <h1 class="mt-1.5 font-serif text-3xl font-semibold text-[#3B0F1D]">Daftar Akun</h1>
                    <p class="mt-1.5 text-sm text-[#5A4A4F]">Lengkapi data diri Anda untuk mulai menikmati layanan Moudi Beauty.</p>
                </div>

                @auth
                    <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-3 text-xs text-amber-900">
                        Anda saat ini sedang masuk sebagai <strong>{{ auth()->user()->name }}</strong>. Mendaftar akun baru akan otomatis beralih ke akun pelanggan yang baru dibuat.
                    </div>
                @endauth

                <form action="{{ route('register.post') }}" method="POST" class="mt-7 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Nama Lengkap *</label>
                        <input type="text" name="name" required value="{{ old('name') }}" placeholder="Contoh: Nadia Larasati"
                               class="mt-1.5 w-full rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7]/60 px-4 py-3 text-sm text-[#3B0F1D] transition-all focus:border-[#B83B6A] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#B83B6A]/10">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Alamat Email *</label>
                            <input type="email" name="email" required value="{{ old('email') }}" placeholder="nama@email.com"
                                   class="mt-1.5 w-full rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7]/60 px-4 py-3 text-sm text-[#3B0F1D] transition-all focus:border-[#B83B6A] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#B83B6A]/10">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Nomor WhatsApp *</label>
                            <input type="text" name="phone" required value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx"
                                   class="mt-1.5 w-full rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7]/60 px-4 py-3 text-sm text-[#3B0F1D] transition-all focus:border-[#B83B6A] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#B83B6A]/10">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Kata Sandi *</label>
                            <input type="password" name="password" required placeholder="Min. 6 karakter"
                                   class="mt-1.5 w-full rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7]/60 px-4 py-3 text-sm text-[#3B0F1D] transition-all focus:border-[#B83B6A] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#B83B6A]/10">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Konfirmasi Sandi *</label>
                            <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi"
                                   class="mt-1.5 w-full rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7]/60 px-4 py-3 text-sm text-[#3B0F1D] transition-all focus:border-[#B83B6A] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#B83B6A]/10">
                        </div>
                    </div>

                    <button type="submit" class="mt-2 w-full rounded-full bg-gradient-to-r from-[#3B0F1D] to-[#5A182D] py-3.5 text-sm font-semibold text-white shadow-[0_14px_30px_-10px_rgba(59,15,29,0.5)] transition-all hover:-translate-y-0.5 hover:shadow-[0_18px_34px_-10px_rgba(59,15,29,0.65)]">
                        Daftar Sekarang &rarr;
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-[#5A4A4F]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#B83B6A] hover:underline">Masuk di sini &rarr;</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
