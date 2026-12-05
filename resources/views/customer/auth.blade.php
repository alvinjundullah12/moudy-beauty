@extends('layouts.app')

@section('title', 'Login & Daftar — Moudi Beauty')

@section('content')
<section class="mx-auto max-w-5xl px-5 py-12 sm:px-8">
    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
        <!-- Login Form -->
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7 shadow-sm">
            <h1 class="font-serif text-2xl font-semibold text-[#3B0F1D]">Masuk ke Akun</h1>
            <p class="mt-1 text-xs text-[#5A4A4F]">Akses riwayat booking Anda atau masuk sebagai Admin.</p>

            <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Email</label>
                    <input id="login_email" type="email" name="email" required value="{{ old('email') }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Kata Sandi</label>
                    <input id="login_password" type="password" name="password" required class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm">
                </div>
                <button type="submit" class="w-full rounded-full bg-[#B83B6A] py-3 text-sm font-semibold text-white hover:bg-[#9E2D58]">
                    Masuk
                </button>
            </form>

            <div class="mt-6 rounded-2xl bg-[#FDF8F5] p-4 text-xs space-y-2">
                <p class="font-semibold text-[#3B0F1D]">Akun Demo Cepat (Password: <code>password</code>):</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="fillDemo('admin@moudibeauty.id', 'password')" class="rounded-full border border-[#F2D7E0] bg-white px-3 py-1.5 font-semibold text-[#3B0F1D] hover:bg-[#FCEBF1]">
                        Isi Akun Admin
                    </button>
                    <button type="button" onclick="fillDemo('nadia.sari@email.com', 'password')" class="rounded-full border border-[#F2D7E0] bg-white px-3 py-1.5 font-semibold text-[#B83B6A] hover:bg-[#FCEBF1]">
                        Isi Akun Pelanggan
                    </button>
                </div>
            </div>
        </div>

        <!-- Register Form -->
        <div class="rounded-3xl border border-[#F2D7E0] bg-white p-7 shadow-sm">
            <h2 class="font-serif text-2xl font-semibold text-[#3B0F1D]">Daftar Pelanggan Baru</h2>
            <p class="mt-1 text-xs text-[#5A4A4F]">Simpan preferensi nail art dan pantau jadwal treatment Anda.</p>

            <form action="{{ route('register.post') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Nama Lengkap</label>
                    <input type="text" name="name" required value="{{ old('name') }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Email</label>
                    <input type="email" name="email" required value="{{ old('email') }}" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#5A4A4F]">Nomor WhatsApp</label>
                    <input type="text" name="phone" required value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx" class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#5A4A4F]">Password</label>
                        <input type="password" name="password" required class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#5A4A4F]">Konfirmasi</label>
                        <input type="password" name="password_confirmation" required class="mt-1 w-full rounded-xl border border-[#F2D7E0] px-4 py-2.5 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-full bg-[#3B0F1D] py-3 text-sm font-semibold text-white hover:bg-[#4A1525]">
                    Daftar Sekarang
                </button>
            </form>
        </div>
    </div>
</section>

<script>
function fillDemo(email, pass) {
    document.getElementById('login_email').value = email;
    document.getElementById('login_password').value = pass;
}
</script>
@endsection
