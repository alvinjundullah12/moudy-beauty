'use client';

import React, { useState, useMemo } from 'react';
import { Calendar, Clock, Lock, Unlock, MapPin, Plus } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import {
  DAILY_SLOTS,
  formatDateId,
  getServiceTypeLabel,
  getSlotsForDate,
} from '@/lib/booking-logic';
import type { DailySlotTime, ServiceType } from '@/lib/types';

export default function AdminSchedules() {
  const { state, todayIso, upsertScheduleSlot } = useMoudi();
  const [selectedDate, setSelectedDate] = useState(todayIso);

  // Special Event (Wedding / Nail Tour) creator
  const [eventDate, setEventDate] = useState(todayIso);
  const [eventSlot, setEventSlot] = useState<DailySlotTime>('13:00');
  const [eventType, setEventType] = useState<Exclude<ServiceType, 'studio'>>('nail_tour');
  const [eventTitle, setEventTitle] = useState('');
  const [eventLocation, setEventLocation] = useState('');

  const dailySlots = useMemo(
    () => getSlotsForDate(selectedDate, state.schedules, state.bookings),
    [selectedDate, state.schedules, state.bookings]
  );

  const specialSchedules = useMemo(
    () =>
      state.schedules.filter(
        (s) => s.serviceType === 'wedding' || s.serviceType === 'nail_tour'
      ),
    [state.schedules]
  );

  const handleToggleBlock = (slotTime: DailySlotTime, currentStatus: 'available' | 'booked' | 'blocked') => {
    if (currentStatus === 'booked') return;
    upsertScheduleSlot({
      date: selectedDate,
      slotTime,
      serviceType: 'studio',
      status: currentStatus === 'blocked' ? 'available' : 'blocked',
      blockReason:
        currentStatus === 'blocked'
          ? undefined
          : 'Slot ditutup sementara oleh Admin Moudi Beauty',
    });
  };

  const handleAddEventSlot = (e: React.FormEvent) => {
    e.preventDefault();
    if (!eventTitle.trim() || !eventLocation.trim()) return;
    upsertScheduleSlot({
      date: eventDate,
      slotTime: eventSlot,
      serviceType: eventType,
      status: 'available',
      eventTitle: eventTitle.trim(),
      eventLocation: eventLocation.trim(),
    });
    setEventTitle('');
    setEventLocation('');
  };

  return (
    <div className="space-y-8">
      <div>
        <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
          Kontrol 5 Slot Harian Real-Time · Anti Double-Booking
        </p>
        <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
          Jadwal &amp; Manajemen Slot
        </h1>
      </div>

      {/* Daily 5-Slot Monitor */}
      <section className="rounded-[22px] border border-[#F2D7E0] bg-white p-6">
        <div className="flex flex-wrap items-center justify-between gap-4 border-b border-[#F2D7E0] pb-4">
          <div>
            <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
              Monitor 5 Slot ({formatDateId(selectedDate)})
            </h2>
            <p className="text-xs text-[#5A4A4F]">
              Blokir atau buka kembali slot harian (11:00 – 19:00 WIB). Slot yang sudah dibooking
              otomatis terkunci.
            </p>
          </div>
          <div className="relative">
            <Calendar className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#B83B6A]" />
            <input
              type="date"
              value={selectedDate}
              onChange={(e) => setSelectedDate(e.target.value)}
              className="rounded-full border border-[#F2D7E0] bg-[#FFFBF7] py-2 pl-9 pr-4 text-xs font-semibold text-[#3B0F1D]"
            />
          </div>
        </div>

        <div className="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
          {dailySlots.map((slot) => {
            const bookedRecord = slot.bookingId
              ? state.bookings.find((b) => b.id === slot.bookingId)
              : null;
            return (
              <div
                key={slot.slotTime}
                className={`flex flex-col justify-between rounded-2xl border p-4 ${
                  slot.status === 'booked'
                    ? 'border-[#B83B6A]/40 bg-[#FDF2F6]'
                    : slot.status === 'blocked'
                      ? 'border-stone-200 bg-stone-50'
                      : 'border-emerald-200 bg-emerald-50/40'
                }`}
              >
                <div>
                  <div className="flex items-center justify-between">
                    <span className="inline-flex items-center gap-1 font-serif text-xl font-semibold tabular-nums text-[#3B0F1D]">
                      <Clock className="h-4 w-4 text-[#B83B6A]" />
                      {slot.slotTime}
                    </span>
                    <span
                      className={`rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase ${
                        slot.status === 'booked'
                          ? 'bg-[#B83B6A] text-white'
                          : slot.status === 'blocked'
                            ? 'bg-stone-600 text-white'
                            : 'bg-emerald-600 text-white'
                      }`}
                    >
                      {slot.status === 'booked'
                        ? 'Terisi'
                        : slot.status === 'blocked'
                          ? 'Ditutup'
                          : 'Tersedia'}
                    </span>
                  </div>

                  <p className="mt-3 text-xs font-medium text-[#4A1525]">
                    {bookedRecord
                      ? `${bookedRecord.customerName} (#${bookedRecord.bookingCode})`
                      : slot.status === 'blocked'
                        ? slot.blockReason ?? 'Ditutup oleh Admin'
                        : slot.eventTitle ?? 'Siap menerima reservasi'}
                  </p>
                </div>

                {slot.status !== 'booked' ? (
                  <button
                    type="button"
                    onClick={() => handleToggleBlock(slot.slotTime, slot.status)}
                    className={`mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-full px-3 py-2 text-xs font-semibold transition-colors ${
                      slot.status === 'blocked'
                        ? 'bg-emerald-600 text-white hover:bg-emerald-700'
                        : 'border border-[#4A1525]/25 bg-white text-[#4A1525] hover:bg-[#4A1525] hover:text-white'
                    }`}
                  >
                    {slot.status === 'blocked' ? (
                      <>
                        <Unlock className="h-3.5 w-3.5" />
                        Buka Slot
                      </>
                    ) : (
                      <>
                        <Lock className="h-3.5 w-3.5" />
                        Blokir Slot
                      </>
                    )}
                  </button>
                ) : (
                  <p className="mt-4 text-center text-[11px] font-semibold text-[#B83B6A]">
                    Terkunci Otomatis
                  </p>
                )}
              </div>
            );
          })}
        </div>
      </section>

      {/* Special Event Schedules: Wedding & Nail Tour */}
      <section className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className="rounded-[22px] border border-[#F2D7E0] bg-white p-6 lg:col-span-5">
          <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
            Jadwalkan Home Wedding / Nail Tour
          </h2>
          <p className="mt-1 text-xs text-[#5A4A4F]">
            Tandai slot khusus untuk layanan Home Treatment Wedding atau pop-up Program Nail Tour.
          </p>

          <form onSubmit={handleAddEventSlot} className="mt-4 space-y-3 text-sm">
            <select
              value={eventType}
              onChange={(e) => setEventType(e.target.value as Exclude<ServiceType, 'studio'>)}
              className="w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2.5 text-[#3B0F1D]"
            >
              <option value="nail_tour">Program Nail Tour (Pop-Up Mall/Event)</option>
              <option value="wedding">Home Treatment Wedding (Prioritas CPW)</option>
            </select>
            <div className="grid grid-cols-2 gap-3">
              <input
                type="date"
                value={eventDate}
                onChange={(e) => setEventDate(e.target.value)}
                className="rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3 py-2.5 text-xs text-[#3B0F1D]"
              />
              <select
                value={eventSlot}
                onChange={(e) => setEventSlot(e.target.value as DailySlotTime)}
                className="rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3 py-2.5 text-xs text-[#3B0F1D]"
              >
                {DAILY_SLOTS.map((sl) => (
                  <option key={sl} value={sl}>
                    {sl} WIB
                  </option>
                ))}
              </select>
            </div>
            <input
              type="text"
              required
              value={eventTitle}
              onChange={(e) => setEventTitle(e.target.value)}
              placeholder="Nama Event / Program (cth: Nail Tour Grand Indonesia)"
              className="w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2.5 text-xs text-[#3B0F1D]"
            />
            <input
              type="text"
              required
              value={eventLocation}
              onChange={(e) => setEventLocation(e.target.value)}
              placeholder="Lokasi Mall / Area Hotel Jabodetabek"
              className="w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2.5 text-xs text-[#3B0F1D]"
            />
            <button
              type="submit"
              className="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]"
            >
              <Plus className="h-4 w-4" />
              Simpan Jadwal Event
            </button>
          </form>
        </div>

        <div className="rounded-[22px] border border-[#F2D7E0] bg-white p-6 lg:col-span-7">
          <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
            Agenda Home Wedding &amp; Nail Tour Aktif
          </h2>
          <div className="mt-4 space-y-3">
            {specialSchedules.length === 0 ? (
              <p className="text-xs text-[#5A4A4F]">Belum ada agenda khusus terjadwal.</p>
            ) : (
              specialSchedules.map((ev) => (
                <div
                  key={ev.id}
                  className="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#F2D7E0] bg-[#FDF2F6] p-4"
                >
                  <div>
                    <p className="text-[11px] font-bold uppercase tracking-wider text-[#B83B6A]">
                      {getServiceTypeLabel(ev.serviceType)} · {formatDateId(ev.date)} · {ev.slotTime}{' '}
                      WIB
                    </p>
                    <p className="mt-0.5 font-serif text-base font-semibold text-[#3B0F1D]">
                      {ev.eventTitle ?? 'Slot Khusus'}
                    </p>
                    {ev.eventLocation && (
                      <p className="mt-0.5 inline-flex items-center gap-1 text-xs text-[#5A4A4F]">
                        <MapPin className="h-3.5 w-3.5 text-[#B83B6A]" />
                        {ev.eventLocation}
                      </p>
                    )}
                  </div>
                  <button
                    type="button"
                    onClick={() => setSelectedDate(ev.date)}
                    className="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-[#4A1525] border border-[#F2D7E0] hover:border-[#B83B6A]"
                  >
                    Lihat Hari Ini
                  </button>
                </div>
              ))
            )}
          </div>
        </div>
      </section>
    </div>
  );
}
