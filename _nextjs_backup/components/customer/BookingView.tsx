'use client';

import React, { useState, useMemo } from 'react';
import Image from 'next/image';
import {
  Calendar,
  Clock,
  Users,
  MapPin,
  Upload,
  Check,
  AlertCircle,
  Sparkles,
  Building2,
  Home,
  Ticket,
  Bell,
} from 'lucide-react';
import { useMoudi } from '@/lib/store';
import {
  calculateBookingSummary,
  formatDateId,
  formatRupiah,
  getCategoryLabel,
  getServiceTypeLabel,
  getSlotsForDate,
} from '@/lib/booking-logic';
import type { Booking, DailySlotTime, ServiceType } from '@/lib/types';

interface BookingViewProps {
  initialTreatmentId?: string;
  initialServiceType?: ServiceType;
  initialDesignId?: string;
  onBookingCreated: (booking: Booking) => void;
}

export default function BookingView({
  initialTreatmentId,
  initialServiceType,
  initialDesignId,
  onBookingCreated,
}: BookingViewProps) {
  const { state, currentUser, todayIso, createBooking } = useMoudi();

  const [serviceType, setServiceType] = useState<ServiceType>(initialServiceType ?? 'studio');
  const [selectedIds, setSelectedIds] = useState<string[]>(
    initialTreatmentId ? [initialTreatmentId] : ['trt-2']
  );
  const [bookingDate, setBookingDate] = useState<string>(todayIso);
  const [slotTime, setSlotTime] = useState<DailySlotTime | ''>('');
  const [guestCount, setGuestCount] = useState<number>(initialServiceType === 'wedding' ? 3 : 1);
  const [designReferenceId, setDesignReferenceId] = useState<string>(initialDesignId ?? '');
  const [customDesignPreview, setCustomDesignPreview] = useState<string>('');
  const [customerName, setCustomerName] = useState<string>(currentUser?.name ?? '');
  const [customerPhone, setCustomerPhone] = useState<string>(currentUser?.phone ?? '');
  const [eventLocation, setEventLocation] = useState<string>('');
  const [notes, setNotes] = useState<string>('');
  const [reminderChannel, setReminderChannel] = useState<'whatsapp' | 'email'>('whatsapp');
  const [errorMsg, setErrorMsg] = useState<string>('');

  const activeTreatments = useMemo(
    () => state.treatments.filter((t) => t.isActive),
    [state.treatments]
  );

  const slots = useMemo(
    () => getSlotsForDate(bookingDate, state.schedules, state.bookings),
    [bookingDate, state.schedules, state.bookings]
  );

  const summary = useMemo(
    () =>
      calculateBookingSummary(
        state.treatments,
        selectedIds,
        guestCount,
        state.settings.defaultDpAmount
      ),
    [state.treatments, selectedIds, guestCount, state.settings.defaultDpAmount]
  );

  const toggleTreatment = (id: string) => {
    setSelectedIds((prev) =>
      prev.includes(id) ? prev.filter((item) => item !== id) : [...prev, id]
    );
  };

  const handleServiceTypeChange = (nextType: ServiceType) => {
    setServiceType(nextType);
    if (nextType === 'wedding') {
      if (!selectedIds.includes('trt-11')) setSelectedIds(['trt-11']);
      if (guestCount < 2) setGuestCount(2);
    } else if (nextType === 'nail_tour') {
      if (!selectedIds.includes('trt-12')) setSelectedIds(['trt-12']);
      const tourEvent = state.schedules.find((s) => s.serviceType === 'nail_tour');
      if (tourEvent?.eventLocation && !eventLocation) {
        setEventLocation(tourEvent.eventLocation);
        setBookingDate(tourEvent.date);
      }
    }
  };

  const handleCustomPhotoUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => {
      if (typeof reader.result === 'string') {
        setCustomDesignPreview(reader.result);
      }
    };
    reader.readAsDataURL(file);
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');
    if (!slotTime) {
      setErrorMsg('Silakan pilih salah satu slot jam WIB yang tersedia terlebih dahulu.');
      return;
    }
    const result = createBooking({
      customerName,
      customerPhone,
      serviceType,
      bookingDate,
      slotTime,
      guestCount,
      treatmentIds: selectedIds,
      designReferenceId: designReferenceId || undefined,
      customDesignPreview: customDesignPreview || undefined,
      eventLocation: serviceType !== 'studio' ? eventLocation : undefined,
      notes,
      reminderChannel,
    });
    if (!result.ok || !result.booking) {
      setErrorMsg(result.error ?? 'Gagal membuat booking. Mohon periksa kembali isian Anda.');
      return;
    }
    onBookingCreated(result.booking);
  };

  return (
    <div className="mx-auto max-w-7xl px-5 py-12 sm:px-8">
      <div className="border-b border-[#F2D7E0] pb-7">
        <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
          Reservasi Real-Time · Anti Double-Booking
        </p>
        <h1 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
          Form Booking Perawatan Moudi Beauty
        </h1>
        <p className="mt-2 max-w-2xl text-sm text-[#5A4A4F]">
          Pilih jenis layanan, tanggal, serta salah satu dari 5 slot waktu harian (11:00–19:00 WIB).
          Slot yang sudah terisi otomatis terkunci untuk menjamin kenyamanan sesi Anda.
        </p>
      </div>

      <form onSubmit={handleSubmit} className="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
        {/* Left Form Steps */}
        <div className="space-y-8 lg:col-span-8">
          {/* Step 1: Jenis Layanan */}
          <section className="rounded-[20px] border border-[#F2D7E0] bg-white p-6">
            <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
              1. Pilih Tipe Reservasi
            </h2>
            <div className="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
              {[
                {
                  id: 'studio' as ServiceType,
                  icon: Building2,
                  title: 'Studio Ciracas',
                  sub: 'Kunjungan langsung ke butik',
                },
                {
                  id: 'wedding' as ServiceType,
                  icon: Home,
                  title: 'Home Treatment Wedding',
                  sub: 'CPW & Bridesmaids ke hotel/rumah',
                },
                {
                  id: 'nail_tour' as ServiceType,
                  icon: Ticket,
                  title: 'Program Nail Tour',
                  sub: 'Pop-up event lokasi terbatas',
                },
              ].map((opt) => {
                const Icon = opt.icon;
                const active = serviceType === opt.id;
                return (
                  <button
                    key={opt.id}
                    type="button"
                    onClick={() => handleServiceTypeChange(opt.id)}
                    className={`flex flex-col items-start rounded-2xl border p-4 text-left transition-all ${
                      active
                        ? 'border-[#B83B6A] bg-[#FCEBF1] shadow-[0_6px_18px_-10px_rgba(184,59,106,0.45)]'
                        : 'border-[#F2D7E0] bg-[#FFFBF7] hover:border-[#E8A0B8]'
                    }`}
                  >
                    <Icon
                      className={`h-5 w-5 ${active ? 'text-[#B83B6A]' : 'text-[#5A4A4F]'}`}
                    />
                    <span className="mt-2.5 text-sm font-semibold text-[#3B0F1D]">{opt.title}</span>
                    <span className="mt-0.5 text-xs text-[#5A4A4F]">{opt.sub}</span>
                  </button>
                );
              })}
            </div>
          </section>

          {/* Step 2: Pilih Layanan (Multi-Select) */}
          <section className="rounded-[20px] border border-[#F2D7E0] bg-white p-6">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
                2. Pilih Menu Perawatan
              </h2>
              <span className="text-xs font-medium text-[#B83B6A]">
                Bisa pilih lebih dari 1 layanan
              </span>
            </div>

            <div className="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
              {activeTreatments.map((t) => {
                const checked = selectedIds.includes(t.id);
                return (
                  <button
                    key={t.id}
                    type="button"
                    onClick={() => toggleTreatment(t.id)}
                    className={`flex items-start justify-between gap-3 rounded-2xl border p-4 text-left transition-all ${
                      checked
                        ? 'border-[#B83B6A] bg-[#FDF2F6]'
                        : 'border-[#F2D7E0] bg-[#FFFBF7] hover:border-[#E8A0B8]'
                    }`}
                  >
                    <div className="min-w-0">
                      <p className="text-[11px] font-semibold uppercase tracking-wider text-[#B83B6A]">
                        {getCategoryLabel(t.category)} · {t.durationMinutes} mnt
                      </p>
                      <p className="mt-0.5 text-sm font-semibold text-[#3B0F1D]">{t.name}</p>
                      <p className="mt-1 text-sm font-semibold tabular-nums text-[#4A1525]">
                        {formatRupiah(t.price)}
                      </p>
                    </div>
                    <span
                      className={`mt-1 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border ${
                        checked
                          ? 'border-[#B83B6A] bg-[#B83B6A] text-white'
                          : 'border-[#E8A0B8] bg-white'
                      }`}
                    >
                      {checked && <Check className="h-3.5 w-3.5" />}
                    </span>
                  </button>
                );
              })}
            </div>
          </section>

          {/* Step 3: Tanggal & 5 Slot Real-Time */}
          <section className="rounded-[20px] border border-[#F2D7E0] bg-white p-6">
            <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
              3. Pilih Tanggal &amp; Slot Jam (WIB)
            </h2>

            <div className="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Tanggal Treatment
                </label>
                <div className="relative mt-2">
                  <Calendar className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#B83B6A]" />
                  <input
                    type="date"
                    min={todayIso}
                    value={bookingDate}
                    onChange={(e) => {
                      setBookingDate(e.target.value);
                      setSlotTime('');
                    }}
                    className="w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] py-2.5 pl-10 pr-4 text-sm font-medium text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                  />
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Jumlah Orang (Grup / Bridesmaids)
                </label>
                <div className="relative mt-2">
                  <Users className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#B83B6A]" />
                  <input
                    type="number"
                    min={1}
                    max={10}
                    value={guestCount}
                    onChange={(e) => setGuestCount(Math.max(1, Math.min(10, Number(e.target.value) || 1)))}
                    className="w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] py-2.5 pl-10 pr-4 text-sm font-medium tabular-nums text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                  />
                </div>
              </div>
            </div>

            <div className="mt-6">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <p className="text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Ketersediaan 5 Slot Harian ({formatDateId(bookingDate)})
                </p>
                <p className="text-xs text-[#5A4A4F]">
                  Slot <span className="font-semibold text-[#B83B6A]">Penuh</span> otomatis terkunci
                </p>
              </div>
              <div className="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-5">
                {slots.map((slot) => {
                  const isAvailable = slot.status === 'available';
                  const isSelected = slotTime === slot.slotTime;
                  return (
                    <button
                      key={slot.slotTime}
                      type="button"
                      disabled={!isAvailable}
                      onClick={() => setSlotTime(slot.slotTime)}
                      className={`flex flex-col items-center justify-center rounded-2xl border px-3 py-3.5 transition-all ${
                        !isAvailable
                          ? 'cursor-not-allowed border-[#F2D7E0] bg-[#F6ECEF] text-[#5A4A4F]/55'
                          : isSelected
                            ? 'border-[#B83B6A] bg-[#B83B6A] text-white shadow-[0_8px_20px_-8px_rgba(184,59,106,0.65)]'
                            : 'border-[#E8A0B8] bg-[#FFFBF7] text-[#3B0F1D] hover:border-[#B83B6A] hover:bg-[#FCEBF1]'
                      }`}
                    >
                      <span className="inline-flex items-center gap-1 text-base font-bold tabular-nums">
                        <Clock className="h-3.5 w-3.5" />
                        {slot.slotTime}
                      </span>
                      <span
                        className={`mt-1 text-[11px] font-medium ${
                          !isAvailable
                            ? 'text-[#5A4A4F]/70'
                            : isSelected
                              ? 'text-[#FCEBF1]'
                              : 'text-[#B83B6A]'
                        }`}
                      >
                        {slot.status === 'booked'
                          ? 'Penuh'
                          : slot.status === 'blocked'
                            ? 'Tutup'
                            : slot.eventTitle
                              ? 'Event'
                              : 'Tersedia'}
                      </span>
                    </button>
                  );
                })}
              </div>
            </div>
          </section>

          {/* Step 4: Referensi Desain & Data Pelanggan */}
          <section className="rounded-[20px] border border-[#F2D7E0] bg-white p-6 space-y-5">
            <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
              4. Referensi Desain &amp; Data Pelanggan
            </h2>

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Pilih Referensi dari Katalog (Opsional)
                </label>
                <select
                  value={designReferenceId}
                  onChange={(e) => setDesignReferenceId(e.target.value)}
                  className="mt-2 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                >
                  <option value="">-- Konsultasi langsung di lokasi --</option>
                  {state.designs
                    .filter((d) => d.isActive)
                    .map((d) => (
                      <option key={d.id} value={d.id}>
                        {d.title} ({d.style})
                      </option>
                    ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Unggah Foto Inspirasi Sendiri (Opsional)
                </label>
                <label className="mt-2 flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-dashed border-[#E8A0B8] bg-[#FDF2F6] px-4 py-2.5 text-xs font-semibold text-[#B83B6A] transition-colors hover:bg-[#FCEBF1]">
                  <Upload className="h-4 w-4" />
                  {customDesignPreview ? 'Ganti Foto Referensi' : 'Pilih Gambar Referensi'}
                  <input
                    type="file"
                    accept="image/*"
                    onChange={handleCustomPhotoUpload}
                    className="hidden"
                  />
                </label>
              </div>
            </div>

            {customDesignPreview && (
              <div className="flex items-center gap-4 rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] p-3">
                <div className="relative h-16 w-16 overflow-hidden rounded-lg">
                  <Image
                    src={customDesignPreview}
                    alt="Preview referensi desain pelanggan"
                    fill
                    unoptimized
                    className="object-cover"
                  />
                </div>
                <div className="flex-1 text-xs">
                  <p className="font-semibold text-[#3B0F1D]">Foto inspirasi custom terlampir</p>
                  <p className="text-[#5A4A4F]">Akan diteruskan ke Nail/Lash Artist sebelum sesi.</p>
                </div>
                <button
                  type="button"
                  onClick={() => setCustomDesignPreview('')}
                  className="text-xs font-semibold text-[#B83B6A] hover:underline"
                >
                  Hapus
                </button>
              </div>
            )}

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Nama Lengkap *
                </label>
                <input
                  type="text"
                  required
                  value={customerName}
                  onChange={(e) => setCustomerName(e.target.value)}
                  placeholder="Contoh: Nadia Larasati"
                  className="mt-2 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Nomor WhatsApp Aktif *
                </label>
                <input
                  type="tel"
                  required
                  value={customerPhone}
                  onChange={(e) => setCustomerPhone(e.target.value)}
                  placeholder="Contoh: 0813-8421-9034"
                  className="mt-2 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                />
              </div>
            </div>

            {serviceType !== 'studio' && (
              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  {serviceType === 'wedding'
                    ? 'Alamat Rumah / Nama Hotel & Nomor Kamar (Jabodetabek) *'
                    : 'Lokasi Booth / Mall Program Nail Tour *'}
                </label>
                <div className="relative mt-2">
                  <MapPin className="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-[#B83B6A]" />
                  <input
                    type="text"
                    required
                    value={eventLocation}
                    onChange={(e) => setEventLocation(e.target.value)}
                    placeholder={
                      serviceType === 'wedding'
                        ? 'Contoh: Hotel Gran Mahakam Kamar 812, Jakarta Selatan'
                        : 'Contoh: Atrium GF Kota Kasablanka, Jakarta'
                    }
                    className="w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] py-2.5 pl-10 pr-4 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                  />
                </div>
              </div>
            )}

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Saluran Pengingat Otomatis (Auto-Reminder)
                </label>
                <div className="mt-2 flex gap-2">
                  {(['whatsapp', 'email'] as const).map((ch) => (
                    <button
                      key={ch}
                      type="button"
                      onClick={() => setReminderChannel(ch)}
                      className={`inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border py-2.5 text-xs font-semibold transition-colors ${
                        reminderChannel === ch
                          ? 'border-[#B83B6A] bg-[#FCEBF1] text-[#B83B6A]'
                          : 'border-[#F2D7E0] bg-[#FFFBF7] text-[#5A4A4F]'
                      }`}
                    >
                      <Bell className="h-3.5 w-3.5" />
                      {ch === 'whatsapp' ? 'WhatsApp' : 'Email'}
                    </button>
                  ))}
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Catatan Khusus (Bentuk Kuku / Alergi)
                </label>
                <input
                  type="text"
                  value={notes}
                  onChange={(e) => setNotes(e.target.value)}
                  placeholder="Contoh: Bentuk almond medium, mata sensitif"
                  className="mt-2 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                />
              </div>
            </div>
          </section>
        </div>

        {/* Right Sticky Summary */}
        <aside className="lg:col-span-4">
          <div className="sticky top-24 space-y-5">
            <div className="rounded-[22px] border border-[#F2D7E0] bg-white p-6 shadow-[0_18px_40px_-24px_rgba(74,21,37,0.28)]">
              <div className="flex items-center justify-between border-b border-[#F2D7E0] pb-4">
                <h3 className="font-serif text-xl font-semibold text-[#3B0F1D]">
                  Ringkasan Reservasi
                </h3>
                <Sparkles className="h-4 w-4 text-[#B83B6A]" />
              </div>

              <div className="mt-4 space-y-2.5 text-sm">
                <div className="flex justify-between">
                  <span className="text-[#5A4A4F]">Tipe Layanan</span>
                  <span className="font-semibold text-[#3B0F1D]">
                    {getServiceTypeLabel(serviceType)}
                  </span>
                </div>
                <div className="flex justify-between">
                  <span className="text-[#5A4A4F]">Jadwal</span>
                  <span className="font-semibold tabular-nums text-[#3B0F1D]">
                    {formatDateId(bookingDate)} · {slotTime ? `${slotTime} WIB` : 'Belum dipilih'}
                  </span>
                </div>
                <div className="flex justify-between">
                  <span className="text-[#5A4A4F]">Jumlah Peserta</span>
                  <span className="font-semibold tabular-nums text-[#3B0F1D]">
                    {guestCount} orang
                  </span>
                </div>
                <div className="flex justify-between">
                  <span className="text-[#5A4A4F]">Estimasi Durasi</span>
                  <span className="font-semibold tabular-nums text-[#3B0F1D]">
                    {summary.totalDuration} menit
                  </span>
                </div>
              </div>

              <div className="mt-5 border-t border-[#F2D7E0] pt-4">
                <p className="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">
                  Rincian Layanan ({summary.selectedTreatments.length})
                </p>
                {summary.selectedTreatments.length === 0 ? (
                  <p className="mt-2 text-xs text-[#B83B6A]">Belum ada layanan dipilih.</p>
                ) : (
                  <ul className="mt-2.5 space-y-2 text-xs">
                    {summary.selectedTreatments.map((t) => (
                      <li key={t.id} className="flex justify-between gap-2 text-[#4A1525]">
                        <span>
                          {t.name} {guestCount > 1 ? `×${guestCount}` : ''}
                        </span>
                        <span className="shrink-0 font-semibold tabular-nums">
                          {formatRupiah(t.price * guestCount)}
                        </span>
                      </li>
                    ))}
                  </ul>
                )}
              </div>

              <div className="mt-5 space-y-2 border-t border-[#F2D7E0] pt-4 text-sm">
                <div className="flex justify-between">
                  <span className="text-[#5A4A4F]">Total Estimasi</span>
                  <span className="font-serif text-lg font-semibold tabular-nums text-[#3B0F1D]">
                    {formatRupiah(summary.totalPrice)}
                  </span>
                </div>
                <div className="flex justify-between rounded-xl bg-[#FCEBF1] px-3.5 py-2.5 text-[#3B0F1D]">
                  <span className="font-semibold">Wajib DP (Kunci Slot)</span>
                  <span className="font-bold tabular-nums text-[#B83B6A]">
                    {formatRupiah(summary.dpAmount)}
                  </span>
                </div>
                <div className="flex justify-between text-xs text-[#5A4A4F]">
                  <span>Pelunasan Setelah Treatment</span>
                  <span className="font-semibold tabular-nums">
                    {formatRupiah(summary.remainingAmount)}
                  </span>
                </div>
              </div>

              {errorMsg && (
                <div className="mt-4 flex items-start gap-2 rounded-xl bg-rose-50 p-3 text-xs text-rose-800">
                  <AlertCircle className="mt-0.5 h-4 w-4 shrink-0" />
                  <span>{errorMsg}</span>
                </div>
              )}

              <button
                type="submit"
                className="mt-5 w-full rounded-full bg-[#B83B6A] px-6 py-3.5 text-sm font-semibold text-white shadow-[0_10px_24px_-8px_rgba(184,59,106,0.6)] transition-all hover:bg-[#9E2D58] active:scale-[0.99]"
              >
                Lanjut ke Pembayaran DP
              </button>
            </div>

            {/* Operational Policy Box */}
            <div className="rounded-[18px] border border-[#F2D7E0] bg-[#FDF2F6] p-5 text-xs leading-relaxed text-[#4A1525]">
              <p className="font-semibold text-[#3B0F1D]">Ketentuan Kehadiran &amp; Pembayaran</p>
              <ul className="mt-2 space-y-1.5 list-disc pl-4">
                <li>
                  <strong>Batas Keterlambatan: 10–{state.settings.lateToleranceMinutes} menit</strong>.
                  Mohon hadir tepat waktu agar tidak mengganggu slot pelanggan berikutnya.
                </li>
                <li>
                  Jadwal resmi terkunci setelah bukti transfer DP {formatRupiah(state.settings.defaultDpAmount)} diverifikasi Admin.
                </li>
                <li>
                  Pengajuan reschedule dapat dilakukan melalui halaman Status Booking sebelum hari H.
                </li>
              </ul>
            </div>
          </div>
        </aside>
      </form>
    </div>
  );
}
