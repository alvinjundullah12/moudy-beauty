'use client';

import React, { useState } from 'react';
import Image from 'next/image';
import { Search, Clock, Eye, ArrowRight, Sparkles } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import {
  filterDesigns,
  filterTreatments,
  formatRupiah,
  getCategoryLabel,
  getStyleLabel,
} from '@/lib/booking-logic';
import type { DesignReference, DesignStyle, ServiceType, Treatment, TreatmentCategory } from '@/lib/types';

interface CatalogViewProps {
  initialTab: 'services' | 'designs';
  onSelectTreatment: (treatment: Treatment) => void;
  onStartBooking: (opts?: { treatmentId?: string; serviceType?: ServiceType; designId?: string }) => void;
}

const CATEGORIES: { id: TreatmentCategory | 'all'; label: string }[] = [
  { id: 'all', label: 'Semua' },
  { id: 'nails', label: 'Nails' },
  { id: 'lashes', label: 'Lashes' },
  { id: 'additional', label: 'Additional' },
  { id: 'wedding', label: 'Home Wedding' },
  { id: 'nail_tour', label: 'Nail Tour' },
];

const STYLES: { id: DesignStyle | 'all'; label: string }[] = [
  { id: 'all', label: 'Semua Gaya' },
  { id: 'minimalist', label: 'Minimalist' },
  { id: 'glitter', label: 'Glitter' },
  { id: 'french', label: 'French' },
  { id: 'flower', label: 'Flower' },
  { id: 'marble', label: 'Marble' },
  { id: 'custom', label: 'Custom Art' },
];

export default function CatalogView({
  initialTab,
  onSelectTreatment,
  onStartBooking,
}: CatalogViewProps) {
  const { state, incrementDesignView } = useMoudi();
  const [activeTab, setActiveTab] = useState<'services' | 'designs'>(initialTab);
  const [category, setCategory] = useState<TreatmentCategory | 'all'>('all');
  const [style, setStyle] = useState<DesignStyle | 'all'>('all');
  const [query, setQuery] = useState('');
  const [previewDesign, setPreviewDesign] = useState<DesignReference | null>(null);

  const treatments = filterTreatments(state.treatments, category, query);
  const designs = filterDesigns(state.designs, category, style, query);

  const openDesign = (design: DesignReference) => {
    incrementDesignView(design.id);
    setPreviewDesign(design);
  };

  return (
    <div className="mx-auto max-w-7xl px-5 py-12 sm:px-8">
      {/* Header */}
      <div className="flex flex-col justify-between gap-6 border-b border-[#F2D7E0] pb-8 md:flex-row md:items-end">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            {activeTab === 'services' ? 'Menu Perawatan Moudi Beauty' : 'Katalog Portofolio Desain'}
          </p>
          <h1 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
            {activeTab === 'services'
              ? 'Daftar Layanan & Harga Transparan'
              : 'Inspirasi Nail Art & Eyelash'}
          </h1>
          <p className="mt-2 max-w-2xl text-sm text-[#5A4A4F]">
            {activeTab === 'services'
              ? 'Semua tarif dalam Rupiah bersih tanpa biaya tersembunyi. Klik kartu layanan untuk melihat 4 tahapan ritual perawatan.'
              : 'Temukan gaya favorit dari Minimalist hingga Bridal Pearl, lalu langsung pasangkan ke jadwal booking Anda.'}
          </p>
        </div>

        {/* Interactive Mode Switcher */}
        <div className="inline-flex rounded-full border border-[#F2D7E0] bg-[#FDF2F6] p-1">
          <button
            type="button"
            onClick={() => setActiveTab('services')}
            className={`rounded-full px-5 py-2 text-xs font-semibold transition-colors ${
              activeTab === 'services'
                ? 'bg-[#B83B6A] text-white'
                : 'text-[#4A1525] hover:text-[#B83B6A]'
            }`}
          >
            Layanan ({state.treatments.filter((t) => t.isActive).length})
          </button>
          <button
            type="button"
            onClick={() => setActiveTab('designs')}
            className={`rounded-full px-5 py-2 text-xs font-semibold transition-colors ${
              activeTab === 'designs'
                ? 'bg-[#B83B6A] text-white'
                : 'text-[#4A1525] hover:text-[#B83B6A]'
            }`}
          >
            Katalog Desain ({state.designs.filter((d) => d.isActive).length})
          </button>
        </div>
      </div>

      {/* Filters & Search */}
      <div className="mt-7 space-y-4">
        <div className="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
          <div className="flex flex-wrap items-center gap-2">
            {CATEGORIES.filter((c) => activeTab === 'services' || c.id !== 'additional').map((cat) => (
              <button
                key={cat.id}
                type="button"
                onClick={() => setCategory(cat.id)}
                className={`rounded-full px-4 py-2 text-xs font-semibold transition-colors ${
                  category === cat.id
                    ? 'bg-[#4A1525] text-white'
                    : 'border border-[#F2D7E0] bg-white text-[#5A4A4F] hover:border-[#B83B6A] hover:text-[#B83B6A]'
                }`}
              >
                {cat.label}
              </button>
            ))}
          </div>

          <div className="relative w-full lg:w-72">
            <Search className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#5A4A4F]" />
            <input
              type="text"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder={
                activeTab === 'services' ? 'Cari layanan manicure, eyelash...' : 'Cari desain french, chrome...'
              }
              className="w-full rounded-full border border-[#F2D7E0] bg-white py-2.5 pl-10 pr-4 text-sm text-[#3B0F1D] placeholder:text-[#5A4A4F]/60 focus:border-[#B83B6A] focus:outline-none"
            />
          </div>
        </div>

        {activeTab === 'designs' && (
          <div className="flex flex-wrap items-center gap-2 pt-1">
            <span className="mr-1 text-xs font-semibold text-[#5A4A4F]">Gaya Desain:</span>
            {STYLES.map((st) => (
              <button
                key={st.id}
                type="button"
                onClick={() => setStyle(st.id)}
                className={`rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors ${
                  style === st.id
                    ? 'bg-[#B83B6A] text-white'
                    : 'bg-[#FCEBF1] text-[#4A1525] hover:bg-[#E8A0B8]/40'
                }`}
              >
                {st.label}
              </button>
            ))}
          </div>
        )}
      </div>

      {/* Content Grid */}
      {activeTab === 'services' ? (
        treatments.length === 0 ? (
          <div className="mt-12 rounded-[20px] border border-[#F2D7E0] bg-white p-12 text-center">
            <p className="font-serif text-xl text-[#3B0F1D]">Layanan tidak ditemukan</p>
            <p className="mt-1 text-sm text-[#5A4A4F]">
              Coba ganti kategori atau kata kunci pencarian Anda.
            </p>
          </div>
        ) : (
          <div className="mt-9 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            {treatments.map((t) => (
              <article
                key={t.id}
                className="group flex flex-col overflow-hidden rounded-[20px] border border-[#F2D7E0] bg-white transition-all hover:shadow-[0_18px_36px_-18px_rgba(74,21,37,0.2)]"
              >
                <button
                  type="button"
                  onClick={() => onSelectTreatment(t)}
                  className="relative aspect-[16/10] w-full overflow-hidden bg-[#FCEBF1] text-left"
                >
                  <Image
                    src={t.imageUrl}
                    alt={t.name}
                    fill
                    sizes="(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw"
                    referrerPolicy="no-referrer"
                    className="object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                </button>
                <div className="flex flex-1 flex-col p-6">
                  <div className="flex items-center justify-between text-xs text-[#B83B6A]">
                    <span className="font-semibold">{getCategoryLabel(t.category)}</span>
                    <span className="inline-flex items-center gap-1 text-[#5A4A4F]">
                      <Clock className="h-3.5 w-3.5" />
                      {t.durationMinutes} menit
                    </span>
                  </div>
                  <button
                    type="button"
                    onClick={() => onSelectTreatment(t)}
                    className="mt-2 text-left font-serif text-xl font-semibold text-[#3B0F1D] transition-colors group-hover:text-[#B83B6A]"
                  >
                    {t.name}
                  </button>
                  <p className="mt-2 flex-1 text-sm leading-relaxed text-[#5A4A4F]">
                    {t.shortDescription}
                  </p>
                  <div className="mt-6 flex items-center justify-between border-t border-[#F2D7E0] pt-4">
                    <div>
                      <p className="text-[11px] uppercase tracking-wider text-[#5A4A4F]">Harga</p>
                      <p className="font-serif text-xl font-semibold tabular-nums text-[#3B0F1D]">
                        {formatRupiah(t.price)}
                      </p>
                    </div>
                    <div className="flex items-center gap-2">
                      <button
                        type="button"
                        onClick={() => onSelectTreatment(t)}
                        className="rounded-full border border-[#F2D7E0] px-3.5 py-2 text-xs font-semibold text-[#4A1525] transition-colors hover:border-[#B83B6A] hover:text-[#B83B6A]"
                      >
                        Detail
                      </button>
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
                </div>
              </article>
            ))}
          </div>
        )
      ) : designs.length === 0 ? (
        <div className="mt-12 rounded-[20px] border border-[#F2D7E0] bg-white p-12 text-center">
          <p className="font-serif text-xl text-[#3B0F1D]">Desain belum tersedia untuk filter ini</p>
          <p className="mt-1 text-sm text-[#5A4A4F]">
            Anda juga dapat mengunggah foto referensi custom langsung pada halaman Booking.
          </p>
        </div>
      ) : (
        <div className="mt-9 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {designs.map((d) => (
            <article
              key={d.id}
              className="group flex flex-col overflow-hidden rounded-[20px] border border-[#F2D7E0] bg-white transition-all hover:shadow-[0_18px_36px_-18px_rgba(74,21,37,0.2)]"
            >
              <button
                type="button"
                onClick={() => openDesign(d)}
                className="relative aspect-[4/3] w-full overflow-hidden bg-[#FCEBF1] text-left"
              >
                <Image
                  src={d.imageUrl}
                  alt={d.title}
                  fill
                  sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                  referrerPolicy="no-referrer"
                  className="object-cover transition-transform duration-500 group-hover:scale-105"
                />
              </button>
              <div className="flex flex-1 flex-col p-5">
                <div className="flex items-center justify-between text-xs text-[#5A4A4F]">
                  <span className="font-semibold text-[#B83B6A]">
                    {getCategoryLabel(d.category)} · {getStyleLabel(d.style)}
                  </span>
                  <span className="inline-flex items-center gap-1 tabular-nums">
                    <Eye className="h-3.5 w-3.5" />
                    {d.viewsCount}
                  </span>
                </div>
                <h3 className="mt-2 font-serif text-lg font-semibold text-[#3B0F1D]">
                  {d.title}
                </h3>
                <p className="mt-1.5 flex-1 text-xs leading-relaxed text-[#5A4A4F]">
                  {d.description}
                </p>
                <div className="mt-5 flex items-center justify-between border-t border-[#F2D7E0] pt-4">
                  <button
                    type="button"
                    onClick={() => openDesign(d)}
                    className="text-xs font-semibold text-[#4A1525] hover:text-[#B83B6A]"
                  >
                    Lihat Detail
                  </button>
                  <button
                    type="button"
                    onClick={() =>
                      onStartBooking({
                        designId: d.id,
                        treatmentId: d.category === 'lashes' ? 'trt-5' : d.category === 'wedding' ? 'trt-11' : 'trt-2',
                        serviceType:
                          d.category === 'wedding'
                            ? 'wedding'
                            : d.category === 'nail_tour'
                              ? 'nail_tour'
                              : 'studio',
                      })
                    }
                    className="inline-flex items-center gap-1.5 rounded-full bg-[#B83B6A] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#9E2D58]"
                  >
                    <Sparkles className="h-3.5 w-3.5" />
                    Booking Desain Ini
                  </button>
                </div>
              </div>
            </article>
          ))}
        </div>
      )}

      {/* Design Lightbox Modal */}
      {previewDesign && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-[#3B0F1D]/65 p-4 backdrop-blur-xs"
          onClick={() => setPreviewDesign(null)}
        >
          <div
            className="w-full max-w-2xl overflow-hidden rounded-[24px] bg-[#FFFBF7] shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="relative aspect-[16/10] w-full bg-[#FCEBF1]">
              <Image
                src={previewDesign.imageUrl}
                alt={previewDesign.title}
                fill
                sizes="672px"
                referrerPolicy="no-referrer"
                className="object-cover"
              />
            </div>
            <div className="p-6 sm:p-8">
              <p className="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">
                {getCategoryLabel(previewDesign.category)} · {getStyleLabel(previewDesign.style)}
              </p>
              <h3 className="mt-1 font-serif text-2xl font-semibold text-[#3B0F1D]">
                {previewDesign.title}
              </h3>
              <p className="mt-2.5 text-sm leading-relaxed text-[#5A4A4F]">
                {previewDesign.description}
              </p>
              <div className="mt-6 flex flex-wrap items-center justify-end gap-3">
                <button
                  type="button"
                  onClick={() => setPreviewDesign(null)}
                  className="rounded-full border border-[#F2D7E0] px-5 py-2.5 text-xs font-semibold text-[#4A1525]"
                >
                  Tutup
                </button>
                <button
                  type="button"
                  onClick={() => {
                    const target = previewDesign;
                    setPreviewDesign(null);
                    onStartBooking({
                      designId: target.id,
                      treatmentId:
                        target.category === 'lashes'
                          ? 'trt-5'
                          : target.category === 'wedding'
                            ? 'trt-11'
                            : 'trt-2',
                      serviceType:
                        target.category === 'wedding'
                          ? 'wedding'
                          : target.category === 'nail_tour'
                            ? 'nail_tour'
                            : 'studio',
                    });
                  }}
                  className="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-6 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]"
                >
                  Gunakan Desain &amp; Booking
                  <ArrowRight className="h-3.5 w-3.5" />
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
