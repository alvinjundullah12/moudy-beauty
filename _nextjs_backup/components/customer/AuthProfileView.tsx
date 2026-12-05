'use client';

import React, { useState } from 'react';
import Image from 'next/image';
import {
  LogIn,
  UserPlus,
  LogOut,
  ShieldCheck,
  Calendar,
  Sparkles,
  History,
  ArrowRight,
} from 'lucide-react';
import { useMoudi } from '@/lib/store';
import {
  formatDateId,
  formatRupiah,
  getBookingStatusLabel,
  getServiceTypeLabel,
} from '@/lib/booking-logic';

interface AuthProfileViewProps {
  onOpenBookingStatus: (bookingId: string) => void;
  onStartBooking: () => void;
  onOpenAdmin: () => void;
}

export default function AuthProfileView({
  onOpenBookingStatus,
  onStartBooking,
  onOpenAdmin,
}: AuthProfileViewProps) {
  const { state, currentUser, login, register, logout } = useMoudi();
  const [mode, setMode] = useState<'login' | 'register'>('login');
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [errorMsg, setErrorMsg] = useState('');

  const handleAuthSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');
    if (mode === 'login') {
      const res = login(email, password);
      if (!res.ok) {
        setErrorMsg(res.error ?? 'Gagal masuk.');
        return;
      }
      if (res.user?.role === 'admin') {
        onOpenAdmin();
      }
    } else {
      const res = register(name, email, phone);
      if (!res.ok) {
        setErrorMsg(res.error ?? 'Gagal mendaftar.');
      }
    }
  };

  if (!currentUser) {
    return (
      <div className="mx-auto max-w-5xl px-5 py-14 sm:px-8">
        <div className="grid grid-cols-1 overflow-hidden rounded-[26px] border border-[#F2D7E0] bg-white shadow-[0_24px_54px_-24px_rgba(74,21,37,0.22)] lg:grid-cols-12">
          {/* Left Luxury Visual */}
          <div className="relative flex flex-col justify-between bg-[#4A1525] p-8 text-white lg:col-span-5 sm:p-10">
            <div>
              <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#E8A0B8]">
                Member Moudi Beauty
              </p>
              <h1 className="mt-3 font-serif text-3xl font-semibold leading-snug text-white">
                Kelola Jadwal &amp; Riwayat Cantik Anda
              </h1>
              <p className="mt-3 text-sm leading-relaxed text-[#F9D8E3]/85">
                Simpan riwayat treatment, pantau verifikasi DP, dan ajukan reschedule dengan satu klik.
              </p>
            </div>

            <div className="relative mt-8 aspect-[4/3] w-full overflow-hidden rounded-2xl border border-white/15">
              <Image
                src="/images/treatment-wedding.jpg"
                alt="Perawatan kuku Moudi Beauty"
                fill
                sizes="400px"
                referrerPolicy="no-referrer"
                className="object-cover"
              />
            </div>
          </div>

          {/* Right Form */}
          <div className="p-8 lg:col-span-7 sm:p-10">
            <div className="inline-flex rounded-full border border-[#F2D7E0] bg-[#FDF2F6] p-1">
              <button
                type="button"
                onClick={() => {
                  setMode('login');
                  setErrorMsg('');
                }}
                className={`rounded-full px-5 py-2 text-xs font-semibold transition-colors ${
                  mode === 'login' ? 'bg-[#B83B6A] text-white' : 'text-[#4A1525]'
                }`}
              >
                Masuk
              </button>
              <button
                type="button"
                onClick={() => {
                  setMode('register');
                  setErrorMsg('');
                }}
                className={`rounded-full px-5 py-2 text-xs font-semibold transition-colors ${
                  mode === 'register' ? 'bg-[#B83B6A] text-white' : 'text-[#4A1525]'
                }`}
              >
                Daftar Akun Baru
              </button>
            </div>

            <form onSubmit={handleAuthSubmit} className="mt-6 space-y-4">
              {mode === 'register' && (
                <>
                  <div>
                    <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                      Nama Lengkap
                    </label>
                    <input
                      type="text"
                      required
                      value={name}
                      onChange={(e) => setName(e.target.value)}
                      placeholder="Contoh: Nadia Larasati"
                      className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                      Nomor WhatsApp
                    </label>
                    <input
                      type="tel"
                      required
                      value={phone}
                      onChange={(e) => setPhone(e.target.value)}
                      placeholder="0813-xxxx-xxxx"
                      className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                    />
                  </div>
                </>
              )}

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Alamat Email
                </label>
                <input
                  type="email"
                  required
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  placeholder="nama@email.com"
                  className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Kata Sandi
                </label>
                <input
                  type="password"
                  required
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="••••••••"
                  className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                />
              </div>

              {errorMsg && (
                <p className="rounded-xl bg-rose-50 px-3.5 py-2 text-xs text-rose-700">{errorMsg}</p>
              )}

              <button
                type="submit"
                className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#B83B6A] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#9E2D58]"
              >
                {mode === 'login' ? <LogIn className="h-4 w-4" /> : <UserPlus className="h-4 w-4" />}
                {mode === 'login' ? 'Masuk ke Akun' : 'Daftar Sekarang'}
              </button>
            </form>

            {/* Quick Demo Credentials */}
            <div className="mt-7 border-t border-[#F2D7E0] pt-5">
              <p className="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">
                Akses Cepat Demo (1 Klik)
              </p>
              <div className="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <button
                  type="button"
                  onClick={() => login('nadia.sari@email.com')}
                  className="flex flex-col items-start rounded-2xl border border-[#F2D7E0] bg-[#FDF2F6] p-3.5 text-left transition-colors hover:border-[#B83B6A]"
                >
                  <span className="text-xs font-bold text-[#3B0F1D]">Demo Pelanggan</span>
                  <span className="mt-0.5 text-[11px] text-[#5A4A4F]">
                    Nadia Larasati · nadia.sari@email.com
                  </span>
                </button>
                <button
                  type="button"
                  onClick={() => {
                    const res = login('admin@moudibeauty.id');
                    if (res.ok) onOpenAdmin();
                  }}
                  className="flex flex-col items-start rounded-2xl border border-[#4A1525]/25 bg-[#4A1525] p-3.5 text-left text-white transition-colors hover:bg-[#3B0F1D]"
                >
                  <span className="inline-flex items-center gap-1.5 text-xs font-bold text-white">
                    <ShieldCheck className="h-3.5 w-3.5 text-[#E8A0B8]" />
                    Demo Admin Salon
                  </span>
                  <span className="mt-0.5 text-[11px] text-[#F9D8E3]/80">
                    Ayunda Putri · admin@moudibeauty.id
                  </span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    );
  }

  // Logged-in Profile & Treatment History Dashboard
  const myBookings = state.bookings.filter(
    (b) =>
      b.userId === currentUser.id ||
      b.customerName.toLowerCase() === currentUser.name.toLowerCase()
  );
  const activeBookings = myBookings.filter((b) => b.status !== 'selesai' && b.status !== 'dibatalkan');
  const pastBookings = myBookings.filter((b) => b.status === 'selesai');

  return (
    <div className="mx-auto max-w-6xl px-5 py-12 sm:px-8 space-y-8">
      <div className="flex flex-wrap items-center justify-between gap-4 rounded-[24px] border border-[#F2D7E0] bg-white p-6 sm:p-8">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            {currentUser.role === 'admin' ? 'Akun Admin Salon' : 'Profil Member Moudi Beauty'}
          </p>
          <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
            {currentUser.name}
          </h1>
          <p className="mt-1 text-sm text-[#5A4A4F]">
            {currentUser.email} · {currentUser.phone}
          </p>
        </div>

        <div className="flex flex-wrap items-center gap-3">
          {currentUser.role === 'admin' && (
            <button
              type="button"
              onClick={onOpenAdmin}
              className="inline-flex items-center gap-2 rounded-full bg-[#4A1525] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#3B0F1D]"
            >
              <ShieldCheck className="h-4 w-4 text-[#E8A0B8]" />
              Buka Admin Panel
            </button>
          )}
          <button
            type="button"
            onClick={onStartBooking}
            className="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]"
          >
            <Sparkles className="h-4 w-4" />
            Booking Baru
          </button>
          <button
            type="button"
            onClick={logout}
            className="inline-flex items-center gap-1.5 rounded-full border border-[#F2D7E0] px-4 py-2.5 text-xs font-semibold text-[#4A1525] hover:border-[#B83B6A]"
          >
            <LogOut className="h-3.5 w-3.5" />
            Keluar
          </button>
        </div>
      </div>

      {/* Active Bookings */}
      <section className="space-y-4">
        <div className="flex items-center gap-2">
          <Calendar className="h-5 w-5 text-[#B83B6A]" />
          <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
            Booking Aktif ({activeBookings.length})
          </h2>
        </div>

        {activeBookings.length === 0 ? (
          <div className="rounded-[20px] border border-[#F2D7E0] bg-white p-8 text-center text-sm text-[#5A4A4F]">
            Belum ada jadwal aktif. Yuk reservasi slot favorit Anda sekarang!
          </div>
        ) : (
          <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
            {activeBookings.map((b) => (
              <div
                key={b.id}
                className="flex flex-col justify-between rounded-[20px] border border-[#F2D7E0] bg-white p-6"
              >
                <div>
                  <div className="flex items-center justify-between">
                    <span className="font-serif text-lg font-semibold tabular-nums text-[#3B0F1D]">
                      #{b.bookingCode}
                    </span>
                    <span className="rounded-full bg-[#FCEBF1] px-3 py-1 text-xs font-semibold text-[#B83B6A]">
                      {getBookingStatusLabel(b.status)}
                    </span>
                  </div>
                  <p className="mt-2 text-sm font-medium text-[#4A1525]">
                    {b.details.map((d) => d.treatmentName).join(', ')}
                  </p>
                  <p className="mt-1 text-xs text-[#5A4A4F] tabular-nums">
                    {formatDateId(b.bookingDate)} · {b.slotTime} WIB · {getServiceTypeLabel(b.serviceType)}
                  </p>
                </div>

                <div className="mt-5 flex items-center justify-between border-t border-[#F2D7E0] pt-4">
                  <span className="font-semibold tabular-nums text-[#3B0F1D]">
                    {formatRupiah(b.totalPrice)}
                  </span>
                  <button
                    type="button"
                    onClick={() => onOpenBookingStatus(b.id)}
                    className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#B83B6A] hover:underline"
                  >
                    Kelola DP &amp; Reschedule
                    <ArrowRight className="h-3.5 w-3.5" />
                  </button>
                </div>
              </div>
            ))}
          </div>
        )}
      </section>

      {/* Completed History */}
      <section className="space-y-4">
        <div className="flex items-center gap-2">
          <History className="h-5 w-5 text-[#B83B6A]" />
          <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
            Riwayat Treatment Selesai ({pastBookings.length})
          </h2>
        </div>

        <div className="overflow-x-auto rounded-[20px] border border-[#F2D7E0] bg-white">
          <table className="w-full text-left text-sm">
            <thead className="border-b border-[#F2D7E0] bg-[#FDF2F6] text-xs uppercase tracking-wider text-[#4A1525]">
              <tr>
                <th className="px-5 py-3.5">Kode</th>
                <th className="px-5 py-3.5">Tanggal</th>
                <th className="px-5 py-3.5">Layanan</th>
                <th className="px-5 py-3.5">Desain Referensi</th>
                <th className="px-5 py-3.5 text-right">Total</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-[#F2D7E0]">
              {pastBookings.length === 0 ? (
                <tr>
                  <td colSpan={5} className="px-5 py-6 text-center text-xs text-[#5A4A4F]">
                    Belum ada riwayat perawatan selesai.
                  </td>
                </tr>
              ) : (
                pastBookings.map((b) => {
                  const refDesign = state.designs.find((d) => d.id === b.designReferenceId);
                  return (
                    <tr key={b.id} className="hover:bg-[#FFFBF7]">
                      <td className="px-5 py-3.5 font-semibold tabular-nums text-[#3B0F1D]">
                        #{b.bookingCode}
                      </td>
                      <td className="px-5 py-3.5 text-xs tabular-nums text-[#5A4A4F]">
                        {formatDateId(b.bookingDate)} · {b.slotTime} WIB
                      </td>
                      <td className="px-5 py-3.5 text-xs text-[#4A1525]">
                        {b.details.map((d) => d.treatmentName).join(', ')}
                      </td>
                      <td className="px-5 py-3.5 text-xs text-[#B83B6A]">
                        {refDesign?.title ?? 'Konsultasi Studio'}
                      </td>
                      <td className="px-5 py-3.5 text-right font-semibold tabular-nums text-[#3B0F1D]">
                        {formatRupiah(b.totalPrice)}
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </section>
    </div>
  );
}
