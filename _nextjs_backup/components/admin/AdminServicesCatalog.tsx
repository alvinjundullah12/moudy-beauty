'use client';

import React, { useState } from 'react';
import Image from 'next/image';
import { Plus, Pencil, Trash2, Eye, Power, X } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import { formatRupiah, getCategoryLabel, getStyleLabel } from '@/lib/booking-logic';
import type { DesignStyle, Treatment, TreatmentCategory } from '@/lib/types';

interface AdminServicesCatalogProps {
  mode: 'services' | 'catalog';
}

const IMAGE_CHOICES = [
  { label: 'Nail Art Studio', value: '/images/treatment-nail-art.jpg' },
  { label: 'Berry Chrome Art', value: '/images/gallery-berry.jpg' },
  { label: 'Eyelash Extension', value: '/images/treatment-eyelash.jpg' },
  { label: 'Bridal Wedding Nails', value: '/images/treatment-wedding.jpg' },
  { label: 'Botanical Pedicure Spa', value: '/images/treatment-spa.jpg' },
];

export default function AdminServicesCatalog({ mode }: AdminServicesCatalogProps) {
  const { state, saveTreatment, toggleTreatmentActive, deleteTreatment, saveDesign, deleteDesign } =
    useMoudi();

  // Treatment modal
  const [trtModalOpen, setTrtModalOpen] = useState(false);
  const [editingTrtId, setEditingTrtId] = useState<string | undefined>(undefined);
  const [tName, setTName] = useState('');
  const [tCategory, setTCategory] = useState<TreatmentCategory>('nails');
  const [tPrice, setTPrice] = useState(185000);
  const [tDuration, setTDuration] = useState(75);
  const [tShortDesc, setTShortDesc] = useState('');
  const [tImage, setTImage] = useState(IMAGE_CHOICES[0].value);
  const [tFeatured, setTFeatured] = useState(false);

  // Design modal
  const [dsnModalOpen, setDsnModalOpen] = useState(false);
  const [dTitle, setDTitle] = useState('');
  const [dCategory, setDCategory] = useState<Exclude<TreatmentCategory, 'additional'>>('nails');
  const [dStyle, setDStyle] = useState<DesignStyle>('minimalist');
  const [dDesc, setDDesc] = useState('');
  const [dImage, setDImage] = useState(IMAGE_CHOICES[1].value);

  const openEditTreatment = (t?: Treatment) => {
    if (t) {
      setEditingTrtId(t.id);
      setTName(t.name);
      setTCategory(t.category);
      setTPrice(t.price);
      setTDuration(t.durationMinutes);
      setTShortDesc(t.shortDescription);
      setTImage(t.imageUrl);
      setTFeatured(t.isFeatured);
    } else {
      setEditingTrtId(undefined);
      setTName('');
      setTCategory('nails');
      setTPrice(185000);
      setTDuration(75);
      setTShortDesc('');
      setTImage(IMAGE_CHOICES[0].value);
      setTFeatured(false);
    }
    setTrtModalOpen(true);
  };

  const handleSaveTreatment = (e: React.FormEvent) => {
    e.preventDefault();
    const existing = editingTrtId
      ? state.treatments.find((item) => item.id === editingTrtId)
      : undefined;
    saveTreatment({
      id: editingTrtId,
      name: tName.trim(),
      category: tCategory,
      badgeLabel: existing?.badgeLabel ?? getCategoryLabel(tCategory),
      price: Math.max(0, Math.round(tPrice)),
      durationMinutes: Math.max(15, Math.round(tDuration)),
      shortDescription: tShortDesc.trim(),
      description: existing?.description ?? tShortDesc.trim(),
      ritualSteps: existing?.ritualSteps ?? [
        { step: '01 · Konsultasi & Sanitasi', detail: 'Sterilisasi area perawatan dan konsultasi warna.' },
        { step: '02 · Persiapan Presisi', detail: 'Pembersihan lembut menggunakan alat autoclave steril.' },
        { step: '03 · Aplikasi Utama', detail: 'Pengerjaan detail menggunakan produk premium bebas toksin.' },
        { step: '04 · Finishing & Nutrisi', detail: 'Pelapisan pelindung dan serum vitamin.' },
      ],
      inclusions: existing?.inclusions ?? ['Alat steril autoclave individu', 'Garansi perbaikan 5 hari'],
      imageUrl: tImage,
      isFeatured: tFeatured,
      isActive: existing?.isActive ?? true,
    });
    setTrtModalOpen(false);
  };

  const handleSaveDesign = (e: React.FormEvent) => {
    e.preventDefault();
    if (!dTitle.trim()) return;
    saveDesign({
      title: dTitle.trim(),
      category: dCategory,
      style: dStyle,
      imageUrl: dImage,
      description: dDesc.trim() || 'Koleksi desain eksklusif Moudi Beauty Ciracas.',
      isActive: true,
    });
    setDTitle('');
    setDDesc('');
    setDsnModalOpen(false);
  };

  if (mode === 'services') {
    return (
      <div className="space-y-6">
        <div className="flex flex-wrap items-end justify-between gap-4">
          <div>
            <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
              CRUD Menu Perawatan &amp; Audit Perubahan Harga
            </p>
            <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
              Manajemen Layanan ({state.treatments.length})
            </h1>
          </div>
          <button
            type="button"
            onClick={() => openEditTreatment()}
            className="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]"
          >
            <Plus className="h-4 w-4" />
            Tambah Layanan
          </button>
        </div>

        <div className="overflow-x-auto rounded-[22px] border border-[#F2D7E0] bg-white">
          <table className="w-full text-left text-sm">
            <thead className="border-b border-[#F2D7E0] bg-[#FDF2F6] text-xs uppercase tracking-wider text-[#4A1525]">
              <tr>
                <th className="px-5 py-3.5">Layanan</th>
                <th className="px-5 py-3.5">Kategori</th>
                <th className="px-5 py-3.5">Durasi</th>
                <th className="px-5 py-3.5 text-right">Harga</th>
                <th className="px-5 py-3.5">Status</th>
                <th className="px-5 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-[#F2D7E0]">
              {state.treatments.map((t) => (
                <tr key={t.id} className="hover:bg-[#FFFBF7]">
                  <td className="px-5 py-3.5">
                    <p className="font-semibold text-[#3B0F1D]">{t.name}</p>
                    <p className="line-clamp-1 text-xs text-[#5A4A4F]">{t.shortDescription}</p>
                  </td>
                  <td className="px-5 py-3.5 text-xs font-medium text-[#B83B6A]">
                    {getCategoryLabel(t.category)}
                  </td>
                  <td className="px-5 py-3.5 text-xs tabular-nums text-[#5A4A4F]">
                    {t.durationMinutes} mnt
                  </td>
                  <td className="px-5 py-3.5 text-right font-semibold tabular-nums text-[#3B0F1D]">
                    {formatRupiah(t.price)}
                  </td>
                  <td className="px-5 py-3.5">
                    <span
                      className={`inline-flex rounded-full px-3 py-1 text-[11px] font-semibold ${
                        t.isActive
                          ? 'bg-emerald-50 text-emerald-700'
                          : 'bg-stone-100 text-stone-600'
                      }`}
                    >
                      {t.isActive ? 'Aktif' : 'Nonaktif'}
                    </span>
                  </td>
                  <td className="px-5 py-3.5 text-right">
                    <div className="inline-flex items-center gap-1.5">
                      <button
                        type="button"
                        onClick={() => openEditTreatment(t)}
                        aria-label={`Edit ${t.name}`}
                        className="rounded-full border border-[#F2D7E0] p-2 text-[#4A1525] hover:border-[#B83B6A] hover:text-[#B83B6A]"
                      >
                        <Pencil className="h-3.5 w-3.5" />
                      </button>
                      <button
                        type="button"
                        onClick={() => toggleTreatmentActive(t.id)}
                        aria-label={`Ubah status ${t.name}`}
                        className="rounded-full border border-[#F2D7E0] p-2 text-[#4A1525] hover:border-[#B83B6A]"
                      >
                        <Power className="h-3.5 w-3.5" />
                      </button>
                      <button
                        type="button"
                        onClick={() => deleteTreatment(t.id)}
                        aria-label={`Hapus ${t.name}`}
                        className="rounded-full border border-rose-200 p-2 text-rose-700 hover:bg-rose-50"
                      >
                        <Trash2 className="h-3.5 w-3.5" />
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        {/* Treatment Form Modal */}
        {trtModalOpen && (
          <div
            className="fixed inset-0 z-50 flex items-center justify-center bg-[#3B0F1D]/65 p-4 backdrop-blur-xs"
            onClick={() => setTrtModalOpen(false)}
          >
            <div
              className="w-full max-w-lg rounded-[24px] bg-[#FFFBF7] p-6 sm:p-8 shadow-2xl"
              onClick={(e) => e.stopPropagation()}
            >
              <div className="flex items-center justify-between">
                <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
                  {editingTrtId ? 'Ubah Detail Layanan' : 'Tambah Layanan Baru'}
                </h2>
                <button
                  type="button"
                  onClick={() => setTrtModalOpen(false)}
                  className="rounded-full p-1.5 text-[#5A4A4F] hover:bg-[#FCEBF1]"
                >
                  <X className="h-5 w-5" />
                </button>
              </div>
              <form onSubmit={handleSaveTreatment} className="mt-5 space-y-4 text-sm">
                <input
                  type="text"
                  required
                  value={tName}
                  onChange={(e) => setTName(e.target.value)}
                  placeholder="Nama layanan *"
                  className="w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-[#3B0F1D]"
                />
                <div className="grid grid-cols-2 gap-3">
                  <select
                    value={tCategory}
                    onChange={(e) => setTCategory(e.target.value as TreatmentCategory)}
                    className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                  >
                    <option value="nails">Nails</option>
                    <option value="lashes">Lashes</option>
                    <option value="additional">Additional</option>
                    <option value="wedding">Home Treatment Wedding</option>
                    <option value="nail_tour">Program Nail Tour</option>
                  </select>
                  <select
                    value={tImage}
                    onChange={(e) => setTImage(e.target.value)}
                    className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                  >
                    {IMAGE_CHOICES.map((img) => (
                      <option key={img.value} value={img.value}>
                        Foto: {img.label}
                      </option>
                    ))}
                  </select>
                </div>
                <div className="grid grid-cols-2 gap-3">
                  <div>
                    <label className="text-xs font-semibold text-[#4A1525]">Harga (Rupiah)</label>
                    <input
                      type="number"
                      min={10000}
                      step={5000}
                      value={tPrice}
                      onChange={(e) => setTPrice(Number(e.target.value) || 0)}
                      className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2 text-[#3B0F1D]"
                    />
                  </div>
                  <div>
                    <label className="text-xs font-semibold text-[#4A1525]">Durasi (Menit)</label>
                    <input
                      type="number"
                      min={15}
                      step={5}
                      value={tDuration}
                      onChange={(e) => setTDuration(Number(e.target.value) || 60)}
                      className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2 text-[#3B0F1D]"
                    />
                  </div>
                </div>
                <textarea
                  rows={3}
                  required
                  value={tShortDesc}
                  onChange={(e) => setTShortDesc(e.target.value)}
                  placeholder="Deskripsi singkat layanan..."
                  className="w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-[#3B0F1D]"
                />
                <label className="flex items-center gap-2 text-xs font-medium text-[#4A1525]">
                  <input
                    type="checkbox"
                    checked={tFeatured}
                    onChange={(e) => setTFeatured(e.target.checked)}
                    className="accent-[#B83B6A]"
                  />
                  Tampilkan sebagai Layanan Signature di Beranda
                </label>
                <div className="flex justify-end gap-2 pt-2">
                  <button
                    type="button"
                    onClick={() => setTrtModalOpen(false)}
                    className="rounded-full border border-[#F2D7E0] px-5 py-2 text-xs font-semibold text-[#4A1525]"
                  >
                    Batal
                  </button>
                  <button
                    type="submit"
                    className="rounded-full bg-[#B83B6A] px-6 py-2 text-xs font-semibold text-white hover:bg-[#9E2D58]"
                  >
                    Simpan Layanan
                  </button>
                </div>
              </form>
            </div>
          </div>
        )}
      </div>
    );
  }

  // Catalog Portfolio Mode
  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Portofolio Desain Nail Art &amp; Eyelash
          </p>
          <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
            Katalog Portofolio ({state.designs.length})
          </h1>
        </div>
        <button
          type="button"
          onClick={() => setDsnModalOpen(true)}
          className="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#9E2D58]"
        >
          <Plus className="h-4 w-4" />
          Unggah Desain Baru
        </button>
      </div>

      <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        {state.designs.map((d) => (
          <div
            key={d.id}
            className="overflow-hidden rounded-[20px] border border-[#F2D7E0] bg-white"
          >
            <div className="relative aspect-[4/3] w-full bg-[#FCEBF1]">
              <Image
                src={d.imageUrl}
                alt={d.title}
                fill
                sizes="(max-width: 1024px) 50vw, 33vw"
                referrerPolicy="no-referrer"
                className="object-cover"
              />
            </div>
            <div className="p-4">
              <div className="flex items-center justify-between text-xs">
                <span className="font-semibold text-[#B83B6A]">
                  {getCategoryLabel(d.category)} · {getStyleLabel(d.style)}
                </span>
                <span className="inline-flex items-center gap-1 tabular-nums text-[#5A4A4F]">
                  <Eye className="h-3.5 w-3.5" />
                  {d.viewsCount}
                </span>
              </div>
              <h3 className="mt-1.5 font-serif text-lg font-semibold text-[#3B0F1D]">{d.title}</h3>
              <p className="mt-1 line-clamp-2 text-xs text-[#5A4A4F]">{d.description}</p>
              <div className="mt-4 flex justify-end border-t border-[#F2D7E0] pt-3">
                <button
                  type="button"
                  onClick={() => deleteDesign(d.id)}
                  className="inline-flex items-center gap-1 text-xs font-semibold text-rose-700 hover:underline"
                >
                  <Trash2 className="h-3.5 w-3.5" />
                  Hapus dari Katalog
                </button>
              </div>
            </div>
          </div>
        ))}
      </div>

      {dsnModalOpen && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-[#3B0F1D]/65 p-4 backdrop-blur-xs"
          onClick={() => setDsnModalOpen(false)}
        >
          <div
            className="w-full max-w-lg rounded-[24px] bg-[#FFFBF7] p-6 sm:p-8 shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex items-center justify-between">
              <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
                Tambah Desain Portofolio
              </h2>
              <button
                type="button"
                onClick={() => setDsnModalOpen(false)}
                className="rounded-full p-1.5 text-[#5A4A4F] hover:bg-[#FCEBF1]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>
            <form onSubmit={handleSaveDesign} className="mt-5 space-y-4 text-sm">
              <input
                type="text"
                required
                value={dTitle}
                onChange={(e) => setDTitle(e.target.value)}
                placeholder="Judul desain (cth: Milky Blush Pearl) *"
                className="w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-[#3B0F1D]"
              />
              <div className="grid grid-cols-2 gap-3">
                <select
                  value={dCategory}
                  onChange={(e) =>
                    setDCategory(e.target.value as Exclude<TreatmentCategory, 'additional'>)
                  }
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                >
                  <option value="nails">Nails</option>
                  <option value="lashes">Lashes</option>
                  <option value="wedding">Home Wedding</option>
                  <option value="nail_tour">Nail Tour</option>
                </select>
                <select
                  value={dStyle}
                  onChange={(e) => setDStyle(e.target.value as DesignStyle)}
                  className="rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
                >
                  <option value="minimalist">Minimalist</option>
                  <option value="glitter">Glitter</option>
                  <option value="french">French</option>
                  <option value="flower">Flower</option>
                  <option value="marble">Marble</option>
                  <option value="custom">Custom Art</option>
                </select>
              </div>
              <select
                value={dImage}
                onChange={(e) => setDImage(e.target.value)}
                className="w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-[#3B0F1D]"
              >
                {IMAGE_CHOICES.map((img) => (
                  <option key={img.value} value={img.value}>
                    Foto: {img.label}
                  </option>
                ))}
              </select>
              <textarea
                rows={3}
                value={dDesc}
                onChange={(e) => setDDesc(e.target.value)}
                placeholder="Deskripsi singkat inspirasi desain..."
                className="w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-[#3B0F1D]"
              />
              <div className="flex justify-end gap-2">
                <button
                  type="button"
                  onClick={() => setDsnModalOpen(false)}
                  className="rounded-full border border-[#F2D7E0] px-5 py-2 text-xs font-semibold text-[#4A1525]"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="rounded-full bg-[#B83B6A] px-6 py-2 text-xs font-semibold text-white hover:bg-[#9E2D58]"
                >
                  Simpan ke Katalog
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
