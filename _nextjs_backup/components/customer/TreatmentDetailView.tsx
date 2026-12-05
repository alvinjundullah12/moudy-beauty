'use client';

import React from 'react';
import Image from 'next/image';
import { ArrowLeft, Clock, CheckCircle2, CalendarCheck2, ShieldCheck } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import { formatRupiah, getCategoryLabel } from '@/lib/booking-logic';
import type { ServiceType, Treatment } from '@/lib/types';

interface TreatmentDetailViewProps {
  treatment: Treatment;
  onBack: () => void;
  onBookTreatment: (opts: { treatmentId: string; serviceType: ServiceType }) => void;
}

export default function TreatmentDetailView({
  treatment,
  onBack,
  onBookTreatment,
}: TreatmentDetailViewProps) {
  const { state } = useMoudi();
  const serviceType: ServiceType =
    treatment.category === 'wedding'
      ? 'wedding'
      : treatment.category === 'nail_tour'
        ? 'nail_tour'
        : 'studio';

  return (
    <div className="mx-auto max-w-6xl px-5 py-10 sm:px-8">
      <button
        type="button"
        onClick={onBack}
        className="inline-flex items-center gap-2 text-sm font-medium text-[#5A4A4F] transition-colors hover:text-[#B83B6A]"
      >
        <ArrowLeft className="h-4 w-4" />
        Kembali ke Daftar Layanan
      </button>

      <div className="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-12">
        {/* Image & Quick Info */}
        <div className="lg:col-span-5">
          <div className="relative aspect-[4/4] w-full overflow-hidden rounded-[24px] border border-[#F2D7E0] bg-[#FCEBF1] shadow-[0_18px_40px_-20px_rgba(74,21,37,0.25)]">
            <Image
              src={treatment.imageUrl}
              alt={treatment.name}
              fill
              sizes="(max-width: 1024px) 100vw, 42vw"
              referrerPolicy="no-referrer"
              className="object-cover"
            />
          </div>

          <div className="mt-6 rounded-[20px] border border-[#F2D7E0] bg-[#FDF2F6] p-6">
            <h3 className="font-serif text-lg font-semibold text-[#3B0F1D]">
              Fasilitas Inklusif
            </h3>
            <ul className="mt-4 space-y-2.5">
              {treatment.inclusions.map((inc) => (
                <li key={inc} className="flex items-start gap-2.5 text-sm text-[#4A1525]">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-[#B83B6A]" />
                  <span>{inc}</span>
                </li>
              ))}
            </ul>
          </div>
        </div>

        {/* Details & 4 Ritual Steps */}
        <div className="lg:col-span-7 space-y-8">
          <div className="border-b border-[#F2D7E0] pb-6">
            <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
              {getCategoryLabel(treatment.category)} · {treatment.badgeLabel}
            </p>
            <h1 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D] sm:text-4xl">
              {treatment.name}
            </h1>
            <p className="mt-4 text-sm leading-relaxed text-[#5A4A4F] sm:text-base">
              {treatment.description}
            </p>

            <div className="mt-6 flex flex-wrap items-center gap-6">
              <div>
                <p className="text-xs uppercase tracking-wider text-[#5A4A4F]">Tarif Layanan</p>
                <p className="font-serif text-3xl font-semibold tabular-nums text-[#3B0F1D]">
                  {formatRupiah(treatment.price)}
                </p>
              </div>
              <div className="h-10 w-px bg-[#F2D7E0]" />
              <div>
                <p className="text-xs uppercase tracking-wider text-[#5A4A4F]">Estimasi Durasi</p>
                <p className="inline-flex items-center gap-1.5 font-medium text-[#3B0F1D]">
                  <Clock className="h-4 w-4 text-[#B83B6A]" />
                  {treatment.durationMinutes} menit
                </p>
              </div>
              <div className="h-10 w-px bg-[#F2D7E0]" />
              <div>
                <p className="text-xs uppercase tracking-wider text-[#5A4A4F]">Down Payment</p>
                <p className="font-medium tabular-nums text-[#B83B6A]">
                  {formatRupiah(Math.min(treatment.price, state.settings.defaultDpAmount))}
                </p>
              </div>
            </div>

            <div className="mt-7 flex flex-wrap items-center gap-3">
              <button
                type="button"
                onClick={() => onBookTreatment({ treatmentId: treatment.id, serviceType })}
                className="inline-flex items-center gap-2 rounded-full bg-[#B83B6A] px-8 py-3.5 text-sm font-semibold text-white shadow-[0_10px_24px_-8px_rgba(184,59,106,0.55)] transition-colors hover:bg-[#9E2D58]"
              >
                <CalendarCheck2 className="h-4 w-4" />
                Booking Layanan Ini
              </button>
              <span className="inline-flex items-center gap-1.5 text-xs text-[#5A4A4F]">
                <ShieldCheck className="h-4 w-4 text-[#B83B6A]" />
                Toleransi keterlambatan {state.settings.lateToleranceMinutes} menit
              </span>
            </div>
          </div>

          {/* 4 Ritual Steps */}
          <div>
            <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
              Tahapan Perawatan
            </p>
            <h2 className="mt-1.5 font-serif text-2xl font-semibold text-[#3B0F1D]">
              4 Langkah Ritual di Moudi Beauty
            </h2>
            <div className="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
              {treatment.ritualSteps.map((step) => (
                <div
                  key={step.step}
                  className="rounded-[18px] border border-[#F2D7E0] bg-white p-5"
                >
                  <p className="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">
                    {step.step}
                  </p>
                  <p className="mt-2 text-sm leading-relaxed text-[#5A4A4F]">{step.detail}</p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
