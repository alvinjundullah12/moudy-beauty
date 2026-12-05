'use client';

import React, { useState } from 'react';
import Image from 'next/image';
import { Star, Send, MessageSquareHeart } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import { formatDateId } from '@/lib/booking-logic';

export default function TestimonialsView() {
  const { state, currentUser, addTestimonial } = useMoudi();
  const published = state.testimonials.filter((t) => t.isPublished);

  const [customerName, setCustomerName] = useState(currentUser?.name ?? '');
  const [treatmentLabel, setTreatmentLabel] = useState(
    state.treatments[0]?.name ?? 'Couture Custom Nail Art'
  );
  const [rating, setRating] = useState(5);
  const [content, setContent] = useState('');

  const avgRating =
    published.length > 0
      ? (published.reduce((sum, item) => sum + item.rating, 0) / published.length).toFixed(1)
      : '5.0';

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!customerName.trim() || !content.trim()) return;
    addTestimonial({
      customerName,
      treatmentLabel,
      rating,
      content,
    });
    setContent('');
  };

  return (
    <div className="mx-auto max-w-7xl px-5 py-12 sm:px-8">
      {/* Header & Rating Summary */}
      <div className="flex flex-col justify-between gap-6 border-b border-[#F2D7E0] pb-8 md:flex-row md:items-end">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Testimoni Pelanggan Moudi Beauty
          </p>
          <h1 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
            Ulasan Nyata &amp; Kepuasan Pelanggan
          </h1>
          <p className="mt-2 max-w-2xl text-sm text-[#5A4A4F]">
            Kepercayaan Anda adalah kebanggaan kami. Baca pengalaman pelanggan kami di Studio Ciracas,
            Home Treatment Wedding, dan Program Nail Tour.
          </p>
        </div>

        <div className="flex items-center gap-4 rounded-[20px] border border-[#F2D7E0] bg-[#FDF2F6] px-6 py-4">
          <p className="font-serif text-4xl font-semibold tabular-nums text-[#3B0F1D]">
            {avgRating}
          </p>
          <div>
            <div className="flex items-center gap-1">
              {[1, 2, 3, 4, 5].map((n) => (
                <Star key={n} className="h-4 w-4 fill-[#D4AF37] text-[#D4AF37]" />
              ))}
            </div>
            <p className="mt-1 text-xs font-medium text-[#5A4A4F]">
              Berdasarkan {published.length} ulasan terpublikasi
            </p>
          </div>
        </div>
      </div>

      <div className="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
        {/* Testimonials Grid */}
        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-8">
          {published.map((item) => (
            <article
              key={item.id}
              className="flex flex-col justify-between overflow-hidden rounded-[20px] border border-[#F2D7E0] bg-white"
            >
              {item.photoUrl && (
                <div className="relative h-40 w-full bg-[#FCEBF1]">
                  <Image
                    src={item.photoUrl}
                    alt={`Hasil perawatan ${item.customerName}`}
                    fill
                    sizes="(max-width: 640px) 100vw, 33vw"
                    referrerPolicy="no-referrer"
                    className="object-cover"
                  />
                </div>
              )}
              <div className="flex flex-1 flex-col justify-between p-6">
                <div>
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-0.5">
                      {Array.from({ length: item.rating }).map((_, idx) => (
                        <Star key={idx} className="h-4 w-4 fill-[#D4AF37] text-[#D4AF37]" />
                      ))}
                    </div>
                    <span className="text-xs text-[#5A4A4F] tabular-nums">
                      {formatDateId(item.createdAt)}
                    </span>
                  </div>
                  <p className="mt-3.5 text-sm leading-relaxed text-[#5A4A4F]">
                    &ldquo;{item.content}&rdquo;
                  </p>
                </div>
                <div className="mt-5 border-t border-[#F2D7E0] pt-3.5">
                  <p className="font-serif text-base font-semibold text-[#3B0F1D]">
                    {item.customerName}
                  </p>
                  <p className="text-xs font-medium text-[#B83B6A]">{item.treatmentLabel}</p>
                </div>
              </div>
            </article>
          ))}
        </div>

        {/* Form Bagikan Pengalamanmu */}
        <aside className="lg:col-span-4">
          <div className="sticky top-24 rounded-[22px] border border-[#F2D7E0] bg-[#FDF2F6] p-6">
            <div className="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-[#B83B6A]">
              <MessageSquareHeart className="h-5 w-5" />
            </div>
            <h2 className="mt-4 font-serif text-2xl font-semibold text-[#3B0F1D]">
              Bagikan Pengalamanmu
            </h2>
            <p className="mt-1 text-xs leading-relaxed text-[#5A4A4F]">
              Sudah pernah perawatan di Moudi Beauty? Ceritakan hasil nail art atau eyelash favorit
              Anda di sini.
            </p>

            <form onSubmit={handleSubmit} className="mt-5 space-y-4">
              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Nama Anda *
                </label>
                <input
                  type="text"
                  required
                  value={customerName}
                  onChange={(e) => setCustomerName(e.target.value)}
                  placeholder="Nama lengkap / panggilan"
                  className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Layanan yang Diambil
                </label>
                <select
                  value={treatmentLabel}
                  onChange={(e) => setTreatmentLabel(e.target.value)}
                  className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                >
                  {state.treatments.map((t) => (
                    <option key={t.id} value={t.name}>
                      {t.name}
                    </option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Rating Kepuasan
                </label>
                <div className="mt-2 flex items-center gap-1.5">
                  {[1, 2, 3, 4, 5].map((star) => (
                    <button
                      key={star}
                      type="button"
                      onClick={() => setRating(star)}
                      aria-label={`Beri ${star} bintang`}
                      className="p-1 transition-transform hover:scale-110"
                    >
                      <Star
                        className={`h-6 w-6 ${
                          star <= rating
                            ? 'fill-[#D4AF37] text-[#D4AF37]'
                            : 'text-[#E8A0B8]'
                        }`}
                      />
                    </button>
                  ))}
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold uppercase tracking-wider text-[#4A1525]">
                  Ulasan Anda *
                </label>
                <textarea
                  rows={4}
                  required
                  value={content}
                  onChange={(e) => setContent(e.target.value)}
                  placeholder="Ceritakan hasil, kerapian, dan kenyamanan sesi perawatan Anda..."
                  className="mt-1.5 w-full rounded-xl border border-[#F2D7E0] bg-white px-4 py-2.5 text-sm text-[#3B0F1D] focus:border-[#B83B6A] focus:outline-none"
                />
              </div>

              <button
                type="submit"
                className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#B83B6A] px-6 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#9E2D58]"
              >
                <Send className="h-3.5 w-3.5" />
                Kirim Ulasan Sekarang
              </button>
            </form>
          </div>
        </aside>
      </div>
    </div>
  );
}
