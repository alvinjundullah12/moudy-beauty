@extends('layouts.app')

@section('title', 'Masuk Akun — Moudi Beauty')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFFBF7] via-[#FDF5F8] to-[#FCEBF1]/70 py-12 sm:py-16">
    <!-- Subtle luxury background glow -->
    <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-[#E8A0B8]/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-[#D4AF37]/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-5xl px-5 sm:px-8">
        <div class="grid grid-cols-1 overflow-hidden rounded-[32px] border border-[#F2D7E0] bg-white shadow-[0_30px_80px_-24px_rgba(59,15,29,0.22)] lg:grid-cols-12">

            <!-- Left Editorial Luxury Panel -->
            <div class="relative hidden flex-col justify-between overflow-hidden bg-[#3B0F1D] p-10 text-white lg:col-span-6 lg:flex">
                <img src="{{ asset('images/hero-studio.jpg') }}" alt="Moudi Beauty Boutique Studio"
                     class="absolute inset-0 h-full w-full object-cover opacity-55">
                <div class="absolute inset-0 bg-gradient-to-t from-[#260812] via-[#3B0F1D]/70 to-[#3B0F1D]/35"></div>

                <div class="relative z-10 flex items-center justify-between">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#FCEBF1] backdrop-blur-md">
                        <span class="text-[#D4AF37]">&#10022;</span> Member Boutique
                    </span>
                    <span class="text-xs font-medium text-[#E8A0B8]">Ciracas · Jakarta Timur</span>
                </div>

                <div class="relative z-10 space-y-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#E8A0B8]">Moudi Beauty Experience</p>
                        <h2 class="mt-2 font-serif text-3xl font-semibold leading-tight text-white">
                            Kemewahan Perawatan Kuku &amp; Bulu Mata <span class="italic text-[#E8A0B8]">dalam Satu Klik.</span>
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-[#FCEBF1]/80">
                            Masuk untuk memantau status reservasi, mengunggah bukti DP, mengajukan reschedule, dan menikmati pemesanan lebih cepat.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-3 border-t border-white/15 pt-5 text-xs">
                        <div>
                            <p class="font-serif text-lg font-semibold text-[#D4AF37]">5.0 &#9733;</p>
                            <p class="text-[11px] text-[#FCEBF1]/75">Rating Pelanggan</p>
                        </div>
                        <div>
                            <p class="font-serif text-lg font-semibold text-white">5 Slot</p>
                            <p class="text-[11px] text-[#FCEBF1]/75">Privat Per Hari</p>
                        </div>
                        <div>
                            <p class="font-serif text-lg font-semibold text-white">180+</p>
                            <p class="text-[11px] text-[#FCEBF1]/75">Warna Gel Jepang</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Login Form Panel -->
            <div class="p-7 sm:p-11 lg:col-span-6 flex flex-col justify-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B83B6A]">Selamat Datang Kembali</p>
                    <h1 class="mt-1.5 font-serif text-3xl font-semibold text-[#3B0F1D]">Masuk ke Akun</h1>
                    <p class="mt-1.5 text-sm text-[#5A4A4F]">Akses riwayat reservasi Anda atau panel operasional studio.</p>
                </div>

                @if(str_contains((string) session('url.intended', ''), '/booking'))
                    <div class="mt-5 rounded-2xl border border-[#F2D7E0] bg-[#FCEBF1]/70 px-4 py-3 text-xs font-medium text-[#3B0F1D]">
                        Silakan <strong>masuk</strong> atau <a href="{{ route('register') }}" class="text-[#B83B6A] underline">daftar akun baru</a> terlebih dahulu untuk melanjutkan pemesanan slot Anda.
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="login_email" class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Alamat Email</label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#B83B6A]/70">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <input id="login_email" type="email" name="email" required value="{{ old('email') }}" placeholder="nama@email.com"
                                   class="w-full rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7]/60 py-3 pl-10 pr-4 text-sm text-[#3B0F1D] transition-all focus:border-[#B83B6A] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#B83B6A]/10">
                        </div>
                    </div>

                    <div>
                        <label for="login_password" class="block text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">Kata Sandi</label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#B83B6A]/70">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input id="login_password" type="password" name="password" required placeholder="Masukkan kata sandi"
                                   class="w-full rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7]/60 py-3 pl-10 pr-12 text-sm text-[#3B0F1D] transition-all focus:border-[#B83B6A] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#B83B6A]/10">
                            <button type="button" onclick="togglePass('login_password', this)" class="absolute inset-y-0 right-3.5 flex items-center text-xs font-semibold text-[#5A4A4F] hover:text-[#B83B6A]">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-[#5A4A4F]">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#F2D7E0] accent-[#B83B6A]">
                            Ingat saya di perangkat ini
                        </label>
                        <a href="{{ route('booking.status') }}" class="font-semibold text-[#B83B6A] hover:underline">Cek Booking Tamu</a>
                    </div>

                    <button type="submit" class="w-full rounded-full bg-gradient-to-r from-[#B83B6A] to-[#9E2D58] py-3.5 text-sm font-semibold text-white shadow-[0_14px_30px_-10px_rgba(184,59,106,0.65)] transition-all hover:-translate-y-0.5 hover:shadow-[0_18px_34px_-10px_rgba(184,59,106,0.75)]">
                        Masuk ke Akun &rarr;
                    </button>
                </form>

                <!-- Quick Demo Access -->
                <div class="mt-7 rounded-2xl border border-[#F2D7E0]/80 bg-[#FDF8F5] p-4 text-xs">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-[#3B0F1D]">Akses Demo Instan</p>
                        <span class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-[#B83B6A] border border-[#F2D7E0]">Pass: password</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillDemo('admin@moudibeauty.id', 'password')"
                                class="rounded-xl border border-[#F2D7E0] bg-white px-3 py-2 font-semibold text-[#3B0F1D] transition-colors hover:border-[#B83B6A] hover:bg-[#FCEBF1]/60">
                            Admin Studio
                        </button>
                        <button type="button" onclick="fillDemo('nadia.sari@email.com', 'password')"
                                class="rounded-xl border border-[#F2D7E0] bg-white px-3 py-2 font-semibold text-[#B83B6A] transition-colors hover:border-[#B83B6A] hover:bg-[#FCEBF1]/60">
                            Pelanggan VIP
                        </button>
                    </div>
                </div>

                <p class="mt-6 text-center text-xs text-[#5A4A4F]">
                    Belum punya akun Moudi Beauty?
                    <a href="{{ route('register') }}" class="font-semibold text-[#B83B6A] hover:underline">Daftar Akun Baru &rarr;</a>
                </p>
            </div>
        </div>
    </div>
</section>

<script>
function fillDemo(email, pass) {
    document.getElementById('login_email').value = email;
    document.getElementById('login_password').value = pass;
}
function togglePass(id, btn) {
    const input = document.getElementById(id);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? 'Tutup' : 'Lihat';
}
</script>
@endsection
