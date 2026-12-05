'use client';

import React from 'react';
import Image from 'next/image';
import { motion } from 'motion/react';
import {
  ArrowRight,
  CalendarClock,
  Sparkles,
  ShieldCheck,
  Award,
  Star,
  Home,
  Building2,
  Clock,
} from 'lucide-react';
import { useMoudi } from '@/lib/store';
import { formatRupiah, getCategoryLabel, getStyleLabel } from '@/lib/booking-logic';
import type { ServiceType, Treatment } from '@/lib/types';
import type { CustomerRoute } from '../Navbar';

interface HomeViewProps {
  onNavigate: (route: CustomerRoute) => void;
  onSelectTreatment: (treatment: Treatment) => void;
  onStartBooking: (opts?: { treatmentId?: string; serviceType?: ServiceType; designId?: string }) => void;
}

export default function HomeView({
  onNavigate,
  onSelectTreatment,
  onStartBooking,
}: HomeViewProps) {
  const { state } = useMoudi();
  const featuredTreatments = state.treatments.filter((t) => t.isActive && t.isFeatured).slice(0, 4);
  const publishedTestimonials = state.testimonials.filter((t) => t.isPublished).slice(0, 3);
  const previewDesigns = state.designs.filter((d) => d.isActive).slice(0, 6);

  const avgRating =
    publishedTestimonials.length > 0
      ? (
          state.testimonials
            .filter((t) => t.isPublished)
            .reduce((acc, t) => acc + t.rating, 0) /
          state.testimonials.filter((t) => t.isPublished).length
        ).toFixed(1)
      : '5.0';

  return (
    <div className="bg-[#FFFBF7]">
      {/* 1. Hero Section */}
      <section className="relative overflow-hidden border-b border-[#F2D7E0]/70">
        <div className="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-5 pb-16 pt-10 sm:px-8 lg:grid-cols-12 lg:py-20">
          <motion.div
            initial={{ opacity: 0, y: 18 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.55 }}
            className="lg:col-span-6 space-y-6"
          >
            <p className="text-xs font-semibold uppercase tracking-[0.22em] text-[#B83B6A]">
              Nail Art &amp; Eyelash Boutique · Ciracas, Jakarta Timur
            </p>
            <h1 className="font-serif text-4xl font-semibold leading-[1.1] tracking-tight text-[#3B0F1D] sm:text-5xl lg:text-[3.5rem]">
              Nail It, Lash It,{' '}
              <span className="italic text-[#B83B6A]">Love It!</span>
            </h1>
            <p className="max-w-xl text-base leading-relaxed text-[#5A4A4F] sm:text-lg">
              Tampil percaya diri dengan mata memikat dan jari terpikat. Pilih desain favorit Anda,
              cek 5 slot jadwal real-time tanpa bentrok, dan nikmati standar perawatan higienis khas
              Moudi Beauty.
            </p>

            <div className="flex flex-wrap items-center gap-3.5 pt-2">
              <button
                type="button"
                onClick={() => onStartBooking()}
                className="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-7 py-3.5 text-sm font-semibold text-white shadow-[0_12px_28px_-10px_rgba(184,59,106,0.65)] transition-all hover:bg-[#9E2D58] active:scale-[0.98]"
              >
                Booking Sekarang
                <ArrowRight className="h-4 w-4" />
              </button>
              <button
                type="button"
                onClick={() => onNavigate('services')}
                className="inline-flex items-center gap-2 rounded-full border border-[#4A1525]/25 bg-white px-7 py-3.5 text-sm font-semibold text-[#3B0F1D] transition-colors hover:border-[#B83B6A] hover:text-[#B83B6A]"
              >
                Lihat Layanan
              </button>
            </div>

            <div className="flex flex-wrap items-center gap-x-4 gap-y-2 pt-3 text-[13px] text-[#5A4A4F]">
              <span className="inline-flex items-center gap-1.5 whitespace-nowrap font-medium text-[#3B0F1D]">
                <Star className="h-4 w-4 fill-[#D4AF37] text-[#D4AF37]" />
                <span className="tabular-nums">{avgRating}/5.0</span> · 1.200+ Pelanggan
              </span>
              <span className="hidden text-[#E8A0B8] sm:inline">·</span>
              <span className="whitespace-nowrap tabular-nums">Slot 11:00–19:00 WIB</span>
              <span className="hidden text-[#E8A0B8] sm:inline">·</span>
              <span className="whitespace-nowrap tabular-nums">DP {formatRupiah(state.settings.defaultDpAmount)}</span>
            </div>
          </motion.div>

          <motion.div
            initial={{ opacity: 0, scale: 0.97 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.65, delay: 0.08 }}
            className="relative lg:col-span-6"
          >
            <div className="relative aspect-[4/3] w-full overflow-hidden rounded-[24px] border border-[#F2D7E0] bg-[#FCEBF1] shadow-[0_24px_56px_-22px_rgba(59,15,29,0.28)]">
              <Image
                src="/images/hero-studio.jpg"
                alt="Interior butik studio kecantikan Moudi Beauty Ciracas Jakarta Timur"
                fill
                priority
                sizes="(max-width: 1024px) 100vw, 50vw"
                referrerPolicy="no-referrer"
                className="object-cover"
              />
            </div>

            {/* Floating Editorial Rating Card */}
            <div className="mt-4 flex items-center justify-between rounded-2xl border border-[#F2D7E0] bg-white/95 px-5 py-4 shadow-[0_14px_34px_-16px_rgba(74,21,37,0.22)] backdrop-blur-md sm:absolute sm:-bottom-6 sm:left-6 sm:mt-0 sm:w-72">
              <div>
                <div className="flex items-center gap-1">
                  {[1, 2, 3, 4, 5].map((n) => (
                    <Star key={n} className="h-3.5 w-3.5 fill-[#D4AF37] text-[#D4AF37]" />
                  ))}
                </div>
                <p className="mt-1 font-serif text-base font-semibold text-[#3B0F1D]">
                  Rating {avgRating} Pelanggan
                </p>
                <p className="text-xs text-[#5A4A4F]">Steril Autoclave · Ciracas</p>
              </div>
              <button
                type="button"
                onClick={() => onNavigate('booking-status')}
                className="rounded-full bg-[#FCEBF1] px-3.5 py-2 text-xs font-semibold text-[#B83B6A] transition-colors hover:bg-[#B83B6A] hover:text-white"
              >
                Lacak ID
              </button>
            </div>
          </motion.div>
        </div>
      </section>

      {/* 2. Dual Highlight Card (Studio vs Spesial) */}
      <section className="mx-auto max-w-7xl px-5 py-16 sm:px-8">
        <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
          {/* Studio Card */}
          <div className="flex flex-col justify-between rounded-[22px] border border-[#F2D7E0] bg-[#FCEBF1] p-8 transition-shadow hover:shadow-[0_18px_38px_-18px_rgba(184,59,106,0.28)]">
            <div className="space-y-4">
              <div className="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#B83B6A]">
                <Building2 className="h-5 w-5" />
              </div>
              <p className="text-xs font-semibold uppercase tracking-[0.18em] text-[#B83B6A]">
                Kunjungan Studio · Ciracas
              </p>
              <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D] sm:text-3xl">
                Booking di Studio Moudi Beauty
              </h2>
              <p className="text-sm leading-relaxed text-[#5A4A4F]">
                Nikmati suasana butik tenang dengan 5 slot waktu harian (11:00–19:00 WIB) yang
                terkunci otomatis setelah konfirmasi DP. Bebas antre, bebas bentrok jadwal.
              </p>
            </div>
            <div className="mt-7 flex items-center justify-between border-t border-[#E8A0B8]/40 pt-5">
              <span className="text-xs font-medium text-[#4A1525]">
                Manicure · Nail Art · Eyelash · Spa
              </span>
              <button
                type="button"
                onClick={() => onStartBooking({ serviceType: 'studio' })}
                className="inline-flex items-center gap-1.5 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#9E2D58]"
              >
                Pilih Slot Studio
                <ArrowRight className="h-3.5 w-3.5" />
              </button>
            </div>
          </div>

          {/* Special Home Treatment Wedding / Nail Tour Card */}
          <div className="flex flex-col justify-between rounded-[22px] bg-[#4A1525] p-8 text-white shadow-[0_20px_42px_-20px_rgba(59,15,29,0.55)]">
            <div className="space-y-4">
              <div className="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 text-[#E8A0B8]">
                <Home className="h-5 w-5" />
              </div>
              <p className="text-xs font-semibold uppercase tracking-[0.18em] text-[#E8A0B8]">
                Layanan Khusus · Jabodetabek
              </p>
              <h2 className="font-serif text-2xl font-semibold text-white sm:text-3xl">
                Home Treatment Wedding &amp; Nail Tour
              </h2>
              <p className="text-sm leading-relaxed text-[#F9D8E3]/85">
                Persiapan pengantin wanita (CPW) &amp; bridesmaids langsung di hotel atau rumah Anda,
                serta Program Nail Tour pop-up event terbatas dengan reservasi grup praktis.
              </p>
            </div>
            <div className="mt-7 flex flex-wrap items-center justify-between gap-3 border-t border-white/15 pt-5">
              <span className="text-xs font-medium text-[#F9D8E3]">
                Grup CPW &amp; Bridesmaids · Event Pop-Up
              </span>
              <div className="flex items-center gap-2">
                <button
                  type="button"
                  onClick={() => onStartBooking({ serviceType: 'wedding', treatmentId: 'trt-11' })}
                  className="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2.5 text-xs font-semibold text-[#3B0F1D] transition-colors hover:bg-[#FCEBF1]"
                >
                  Home Wedding
                </button>
                <button
                  type="button"
                  onClick={() => onStartBooking({ serviceType: 'nail_tour', treatmentId: 'trt-12' })}
                  className="inline-flex items-center gap-1.5 rounded-full border border-[#E8A0B8]/50 px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-white/10"
                >
                  Nail Tour
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 3. Layanan Signature (Preview) */}
      <section className="bg-[#FDF8F5] py-16 border-y border-[#F2D7E0]/70">
        <div className="mx-auto max-w-7xl px-5 sm:px-8">
          <div className="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
              <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
                Layanan Signature
              </p>
              <h2 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
                Perawatan Pilihan Pelanggan
              </h2>
            </div>
            <button
              type="button"
              onClick={() => onNavigate('services')}
              className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#B83B6A] hover:text-[#9E2D58]"
            >
              Lihat Semua {state.treatments.filter((t) => t.isActive).length} Layanan
              <ArrowRight className="h-4 w-4" />
            </button>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {featuredTreatments.map((t) => (
              <article
                key={t.id}
                className="group flex flex-col overflow-hidden rounded-[20px] border border-[#F2D7E0] bg-white transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_36px_-18px_rgba(74,21,37,0.22)]"
              >
                <button
                  type="button"
                  onClick={() => onSelectTreatment(t)}
                  className="relative aspect-[4/3] w-full overflow-hidden bg-[#FCEBF1] text-left"
                >
                  <Image
                    src={t.imageUrl}
                    alt={t.name}
                    fill
                    sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 25vw"
                    referrerPolicy="no-referrer"
                    className="object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                </button>
                <div className="flex flex-1 flex-col p-5">
                  <p className="text-xs font-medium text-[#B83B6A]">
                    {getCategoryLabel(t.category)} · {t.durationMinutes} menit
                  </p>
                  <button
                    type="button"
                    onClick={() => onSelectTreatment(t)}
                    className="mt-1.5 text-left font-serif text-lg font-semibold leading-snug text-[#3B0F1D] group-hover:text-[#B83B6A]"
                  >
                    {t.name}
                  </button>
                  <p className="mt-2 line-clamp-2 flex-1 text-xs leading-relaxed text-[#5A4A4F]">
                    {t.shortDescription}
                  </p>
                  <div className="mt-5 flex items-center justify-between border-t border-[#F2D7E0] pt-4">
                    <div>
                      <p className="text-[11px] text-[#5A4A4F]">Mulai dari</p>
                      <p className="font-serif text-lg font-semibold tabular-nums text-[#3B0F1D]">
                        {formatRupiah(t.price)}
                      </p>
                    </div>
                    <button
                      type="button"
                      onClick={() =>
                        onStartBooking({
                          treatmentId: t.id,
                          serviceType:
                            t.category === 'wedding'
                              ? 'wedding'
                              : t.category === 'nail_tour'
                                ? 'nail_tour'
                                : 'studio',
                        })
                      }
                      className="rounded-full bg-[#B83B6A] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#9E2D58]"
                    >
                      Booking
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* 4. Keunggulan Kami */}
      <section className="mx-auto max-w-7xl px-5 py-16 sm:px-8">
        <div className="max-w-2xl">
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Standar Butik Kami
          </p>
          <h2 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
            Mengapa Memilih Moudi Beauty?
          </h2>
        </div>

        <div className="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {[
            {
              icon: Award,
              title: 'Nail Artist Berpengalaman',
              desc: 'Ditangani langsung oleh artist tersertifikasi sejak 2022 dengan ketelitian Russian manicure & lash mapping.',
            },
            {
              icon: Sparkles,
              title: 'Produk Premium & Organik',
              desc: 'Gel polish Jepang & Korea bebas toksin serta lem eyelash hypoallergenic ramah mata sensitif.',
            },
            {
              icon: ShieldCheck,
              title: 'Alat Steril & Higienis',
              desc: 'Setiap set gunting kutikula dan pinset disterilisasi autoclave dalam kantong segel individu.',
            },
            {
              icon: CalendarClock,
              title: 'Slot Real-Time & Fleksibel',
              desc: '5 pilihan jam pasti setiap hari dengan sistem anti double-booking, pengingat otomatis, dan opsi reschedule.',
            },
          ].map((item) => {
            const Icon = item.icon;
            return (
              <div
                key={item.title}
                className="rounded-[20px] border border-[#F2D7E0] bg-white p-6 transition-colors hover:border-[#E8A0B8]"
              >
                <div className="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[#FCEBF1] text-[#B83B6A]">
                  <Icon className="h-5 w-5" />
                </div>
                <h3 className="mt-5 font-serif text-xl font-semibold text-[#3B0F1D]">
                  {item.title}
                </h3>
                <p className="mt-2.5 text-sm leading-relaxed text-[#5A4A4F]">{item.desc}</p>
              </div>
            );
          })}
        </div>
      </section>

      {/* 5. Testimoni Pelanggan */}
      <section className="bg-[#FDF2F6] py-16 border-y border-[#F2D7E0]">
        <div className="mx-auto max-w-7xl px-5 sm:px-8">
          <div className="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
              <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
                Kata Pelanggan
              </p>
              <h2 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
                Cerita Manis Setelah Perawatan
              </h2>
            </div>
            <button
              type="button"
              onClick={() => onNavigate('testimonials')}
              className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#B83B6A] hover:text-[#9E2D58]"
            >
              Baca Semua Testimoni
              <ArrowRight className="h-4 w-4" />
            </button>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            {publishedTestimonials.map((item) => (
              <article
                key={item.id}
                className="flex flex-col justify-between rounded-[20px] border border-[#F2D7E0] bg-white p-6"
              >
                <div>
                  <div className="flex items-center gap-1">
                    {Array.from({ length: item.rating }).map((_, idx) => (
                      <Star key={idx} className="h-4 w-4 fill-[#D4AF37] text-[#D4AF37]" />
                    ))}
                  </div>
                  <p className="mt-4 text-sm leading-relaxed text-[#5A4A4F]">
                    &ldquo;{item.content}&rdquo;
                  </p>
                </div>
                <div className="mt-6 border-t border-[#F2D7E0] pt-4">
                  <p className="font-serif text-base font-semibold text-[#3B0F1D]">
                    {item.customerName}
                  </p>
                  <p className="text-xs text-[#B83B6A]">{item.treatmentLabel}</p>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* 6. Galeri Karya (Katalog Preview) */}
      <section className="mx-auto max-w-7xl px-5 py-16 sm:px-8">
        <div className="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
              Portofolio &amp; Inspirasi
            </p>
            <h2 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
              Galeri Karya Katalog Desain
            </h2>
          </div>
          <button
            type="button"
            onClick={() => onNavigate('catalog')}
            className="inline-flex items-center gap-1.5 rounded-full border border-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-[#B83B6A] transition-colors hover:bg-[#B83B6A] hover:text-white"
          >
            Lihat Semua Katalog
            <ArrowRight className="h-3.5 w-3.5" />
          </button>
        </div>

        <div className="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
          {previewDesigns.map((d) => (
            <div
              key={d.id}
              className="group relative overflow-hidden rounded-[20px] border border-[#F2D7E0] bg-white"
            >
              <div className="relative aspect-[4/3] w-full overflow-hidden bg-[#FCEBF1]">
                <Image
                  src={d.imageUrl}
                  alt={d.title}
                  fill
                  sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                  referrerPolicy="no-referrer"
                  className="object-cover transition-transform duration-500 group-hover:scale-105"
                />
              </div>
              <div className="flex items-center justify-between gap-3 p-4">
                <div className="min-w-0">
                  <p className="text-xs text-[#B83B6A]">
                    {getCategoryLabel(d.category)} · {getStyleLabel(d.style)}
                  </p>
                  <h3 className="truncate font-serif text-base font-semibold text-[#3B0F1D]">
                    {d.title}
                  </h3>
                </div>
                <button
                  type="button"
                  onClick={() => onStartBooking({ designId: d.id, treatmentId: 'trt-2' })}
                  className="shrink-0 rounded-full bg-[#FCEBF1] px-3.5 py-1.5 text-xs font-semibold text-[#B83B6A] transition-colors hover:bg-[#B83B6A] hover:text-white"
                >
                  Pakai Desain
                </button>
              </div>
            </div>
          ))}
        </div>
      </section>

      {/* 7. CTA Banner */}
      <section className="mx-auto max-w-7xl px-5 pb-20 sm:px-8">
        <div className="relative overflow-hidden rounded-[26px] bg-gradient-to-r from-[#B83B6A] via-[#8E244C] to-[#4A1525] px-8 py-12 text-white shadow-[0_24px_48px_-20px_rgba(74,21,37,0.48)] sm:px-14 sm:py-16">
          <div className="flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
            <div className="max-w-2xl space-y-3">
              <p className="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#F9D8E3]">
                <Clock className="h-3.5 w-3.5" />
                5 Slot Harian Terbatas · Anti Double-Booking
              </p>
              <h2 className="font-serif text-3xl font-semibold leading-tight text-white sm:text-4xl">
                Siap Mempercantik Kuku &amp; Bulu Mata Hari Ini?
              </h2>
              <p className="text-sm leading-relaxed text-[#F9D8E3]/90 sm:text-base">
                Kunci jam favorit Anda mulai pukul 11:00 hingga 19:00 WIB dengan DP{' '}
                {formatRupiah(state.settings.defaultDpAmount)}. Pelunasan dilakukan nyaman setelah
                treatment selesai.
              </p>
            </div>
            <div className="flex flex-wrap items-center gap-3">
              <button
                type="button"
                onClick={() => onStartBooking()}
                className="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-[#3B0F1D] transition-colors hover:bg-[#FCEBF1]"
              >
                Booking Sekarang
                <ArrowRight className="h-4 w-4" />
              </button>
              <button
                type="button"
                onClick={() => onNavigate('booking-status')}
                className="inline-flex items-center gap-2 rounded-full border border-white/35 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-white/10"
              >
                Cek Status Booking
              </button>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}
