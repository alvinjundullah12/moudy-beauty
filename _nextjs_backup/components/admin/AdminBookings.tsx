'use client';

import React, { useState, useMemo } from 'react';
import Image from 'next/image';
import {
  Plus,
  Search,
  CheckCircle2,
  XCircle,
  Eye,
  Bell,
  CalendarClock,
  X,
  Wallet,
} from 'lucide-react';
import { useMoudi } from '@/lib/store';
import {
  DAILY_SLOTS,
  formatDateId,
  formatRupiah,
  getBookingStatusLabel,
  getServiceTypeLabel,
  getSlotsForDate,
} from '@/lib/booking-logic';
import type { Booking, BookingStatus, DailySlotTime, PaymentMethod, ServiceType } from '@/lib/types';

export default function AdminBookings() {
  const {
    state,
    todayIso,
    createBooking,
    verifyDp,
    rejectDpOrCancel,
    completeBooking,
    processReschedule,
    markReminderSent,
  } = useMoudi();

  const [statusFilter, setStatusFilter] = useState<BookingStatus | 'all'>('all');
  const [query, setQuery] = useState('');
  const [activeBooking, setActiveBooking] = useState<Booking | null>(null);
  const [settlementMethod, setSettlementMethod] = useState<PaymentMethod>('qris');

  // Manual Booking Modal State
  const [manualOpen, setManualOpen] = useState(false);
  const [mName, setMName] = useState('');
  const [mPhone, setMPhone] = useState('');
  const [mType, setMType] = useState<ServiceType>('studio');
  const [mDate, setMDate] = useState(todayIso);
  const [mSlot, setMSlot] = useState<DailySlotTime>('15:00');
  const [mTreatmentId, setMTreatmentId] = useState(state.treatments[0]?.id ?? 'trt-1');
  const [mGuests, setMGuests] = useState(1);
  const [mLocation, setMLocation] = useState('');
  const [mError, setMError] = useState('');

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    return state.bookings.filter((b) => {
      if (statusFilter !== 'all' && b.status !== statusFilter) return false;
      if (
        q &&
        !b.bookingCode.toLowerCase().includes(q) &&
        !b.customerName.toLowerCase().includes(q) &&
        !b.customerPhone.toLowerCase().includes(q)
      ) {
        return false;
      }
      return true;
    });
  }, [state.bookings, statusFilter, query]);

  const manualSlots = useMemo(
    () => getSlotsForDate(mDate, state.schedules, state.bookings),
    [mDate, state.schedules, state.bookings]
  );

  // Keep detail modal synced with latest state
  const syncedActive = activeBooking
    ? state.bookings.find((b) => b.id === activeBooking.id) ?? null
    : null;

  const activePayments = syncedActive
    ? state.payments.filter((p) => p.bookingId === syncedActive.id)
    : [];

  const handleManualSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setMError('');
    const res = createBooking({
      customerName: mName,
      customerPhone: mPhone,
      serviceType: mType,
      bookingDate: mDate,
      slotTime: mSlot,
      guestCount: mGuests,
      treatmentIds: [mTreatmentId],
      eventLocation: mType !== 'studio' ? mLocation : undefined,
      isManualByAdmin: true,
    });
    if (!res.ok) {
      setMError(res.error ?? 'Gagal membuat booking manual.');
      return;
    }
    setManualOpen(false);
    setMName('');
    setMPhone('');
    setMLocation('');
  };

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Verifikasi DP · Pelunasan · Reschedule
          </p>
          <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
            Manajemen Pemesanan
          </h1>
        </div>
        <button
          type="button"
          onClick={() => {
            setMError('');
            setManualOpen(true);
          }}
          className="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#9E2D58]"
        >
          <Plus className="h-4 w-4" />
          Booking Manual
        </button>
      </div>

      {/* Filters */}
      <div className="flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
        <div className="flex flex-wrap gap-2">
          {(
            [
              { id: 'all', label: 'Semua' },
              { id: 'menunggu_dp', label: 'Menunggu DP' },
              { id: 'verifikasi_admin', label: 'Verifikasi Admin' },
              { id: 'dikonfirmasi', label: 'Dikonfirmasi' },
              { id: 'selesai', label: 'Selesai' },
              { id: 'dibatalkan', label: 'Dibatalkan' },
            ] as const
          ).map((st) => (
            <button
              key={st.id}
              type="button"
              onClick={() => setStatusFilter(st.id)}
              className={`rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors ${
                statusFilter === st.id
                  ? 'bg-[#4A1525] text-white'
                  : 'border border-[#F2D7E0] bg-white text-[#5A4A4F] hover:border-[#B83B6A]'
              }`}
            >
              {st.label}
            </button>
          ))}
        </div>

        <div className="relative w-full lg:w-72">
          <Search className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#5A4A4F]" />
          <input
            type="text"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Cari #MB, nama, WA..."
            className="w-full rounded-full border border-[#F2D7E0] bg-white py-2 pl-10 pr-4 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
          />
        </div>
      </div>

      {/* Table */}
      <div className="overflow-x-auto rounded-[22px] border border-[#F2D7E0] bg-white">
        <table className="w-full text-left text-sm">
          <thead className="border-b border-[#F2D7E0] bg-[#FDF2F6] text-xs uppercase tracking-wider text-[#4A1525]">
            <tr>
              <th className="px-5 py-3.5">Kode</th>
              <th className="px-5 py-3.5">Pelanggan</th>
              <th className="px-5 py-3.5">Jadwal (WIB)</th>
              <th className="px-5 py-3.5">Status</th>
              <th className="px-5 py-3.5 text-right">Total</th>
              <th className="px-5 py-3.5 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-[#F2D7E0]">
            {filtered.map((b) => (
              <tr key={b.id} className="hover:bg-[#FFFBF7]">
                <td className="px-5 py-3.5">
                  <p className="font-semibold tabular-nums text-[#3B0F1D]">#{b.bookingCode}</p>
                  {b.rescheduleStatus === 'pending' && (
                    <span className="mt-1 inline-block text-[11px] font-semibold text-[#B83B6A]">
                      Minta Reschedule
                    </span>
                  )}
                </td>
                <td className="px-5 py-3.5">
                  <p className="font-medium text-[#3B0F1D]">{b.customerName}</p>
                  <p className="text-xs text-[#5A4A4F]">
                    {b.customerPhone} · {getServiceTypeLabel(b.serviceType)}
                  </p>
                </td>
                <td className="px-5 py-3.5 text-xs tabular-nums text-[#4A1525]">
                  {formatDateId(b.bookingDate)} · {b.slotTime} WIB
                </td>
                <td className="px-5 py-3.5 whitespace-nowrap">
                  <span
                    className={`inline-flex whitespace-nowrap rounded-full px-3 py-1 text-[11px] font-semibold ${
                      b.status === 'dikonfirmasi' || b.status === 'selesai'
                        ? 'bg-emerald-50 text-emerald-700'
                        : b.status === 'dibatalkan'
                          ? 'bg-rose-50 text-rose-700'
                          : 'bg-[#FCEBF1] text-[#B83B6A]'
                    }`}
                  >
                    {getBookingStatusLabel(b.status)}
                  </span>
                </td>
                <td className="px-5 py-3.5 whitespace-nowrap text-right font-semibold tabular-nums text-[#3B0F1D]">
                  {formatRupiah(b.totalPrice)}
                </td>
                <td className="px-5 py-3.5 whitespace-nowrap text-right">
                  <div className="inline-flex items-center gap-1.5">
                    {(b.status === 'verifikasi_admin' || b.status === 'menunggu_dp') && (
                      <button
                        type="button"
                        onClick={() => verifyDp(b.id)}
                        title="Verifikasi DP & Konfirmasi"
                        className="whitespace-nowrap rounded-full bg-emerald-600 px-3.5 py-1.5 text-[11px] font-semibold text-white hover:bg-emerald-700"
                      >
                        Verifikasi DP
                      </button>
                    )}
                    <button
                      type="button"
                      onClick={() => setActiveBooking(b)}
                      className="inline-flex whitespace-nowrap items-center gap-1 rounded-full border border-[#F2D7E0] px-3 py-1.5 text-[11px] font-semibold text-[#4A1525] hover:border-[#B83B6A] hover:text-[#B83B6A]"
                    >
                      <Eye className="h-3.5 w-3.5" />
                      Detail
                    </button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {/* Booking Detail & Verification Modal */}
      {syncedActive && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-[#3B0F1D]/65 p-4 backdrop-blur-xs"
          onClick={() => setActiveBooking(null)}
        >
          <div
            className="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-[24px] bg-[#FFFBF7] p-6 sm:p-8 shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-start justify-between gap-4 border-b border-[#F2D7E0] pb-4">
              <div>
                <p className="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">
                  Detail Pemesanan &amp; Verifikasi
                </p>
                <h2 className="mt-1 font-serif text-2xl font-semibold tabular-nums text-[#3B0F1D]">
                  #{syncedActive.bookingCode} · {syncedActive.customerName}
                </h2>
                <p className="text-xs text-[#5A4A4F]">
                  {syncedActive.customerPhone} · {formatDateId(syncedActive.bookingDate)} pukul{' '}
                  {syncedActive.slotTime} WIB
                </p>
              </div>
              <button
                type="button"
                onClick={() => setActiveBooking(null)}
                className="rounded-full p-1.5 text-[#5A4A4F] hover:bg-[#FCEBF1]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <div className="mt-5 space-y-5 text-sm">
              {/* Items */}
              <div className="rounded-2xl border border-[#F2D7E0] bg-white p-4">
                <p className="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">
                  Layanan ({syncedActive.guestCount} orang)
                </p>
                <ul className="mt-2 space-y-1.5 text-xs">
                  {syncedActive.details.map((d, idx) => (
                    <li key={idx} className="flex justify-between">
                      <span className="text-[#4A1525]">{d.treatmentName}</span>
                      <span className="font-semibold tabular-nums">{formatRupiah(d.subtotal)}</span>
                    </li>
                  ))}
                </ul>
                <div className="mt-3 flex justify-between border-t border-[#F2D7E0] pt-2 font-semibold text-[#3B0F1D]">
                  <span>Total</span>
                  <span className="tabular-nums">{formatRupiah(syncedActive.totalPrice)}</span>
                </div>
                {syncedActive.eventLocation && (
                  <p className="mt-2 text-xs text-[#5A4A4F]">
                    <strong>Lokasi:</strong> {syncedActive.eventLocation}
                  </p>
                )}
                {syncedActive.notes && (
                  <p className="mt-1 text-xs text-[#5A4A4F]">
                    <strong>Catatan:</strong> {syncedActive.notes}
                  </p>
                )}
              </div>

              {/* Bukti DP */}
              <div className="rounded-2xl border border-[#F2D7E0] bg-white p-4">
                <p className="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">
                  Riwayat Pembayaran &amp; Bukti DP
                </p>
                {activePayments.length === 0 ? (
                  <p className="mt-2 text-xs text-[#B83B6A]">
                    Pelanggan belum mengunggah bukti transfer DP.
                  </p>
                ) : (
                  <div className="mt-3 space-y-3">
                    {activePayments.map((p) => (
                      <div
                        key={p.id}
                        className="rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] p-3 text-xs"
                      >
                        <div className="flex justify-between">
                          <span className="font-semibold uppercase text-[#3B0F1D]">
                            {p.paymentType} · {p.method.replace('_', ' ')}
                          </span>
                          <span className="font-bold tabular-nums text-[#B83B6A]">
                            {formatRupiah(p.amount)} ({p.status})
                          </span>
                        </div>
                        {p.proofUrl && (
                          <div className="relative mt-2.5 h-36 w-full overflow-hidden rounded-lg border border-[#F2D7E0]">
                            <Image
                              src={p.proofUrl}
                              alt="Bukti DP"
                              fill
                              sizes="(max-width: 768px) 100vw, 540px"
                              unoptimized={p.proofUrl.startsWith('data:')}
                              referrerPolicy="no-referrer"
                              className="object-cover"
                            />
                          </div>
                        )}
                      </div>
                    ))}
                  </div>
                )}
              </div>

              {/* Pending Reschedule Action */}
              {syncedActive.rescheduleStatus === 'pending' && (
                <div className="rounded-2xl border border-[#B83B6A] bg-[#FDF2F6] p-4 text-xs">
                  <div className="flex items-center gap-2 font-semibold text-[#3B0F1D]">
                    <CalendarClock className="h-4 w-4 text-[#B83B6A]" />
                    Permintaan Reschedule Pelanggan
                  </div>
                  <p className="mt-1 text-[#4A1525]">
                    Jadwal baru diminta:{' '}
                    <strong>
                      {formatDateId(syncedActive.rescheduleRequestedDate ?? '')} pukul{' '}
                      {syncedActive.rescheduleRequestedSlot} WIB
                    </strong>
                  </p>
                  <p className="mt-1 text-[#5A4A4F]">Alasan: {syncedActive.rescheduleReason}</p>
                  <div className="mt-3 flex gap-2">
                    <button
                      type="button"
                      onClick={() => processReschedule(syncedActive.id, true)}
                      className="rounded-full bg-emerald-600 px-4 py-1.5 font-semibold text-white hover:bg-emerald-700"
                    >
                      Setujui Pindah Jadwal
                    </button>
                    <button
                      type="button"
                      onClick={() => processReschedule(syncedActive.id, false)}
                      className="rounded-full border border-rose-300 bg-white px-4 py-1.5 font-semibold text-rose-700"
                    >
                      Tolak Reschedule
                    </button>
                  </div>
                </div>
              )}

              {/* Actions Bar */}
              <div className="flex flex-wrap items-center justify-between gap-3 border-t border-[#F2D7E0] pt-4">
                <button
                  type="button"
                  onClick={() => markReminderSent(syncedActive.id)}
                  className="inline-flex items-center gap-1.5 rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-xs font-semibold text-[#4A1525] hover:border-[#B83B6A]"
                >
                  <Bell className="h-3.5 w-3.5 text-[#B83B6A]" />
                  {syncedActive.reminderSentAt ? 'Kirim Ulang Pengingat' : 'Kirim Auto-Reminder'}
                </button>

                <div className="flex flex-wrap items-center gap-2">
                  {(syncedActive.status === 'menunggu_dp' ||
                    syncedActive.status === 'verifikasi_admin') && (
                    <>
                      <button
                        type="button"
                        onClick={() => verifyDp(syncedActive.id)}
                        className="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700"
                      >
                        <CheckCircle2 className="h-3.5 w-3.5" />
                        Verifikasi DP
                      </button>
                      <button
                        type="button"
                        onClick={() =>
                          rejectDpOrCancel(syncedActive.id, 'Dibatalkan oleh Admin', true)
                        }
                        className="inline-flex items-center gap-1.5 rounded-full border border-rose-300 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50"
                      >
                        <XCircle className="h-3.5 w-3.5" />
                        Batalkan &amp; Buka Slot
                      </button>
                    </>
                  )}

                  {syncedActive.status === 'dikonfirmasi' && (
                    <div className="flex flex-wrap items-center gap-2">
                      <select
                        value={settlementMethod}
                        onChange={(e) => setSettlementMethod(e.target.value as PaymentMethod)}
                        className="rounded-full border border-[#F2D7E0] bg-white px-3 py-2 text-xs text-[#3B0F1D]"
                      >
                        <option value="qris">Pelunasan QRIS</option>
                        <option value="transfer_bank">Pelunasan Transfer</option>
                        <option value="tunai">Pelunasan Tunai</option>
                      </select>
                      <button
                        type="button"
                        onClick={() => completeBooking(syncedActive.id, settlementMethod)}
                        className="inline-flex items-center gap-1.5 rounded-full bg-[#B83B6A] px-4 py-2 text-xs font-semibold text-white hover:bg-[#9E2D58]"
                      >
                        <Wallet className="h-3.5 w-3.5" />
                        Selesaikan &amp; Lunas
                      </button>
                    </div>
                  )}
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Manual Booking Modal */}
      {manualOpen && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-[#3B0F1D]/65 p-4 backdrop-blur-xs"
          onClick={() => setManualOpen(false)}
        >
          <div
            className="w-full max-w-lg rounded-[24px] bg-[#FFFBF7] p-6 sm:p-8 shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-center justify-between">
              <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
                Tambah Booking Manual (Walk-In / WA)
              </h2>
              <button
                type="button"
                onClick={() => setManualOpen(false)}
                className="rounded-full p-1.5 text-[#5A4A4F] hover:bg-[#FCEBF1]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <form onSubmit={handleManualSubmit} className="mt-5 space-y-4 text-sm">
              <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <input
                  type="text"
                  required
                  value={mName}
                  onChange={(e) => setMName(e.target.value)}
                  placeholder="Nama pelanggan *"
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                />
                <input
                  type="tel"
                  required
                  value={mPhone}
                  onChange={(e) => setMPhone(e.target.value)}
                  placeholder="Nomor WhatsApp *"
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                />
              </div>

              <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <select
                  value={mType}
                  onChange={(e) => setMType(e.target.value as ServiceType)}
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                >
                  <option value="studio">Studio Ciracas</option>
                  <option value="wedding">Home Treatment Wedding</option>
                  <option value="nail_tour">Program Nail Tour</option>
                </select>
                <input
                  type="number"
                  min={1}
                  max={10}
                  value={mGuests}
                  onChange={(e) => setMGuests(Number(e.target.value) || 1)}
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                />
              </div>

              <select
                value={mTreatmentId}
                onChange={(e) => setMTreatmentId(e.target.value)}
                className="w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
              >
                {state.treatments
                  .filter((t) => t.isActive)
                  .map((t) => (
                    <option key={t.id} value={t.id}>
                      {t.name} ({formatRupiah(t.price)})
                    </option>
                  ))}
              </select>

              <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <input
                  type="date"
                  value={mDate}
                  onChange={(e) => setMDate(e.target.value)}
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                />
                <select
                  value={mSlot}
                  onChange={(e) => setMSlot(e.target.value as DailySlotTime)}
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                >
                  {DAILY_SLOTS.map((sl) => {
                    const info = manualSlots.find((s) => s.slotTime === sl);
                    const avail = info?.status === 'available';
                    return (
                      <option key={sl} value={sl} disabled={!avail}>
                        {sl} WIB ({avail ? 'Tersedia' : info?.status === 'booked' ? 'Penuh' : 'Tutup'})
                      </option>
                    );
                  })}
                </select>
              </div>

              {mType !== 'studio' && (
                <input
                  type="text"
                  required
                  value={mLocation}
                  onChange={(e) => setMLocation(e.target.value)}
                  placeholder="Alamat hotel / lokasi event *"
                  className="w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                />
              )}

              {mError && (
                <p className="rounded-xl bg-rose-50 px-3.5 py-2 text-xs text-rose-700">{mError}</p>
              )}

              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setManualOpen(false)}
                  className="rounded-full border border-[#F2D7E0] px-5 py-2.5 text-xs font-semibold text-[#4A1525]"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="rounded-full bg-[#B83B6A] px-6 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]"
                >
                  Simpan &amp; Kunci Slot
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
