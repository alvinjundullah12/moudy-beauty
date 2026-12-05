'use client';

import React, { useState, useMemo } from 'react';
import Image from 'next/image';
import {
  Search,
  CheckCircle2,
  Upload,
  CalendarClock,
  MessageCircle,
  Copy,
  Check,
  Bell,
  Clock,
  CreditCard,
  X,
} from 'lucide-react';
import { useMoudi } from '@/lib/store';
import {
  buildWhatsappUrl,
  formatDateId,
  formatRupiah,
  getBookingStatusLabel,
  getBookingStepIndex,
  getServiceTypeLabel,
  getSlotsForDate,
} from '@/lib/booking-logic';
import type { DailySlotTime, PaymentMethod } from '@/lib/types';

interface BookingStatusViewProps {
  initialBookingId?: string;
  onNewBooking: () => void;
}

const STEPS = [
  { index: 1, label: 'Menunggu DP', desc: 'Unggah bukti transfer DP' },
  { index: 2, label: 'Verifikasi Admin', desc: 'Pengecekan bukti oleh tim' },
  { index: 3, label: 'Dikonfirmasi', desc: 'Slot resmi terkunci' },
  { index: 4, label: 'Selesai', desc: 'Treatment & pelunasan tuntas' },
];

export default function BookingStatusView({
  initialBookingId,
  onNewBooking,
}: BookingStatusViewProps) {
  const { state, todayIso, uploadDpProof, requestReschedule, showToast } = useMoudi();

  const [selectedId, setSelectedId] = useState<string>(
    initialBookingId ?? state.bookings[0]?.id ?? ''
  );
  const [lookupCode, setLookupCode] = useState<string>('');
  const [paymentMethod, setPaymentMethod] = useState<PaymentMethod>('transfer_bank');
  const [copiedBank, setCopiedBank] = useState(false);

  // Reschedule modal state
  const [rescheduleOpen, setRescheduleOpen] = useState(false);
  const [rescheduleDate, setRescheduleDate] = useState(todayIso);
  const [rescheduleSlot, setRescheduleSlot] = useState<DailySlotTime | ''>('');
  const [rescheduleReason, setRescheduleReason] = useState('');
  const [rescheduleError, setRescheduleError] = useState('');

  const booking = useMemo(
    () => state.bookings.find((b) => b.id === selectedId) ?? state.bookings[0] ?? null,
    [state.bookings, selectedId]
  );

  const bookingPayments = useMemo(
    () => (booking ? state.payments.filter((p) => p.bookingId === booking.id) : []),
    [state.payments, booking]
  );

  const rescheduleSlots = useMemo(
    () =>
      booking
        ? getSlotsForDate(rescheduleDate, state.schedules, state.bookings, booking.id)
        : [],
    [rescheduleDate, state.schedules, state.bookings, booking]
  );

  const handleLookup = (e: React.FormEvent) => {
    e.preventDefault();
    const q = lookupCode.trim().toLowerCase().replace(/^#/, '');
    if (!q) return;
    const match = state.bookings.find(
      (b) =>
        b.bookingCode.toLowerCase() === q ||
        b.customerName.toLowerCase().includes(q)
    );
    if (!match) {
      showToast(`Booking dengan kode "${lookupCode}" tidak ditemukan.`, 'error');
      return;
    }
    setSelectedId(match.id);
    showToast(`Menampilkan status booking #${match.bookingCode}.`, 'info');
  };

  const handleCopyAccount = () => {
    if (navigator.clipboard) {
      navigator.clipboard.writeText(state.settings.bankAccount).catch(() => {});
    }
    setCopiedBank(true);
    showToast('Nomor rekening berhasil disalin.', 'info');
    setTimeout(() => setCopiedBank(false), 2000);
  };

  const handleFileUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    if (!booking) return;
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => {
      if (typeof reader.result === 'string') {
        uploadDpProof(booking.id, paymentMethod, reader.result, file.name);
      }
    };
    reader.readAsDataURL(file);
  };

  const handleQuickDemoProof = () => {
    if (!booking) return;
    uploadDpProof(
      booking.id,
      paymentMethod,
      '/images/hero-studio.jpg',
      `bukti-dp-${booking.bookingCode.toLowerCase()}.jpg`
    );
  };

  const handleSubmitReschedule = (e: React.FormEvent) => {
    e.preventDefault();
    if (!booking) return;
    setRescheduleError('');
    if (!rescheduleSlot) {
      setRescheduleError('Pilih jam slot pengganti yang tersedia.');
      return;
    }
    const res = requestReschedule(booking.id, rescheduleDate, rescheduleSlot, rescheduleReason);
    if (!res.ok) {
      setRescheduleError(res.error ?? 'Gagal mengajukan reschedule.');
      return;
    }
    setRescheduleOpen(false);
    setRescheduleReason('');
  };

  const stepIndex = booking ? getBookingStepIndex(booking.status) : 0;
  const dpPayment = bookingPayments.find((p) => p.paymentType === 'dp');
  const paidVerified = bookingPayments
    .filter((p) => p.status === 'verified')
    .reduce((sum, p) => sum + p.amount, 0);

  return (
    <div className="mx-auto max-w-6xl px-5 py-12 sm:px-8">
      <div className="flex flex-col justify-between gap-6 border-b border-[#F2D7E0] pb-7 md:flex-row md:items-end">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Pelacakan &amp; Konfirmasi Pembayaran DP
          </p>
          <h1 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
            Status Booking Anda
          </h1>
        </div>

        <form onSubmit={handleLookup} className="flex w-full max-w-md items-center gap-2">
          <div className="relative flex-1">
            <Search className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#5A4A4F]" />
            <input
              type="text"
              value={lookupCode}
              onChange={(e) => setLookupCode(e.target.value)}
              placeholder="Cari kode #MB-2601 atau nama..."
              className="w-full rounded-full border border-[#F2D7E0] bg-white py-2.5 pl-10 pr-4 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
            />
          </div>
          <button
            type="submit"
            className="rounded-full bg-[#4A1525] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#3B0F1D]"
          >
            Lacak
          </button>
        </form>
      </div>

      {/* Quick booking pills for seamless testing */}
      <div className="mt-5 flex flex-wrap items-center gap-2">
        <span className="text-xs font-medium text-[#5A4A4F]">Booking Terbaru:</span>
        {state.bookings.slice(0, 5).map((b) => (
          <button
            key={b.id}
            type="button"
            onClick={() => setSelectedId(b.id)}
            className={`rounded-full px-3.5 py-1.5 text-xs font-semibold tabular-nums transition-colors ${
              booking?.id === b.id
                ? 'bg-[#B83B6A] text-white'
                : 'border border-[#F2D7E0] bg-white text-[#4A1525] hover:border-[#B83B6A]'
            }`}
          >
            #{b.bookingCode} · {b.customerName.split(' ')[0]}
          </button>
        ))}
      </div>

      {!booking ? (
        <div className="mt-10 rounded-[20px] border border-[#F2D7E0] bg-white p-12 text-center">
          <p className="font-serif text-xl text-[#3B0F1D]">Belum ada data booking</p>
          <button
            type="button"
            onClick={onNewBooking}
            className="mt-4 rounded-full bg-[#B83B6A] px-6 py-2.5 text-xs font-semibold text-white"
          >
            Buat Booking Baru
          </button>
        </div>
      ) : (
        <div className="mt-8 space-y-6">
          {/* Status Header + Stepper */}
          <div className="rounded-[24px] border border-[#F2D7E0] bg-white p-6 sm:p-8">
            <div className="flex flex-wrap items-start justify-between gap-4">
              <div>
                <p className="text-xs font-semibold uppercase tracking-widest text-[#B83B6A]">
                  ID Reservasi
                </p>
                <h2 className="mt-1 font-serif text-3xl font-semibold tabular-nums text-[#3B0F1D]">
                  #{booking.bookingCode}
                </h2>
                <p className="mt-1 text-sm text-[#5A4A4F]">
                  {booking.customerName} · {booking.customerPhone} ·{' '}
                  {getServiceTypeLabel(booking.serviceType)}
                </p>
              </div>
              <div className="text-left sm:text-right">
                <span
                  className={`inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-semibold ${
                    booking.status === 'dikonfirmasi' || booking.status === 'selesai'
                      ? 'bg-emerald-50 text-emerald-700'
                      : booking.status === 'dibatalkan'
                        ? 'bg-rose-50 text-rose-700'
                        : 'bg-[#FCEBF1] text-[#B83B6A]'
                  }`}
                >
                  {getBookingStatusLabel(booking.status)}
                </span>
                <p className="mt-2 text-xs text-[#5A4A4F] tabular-nums">
                  {formatDateId(booking.bookingDate)} · Pukul {booking.slotTime} WIB
                </p>
              </div>
            </div>

            {/* 4-Step Progress Bar */}
            {booking.status !== 'dibatalkan' && (
              <div className="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-4">
                {STEPS.map((st) => {
                  const done = stepIndex > st.index || booking.status === 'selesai';
                  const current = stepIndex === st.index && booking.status !== 'selesai';
                  return (
                    <div
                      key={st.index}
                      className={`rounded-2xl border p-4 ${
                        done
                          ? 'border-emerald-200 bg-emerald-50/60'
                          : current
                            ? 'border-[#B83B6A] bg-[#FDF2F6]'
                            : 'border-[#F2D7E0] bg-[#FFFBF7]'
                      }`}
                    >
                      <div className="flex items-center gap-2">
                        <span
                          className={`inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold ${
                            done
                              ? 'bg-emerald-600 text-white'
                              : current
                                ? 'bg-[#B83B6A] text-white'
                                : 'bg-[#F2D7E0] text-[#5A4A4F]'
                          }`}
                        >
                          {done ? <Check className="h-3.5 w-3.5" /> : st.index}
                        </span>
                        <p className="text-xs font-bold text-[#3B0F1D]">{st.label}</p>
                      </div>
                      <p className="mt-2 text-xs text-[#5A4A4F]">{st.desc}</p>
                    </div>
                  );
                })}
              </div>
            )}
          </div>

          <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {/* Left: Payment & Proof Upload */}
            <div className="space-y-6 lg:col-span-7">
              <div className="rounded-[22px] border border-[#F2D7E0] bg-white p-6">
                <div className="flex items-center justify-between">
                  <h3 className="font-serif text-xl font-semibold text-[#3B0F1D]">
                    Pembayaran Down Payment (DP)
                  </h3>
                  <span className="font-serif text-xl font-semibold tabular-nums text-[#B83B6A]">
                    {formatRupiah(booking.dpAmount)}
                  </span>
                </div>

                {/* Bank & QRIS Info */}
                <div className="mt-4 rounded-2xl border border-[#F2D7E0] bg-[#FDF2F6] p-5">
                  <div className="flex flex-wrap items-center justify-between gap-3">
                    <div>
                      <p className="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">
                        Transfer Bank / QRIS Moudi Beauty
                      </p>
                      <p className="mt-1 text-base font-bold tabular-nums text-[#3B0F1D]">
                        {state.settings.bankName} · {state.settings.bankAccount}
                      </p>
                      <p className="text-xs text-[#5A4A4F]">a.n. {state.settings.bankHolder}</p>
                    </div>
                    <button
                      type="button"
                      onClick={handleCopyAccount}
                      className="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#4A1525] border border-[#F2D7E0] hover:border-[#B83B6A]"
                    >
                      {copiedBank ? (
                        <>
                          <Check className="h-3.5 w-3.5 text-emerald-600" />
                          Tersalin
                        </>
                      ) : (
                        <>
                          <Copy className="h-3.5 w-3.5" />
                          Salin Rekening
                        </>
                      )}
                    </button>
                  </div>
                </div>

                {/* Upload Bukti DP */}
                {booking.status === 'menunggu_dp' ? (
                  <div className="mt-5 space-y-4">
                    <div className="flex gap-2">
                      {(
                        [
                          { id: 'transfer_bank', label: 'Transfer Bank BCA' },
                          { id: 'qris', label: 'QRIS Moudi Beauty' },
                        ] as const
                      ).map((m) => (
                        <button
                          key={m.id}
                          type="button"
                          onClick={() => setPaymentMethod(m.id)}
                          className={`inline-flex flex-1 items-center justify-center gap-2 rounded-xl border py-2.5 text-xs font-semibold transition-colors ${
                            paymentMethod === m.id
                              ? 'border-[#B83B6A] bg-[#FCEBF1] text-[#B83B6A]'
                              : 'border-[#F2D7E0] bg-[#FFFBF7] text-[#5A4A4F]'
                          }`}
                        >
                          <CreditCard className="h-3.5 w-3.5" />
                          {m.label}
                        </button>
                      ))}
                    </div>

                    <div className="flex flex-col gap-3 sm:flex-row">
                      <label className="flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#B83B6A] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#9E2D58]">
                        <Upload className="h-4 w-4" />
                        Unggah Foto Bukti Transfer DP
                        <input
                          type="file"
                          accept="image/*"
                          onChange={handleFileUpload}
                          className="hidden"
                        />
                      </label>
                      <button
                        type="button"
                        onClick={handleQuickDemoProof}
                        className="rounded-full border border-[#B83B6A] px-5 py-3 text-xs font-semibold text-[#B83B6A] transition-colors hover:bg-[#FCEBF1]"
                      >
                        Simulasi Kirim Bukti DP
                      </button>
                    </div>
                  </div>
                ) : (
                  <div className="mt-5 rounded-2xl border border-[#F2D7E0] bg-[#FFFBF7] p-4">
                    <div className="flex items-center gap-3">
                      <CheckCircle2 className="h-5 w-5 shrink-0 text-emerald-600" />
                      <div className="text-xs">
                        <p className="font-semibold text-[#3B0F1D]">
                          {booking.status === 'verifikasi_admin'
                            ? 'Bukti DP diterima — menunggu verifikasi Admin'
                            : booking.status === 'dibatalkan'
                              ? 'Booking dibatalkan'
                              : `DP ${formatRupiah(booking.dpAmount)} telah diverifikasi Admin`}
                        </p>
                        {dpPayment?.proofFileName && (
                          <p className="mt-0.5 text-[#5A4A4F]">File: {dpPayment.proofFileName}</p>
                        )}
                      </div>
                    </div>
                    {dpPayment?.proofUrl && (
                      <div className="relative mt-3 h-40 w-full overflow-hidden rounded-xl border border-[#F2D7E0]">
                        <Image
                          src={dpPayment.proofUrl}
                          alt="Bukti pembayaran DP"
                          fill
                          sizes="(max-width: 768px) 100vw, 540px"
                          unoptimized={dpPayment.proofUrl.startsWith('data:')}
                          referrerPolicy="no-referrer"
                          className="object-cover"
                        />
                      </div>
                    )}
                  </div>
                )}
              </div>

              {/* Reschedule Status Banner */}
              {booking.rescheduleStatus !== 'none' && (
                <div className="rounded-[20px] border border-[#E8A0B8] bg-[#FDF2F6] p-5 text-xs text-[#4A1525]">
                  <p className="font-semibold text-[#3B0F1D]">
                    Status Pengajuan Reschedule:{' '}
                    <span className="uppercase text-[#B83B6A]">{booking.rescheduleStatus}</span>
                  </p>
                  {booking.rescheduleRequestedDate && (
                    <p className="mt-1">
                      Permintaan jadwal baru: {formatDateId(booking.rescheduleRequestedDate)} pukul{' '}
                      {booking.rescheduleRequestedSlot} WIB — &ldquo;{booking.rescheduleReason}&rdquo;
                    </p>
                  )}
                </div>
              )}
            </div>

            {/* Right: Summary & Actions */}
            <div className="space-y-5 lg:col-span-5">
              <div className="rounded-[22px] border border-[#F2D7E0] bg-white p-6">
                <h3 className="font-serif text-xl font-semibold text-[#3B0F1D]">
                  Rincian Sesi &amp; Pembayaran
                </h3>
                <ul className="mt-4 space-y-2.5 border-b border-[#F2D7E0] pb-4 text-sm">
                  {booking.details.map((d, i) => (
                    <li key={`${d.treatmentId}-${i}`} className="flex justify-between gap-2">
                      <span className="text-[#4A1525]">
                        {d.treatmentName} {d.quantity > 1 ? `×${d.quantity}` : ''}
                      </span>
                      <span className="shrink-0 font-semibold tabular-nums text-[#3B0F1D]">
                        {formatRupiah(d.subtotal)}
                      </span>
                    </li>
                  ))}
                </ul>

                <div className="mt-4 space-y-2 text-sm">
                  <div className="flex justify-between">
                    <span className="text-[#5A4A4F]">Total Tagihan</span>
                    <span className="font-semibold tabular-nums text-[#3B0F1D]">
                      {formatRupiah(booking.totalPrice)}
                    </span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-[#5A4A4F]">Sudah Dibayar (Terverifikasi)</span>
                    <span className="font-semibold tabular-nums text-emerald-700">
                      {formatRupiah(paidVerified)}
                    </span>
                  </div>
                  <div className="flex justify-between border-t border-[#F2D7E0] pt-2">
                    <span className="font-semibold text-[#3B0F1D]">Sisa Pelunasan</span>
                    <span className="font-serif text-lg font-bold tabular-nums text-[#B83B6A]">
                      {formatRupiah(Math.max(0, booking.totalPrice - paidVerified))}
                    </span>
                  </div>
                </div>

                {booking.eventLocation && (
                  <p className="mt-4 rounded-xl bg-[#FFFBF7] p-3 text-xs text-[#5A4A4F]">
                    <strong>Lokasi:</strong> {booking.eventLocation}
                  </p>
                )}

                <div className="mt-4 flex items-center gap-2 rounded-xl bg-[#FDF2F6] p-3 text-xs text-[#4A1525]">
                  <Bell className="h-4 w-4 shrink-0 text-[#B83B6A]" />
                  <span>
                    {booking.reminderSentAt
                      ? `Auto-Reminder terkirim (${booking.reminderSentAt})`
                      : `Pengingat otomatis aktif via ${booking.reminderChannel.toUpperCase()} H-${state.settings.reminderHoursBefore} jam.`}
                  </span>
                </div>

                <div className="mt-5 flex flex-col gap-2.5">
                  {booking.status !== 'selesai' && booking.status !== 'dibatalkan' && (
                    <button
                      type="button"
                      onClick={() => {
                        setRescheduleDate(booking.bookingDate);
                        setRescheduleSlot('');
                        setRescheduleError('');
                        setRescheduleOpen(true);
                      }}
                      className="inline-flex w-full items-center justify-center gap-2 rounded-full border border-[#4A1525] px-5 py-2.5 text-xs font-semibold text-[#3B0F1D] transition-colors hover:bg-[#4A1525] hover:text-white"
                    >
                      <CalendarClock className="h-4 w-4" />
                      Ajukan Reschedule Jadwal
                    </button>
                  )}
                  <a
                    href={buildWhatsappUrl(
                      state.settings.whatsappNumber,
                      `Halo Admin Moudi Beauty, saya ${booking.customerName} ingin konfirmasi booking #${booking.bookingCode} (${formatDateId(booking.bookingDate)} pukul ${booking.slotTime} WIB).`
                    )}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-emerald-700"
                  >
                    <MessageCircle className="h-4 w-4" />
                    Hubungi Admin via WhatsApp
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Reschedule Modal */}
      {rescheduleOpen && booking && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-[#3B0F1D]/65 p-4 backdrop-blur-xs"
          onClick={() => setRescheduleOpen(false)}
        >
          <div
            className="w-full max-w-lg rounded-[24px] bg-[#FFFBF7] p-6 sm:p-8 shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-center justify-between">
              <h3 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
                Ajukan Reschedule #{booking.bookingCode}
              </h3>
              <button
                type="button"
                onClick={() => setRescheduleOpen(false)}
                className="rounded-full p-1.5 text-[#5A4A4F] hover:bg-[#FCEBF1]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>
            <p className="mt-1 text-xs text-[#5A4A4F]">
              Pilih tanggal dan slot jam baru yang masih tersedia. Pengajuan akan dikonfirmasi oleh Admin.
            </p>

            <form onSubmit={handleSubmitReschedule} className="mt-5 space-y-4">
              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Tanggal Baru
                </label>
                <input
                  type="date"
                  min={todayIso}
                  value={rescheduleDate}
                  onChange={(e) => {
                    setRescheduleDate(e.target.value);
                    setRescheduleSlot('');
                  }}
                  className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-sm text-[#3B0F1D]"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Slot Jam Baru (WIB)
                </label>
                <div className="mt-2 grid grid-cols-3 gap-2 sm:grid-cols-5">
                  {rescheduleSlots.map((sl) => {
                    const avail = sl.status === 'available';
                    const active = rescheduleSlot === sl.slotTime;
                    return (
                      <button
                        key={sl.slotTime}
                        type="button"
                        disabled={!avail}
                        onClick={() => setRescheduleSlot(sl.slotTime)}
                        className={`rounded-xl border py-2 text-xs font-semibold tabular-nums ${
                          !avail
                            ? 'cursor-not-allowed border-[#F2D7E0] bg-[#F6ECEF] text-[#5A4A4F]/50'
                            : active
                              ? 'border-[#B83B6A] bg-[#B83B6A] text-white'
                              : 'border-[#E8A0B8] bg-white text-[#3B0F1D]'
                        }`}
                      >
                        <Clock className="mx-auto mb-0.5 h-3 w-3" />
                        {sl.slotTime}
                      </button>
                    );
                  })}
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Alasan Perubahan Jadwal
                </label>
                <textarea
                  rows={2}
                  required
                  value={rescheduleReason}
                  onChange={(e) => setRescheduleReason(e.target.value)}
                  placeholder="Contoh: Ada jadwal rapat kantor mendadak di jam sebelumnya."
                  className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-sm text-[#3B0F1D]"
                />
              </div>

              {rescheduleError && (
                <p className="rounded-xl bg-rose-50 px-3.5 py-2 text-xs text-rose-700">
                  {rescheduleError}
                </p>
              )}

              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setRescheduleOpen(false)}
                  className="rounded-full border border-[#F2D7E0] px-5 py-2.5 text-xs font-semibold text-[#4A1525]"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="rounded-full bg-[#B83B6A] px-6 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]"
                >
                  Kirim Pengajuan Reschedule
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
