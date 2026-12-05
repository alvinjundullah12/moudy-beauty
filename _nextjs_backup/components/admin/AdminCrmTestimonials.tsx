'use client';

import React, { useState } from 'react';
import { Star, Eye, EyeOff, Trash2, History, Shield, X } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import { formatDateId, formatRupiah, getBookingStatusLabel } from '@/lib/booking-logic';
import type { User } from '@/lib/types';

interface AdminCrmTestimonialsProps {
  mode: 'crm' | 'testimonials';
}

export default function AdminCrmTestimonials({ mode }: AdminCrmTestimonialsProps) {
  const { state, updateUserRole, toggleTestimonialPublished, deleteTestimonial } = useMoudi();
  const [selectedCustomer, setSelectedCustomer] = useState<User | null>(null);

  if (mode === 'crm') {
    const customerHistory = selectedCustomer
      ? state.bookings.filter(
          (b) =>
            b.userId === selectedCustomer.id ||
            b.customerName.toLowerCase() === selectedCustomer.name.toLowerCase()
        )
      : [];

    return (
      <div className="space-y-6">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            CRM &amp; Histori Treatment Pelanggan
          </p>
          <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
            Data Pelanggan ({state.users.length})
          </h1>
        </div>

        <div className="overflow-x-auto rounded-[22px] border border-[#F2D7E0] bg-white">
          <table className="w-full text-left text-sm">
            <thead className="border-b border-[#F2D7E0] bg-[#FDF2F6] text-xs uppercase tracking-wider text-[#4A1525]">
              <tr>
                <th className="px-5 py-3.5">Nama &amp; Catatan</th>
                <th className="px-5 py-3.5">Kontak</th>
                <th className="px-5 py-3.5">Total Sesi</th>
                <th className="px-5 py-3.5">Peran</th>
                <th className="px-5 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-[#F2D7E0]">
              {state.users.map((u) => {
                const count = state.bookings.filter(
                  (b) =>
                    b.userId === u.id || b.customerName.toLowerCase() === u.name.toLowerCase()
                ).length;
                return (
                  <tr key={u.id} className="hover:bg-[#FFFBF7]">
                    <td className="px-5 py-3.5">
                      <p className="font-semibold text-[#3B0F1D]">{u.name}</p>
                      {u.notes && <p className="text-xs text-[#5A4A4F]">{u.notes}</p>}
                    </td>
                    <td className="px-5 py-3.5 text-xs text-[#5A4A4F]">
                      <p>{u.email}</p>
                      <p className="tabular-nums">{u.phone}</p>
                    </td>
                    <td className="px-5 py-3.5 font-semibold tabular-nums text-[#3B0F1D]">
                      {count}x
                    </td>
                    <td className="px-5 py-3.5">
                      <button
                        type="button"
                        onClick={() =>
                          updateUserRole(u.id, u.role === 'admin' ? 'customer' : 'admin')
                        }
                        className={`inline-flex items-center gap-1 rounded-full px-3 py-1 text-[11px] font-semibold ${
                          u.role === 'admin'
                            ? 'bg-[#4A1525] text-white'
                            : 'bg-[#FCEBF1] text-[#B83B6A]'
                        }`}
                      >
                        <Shield className="h-3 w-3" />
                        {u.role === 'admin' ? 'Admin' : 'Pelanggan'}
                      </button>
                    </td>
                    <td className="px-5 py-3.5 text-right">
                      <button
                        type="button"
                        onClick={() => setSelectedCustomer(u)}
                        className="inline-flex items-center gap-1.5 rounded-full border border-[#F2D7E0] px-3.5 py-1.5 text-xs font-semibold text-[#4A1525] hover:border-[#B83B6A] hover:text-[#B83B6A]"
                      >
                        <History className="h-3.5 w-3.5" />
                        Histori
                      </button>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>

        {selectedCustomer && (
          <div
            className="fixed inset-0 z-50 flex items-center justify-center bg-[#3B0F1D]/65 p-4 backdrop-blur-xs"
            onClick={() => setSelectedCustomer(null)}
          >
            <div
              className="w-full max-w-xl rounded-[24px] bg-[#FFFBF7] p-6 sm:p-8 shadow-2xl"
              onClick={(e) => e.stopPropagation()}
            >
              <div className="flex items-center justify-between border-b border-[#F2D7E0] pb-4">
                <div>
                  <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
                    Histori Treatment · {selectedCustomer.name}
                  </h2>
                  <p className="text-xs text-[#5A4A4F]">
                    {selectedCustomer.phone} · {selectedCustomer.email}
                  </p>
                </div>
                <button
                  type="button"
                  onClick={() => setSelectedCustomer(null)}
                  className="rounded-full p-1.5 text-[#5A4A4F] hover:bg-[#FCEBF1]"
                >
                  <X className="h-5 w-5" />
                </button>
              </div>
              <div className="mt-4 max-h-80 space-y-3 overflow-y-auto">
                {customerHistory.length === 0 ? (
                  <p className="py-6 text-center text-xs text-[#5A4A4F]">
                    Belum ada transaksi booking tercatat untuk pelanggan ini.
                  </p>
                ) : (
                  customerHistory.map((b) => (
                    <div
                      key={b.id}
                      className="rounded-2xl border border-[#F2D7E0] bg-white p-4 text-xs"
                    >
                      <div className="flex justify-between">
                        <span className="font-bold tabular-nums text-[#3B0F1D]">
                          #{b.bookingCode} · {formatDateId(b.bookingDate)} ({b.slotTime} WIB)
                        </span>
                        <span className="font-semibold text-[#B83B6A]">
                          {getBookingStatusLabel(b.status)}
                        </span>
                      </div>
                      <p className="mt-1 text-[#4A1525]">
                        {b.details.map((d) => d.treatmentName).join(', ')}
                      </p>
                      <p className="mt-1 font-semibold tabular-nums text-[#3B0F1D]">
                        {formatRupiah(b.totalPrice)}
                      </p>
                    </div>
                  ))
                )}
              </div>
            </div>
          </div>
        )}
      </div>
    );
  }

  // Testimonials Moderation Mode
  return (
    <div className="space-y-6">
      <div>
        <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
          Kurasi Ulasan Pelanggan
        </p>
        <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
          Moderasi Testimoni ({state.testimonials.length})
        </h1>
      </div>

      <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
        {state.testimonials.map((t) => (
          <div
            key={t.id}
            className="flex flex-col justify-between rounded-[20px] border border-[#F2D7E0] bg-white p-5"
          >
            <div>
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-0.5">
                  {Array.from({ length: t.rating }).map((_, idx) => (
                    <Star key={idx} className="h-4 w-4 fill-[#D4AF37] text-[#D4AF37]" />
                  ))}
                </div>
                <span
                  className={`rounded-full px-3 py-1 text-[11px] font-semibold ${
                    t.isPublished
                      ? 'bg-emerald-50 text-emerald-700'
                      : 'bg-amber-50 text-amber-700'
                  }`}
                >
                  {t.isPublished ? 'Ditampilkan' : 'Disembunyikan'}
                </span>
              </div>
              <p className="mt-3 text-sm leading-relaxed text-[#5A4A4F]">
                &ldquo;{t.content}&rdquo;
              </p>
              <p className="mt-3 font-serif text-base font-semibold text-[#3B0F1D]">
                {t.customerName}{' '}
                <span className="font-sans text-xs font-normal text-[#B83B6A]">
                  · {t.treatmentLabel}
                </span>
              </p>
            </div>

            <div className="mt-4 flex items-center justify-end gap-2 border-t border-[#F2D7E0] pt-3">
              <button
                type="button"
                onClick={() => toggleTestimonialPublished(t.id)}
                className="inline-flex items-center gap-1.5 rounded-full border border-[#F2D7E0] px-3.5 py-1.5 text-xs font-semibold text-[#4A1525] hover:border-[#B83B6A]"
              >
                {t.isPublished ? (
                  <>
                    <EyeOff className="h-3.5 w-3.5" />
                    Sembunyikan
                  </>
                ) : (
                  <>
                    <Eye className="h-3.5 w-3.5 text-emerald-600" />
                    Publikasikan
                  </>
                )}
              </button>
              <button
                type="button"
                onClick={() => deleteTestimonial(t.id)}
                className="inline-flex items-center gap-1 rounded-full border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50"
              >
                <Trash2 className="h-3.5 w-3.5" />
                Hapus
              </button>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
