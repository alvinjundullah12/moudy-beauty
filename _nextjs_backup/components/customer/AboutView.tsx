'use client';

import React from 'react';
import Image from 'next/image';
import { MapPin, Clock, Phone, Heart, ShieldCheck, Sparkles, Award } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import { buildWhatsappUrl } from '@/lib/booking-logic';

interface AboutViewProps {
  onStartBooking: () => void;
}

export default function AboutView({ onStartBooking }: AboutViewProps) {
  const { state } = useMoudi();
  const { settings } = state;

  return (
    <div className="mx-auto max-w-7xl px-5 py-12 sm:px-8 space-y-16">
      {/* Story Split */}
      <section className="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
        <div className="lg:col-span-6 space-y-5">
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Tentang Moudi Beauty · Sejak 2022
          </p>
          <h1 className="font-serif text-3xl font-semibold leading-tight text-[#3B0F1D] sm:text-5xl">
            Butik Nail Art &amp; Eyelash Hangat di Ciracas, Jakarta Timur
          </h1>
          <p className="text-sm leading-relaxed text-[#5A4A4F] sm:text-base">
            {settings.aboutStory}
          </p>
          <div className="grid grid-cols-3 gap-4 border-t border-[#F2D7E0] pt-6">
            <div>
              <p className="font-serif text-3xl font-semibold tabular-nums text-[#B83B6A]">2022</p>
              <p className="mt-1 text-xs text-[#5A4A4F]">Tahun Berdiri</p>
            </div>
            <div>
              <p className="font-serif text-3xl font-semibold tabular-nums text-[#B83B6A]">1.200+</p>
              <p className="mt-1 text-xs text-[#5A4A4F]">Sesi Perawatan</p>
            </div>
            <div>
              <p className="font-serif text-3xl font-semibold tabular-nums text-[#B83B6A]">180+</p>
              <p className="mt-1 text-xs text-[#5A4A4F]">Koleksi Warna Gel</p>
            </div>
          </div>
        </div>

        <div className="lg:col-span-6">
          <div className="relative aspect-[4/3] w-full overflow-hidden rounded-[24px] border border-[#F2D7E0] bg-[#FCEBF1] shadow-[0_20px_48px_-22px_rgba(59,15,29,0.28)]">
            <Image
              src="/images/hero-studio.jpg"
              alt="Studio Moudi Beauty Ciracas Jakarta Timur"
              fill
              sizes="(max-width: 1024px) 100vw, 50vw"
              referrerPolicy="no-referrer"
              className="object-cover"
            />
          </div>
        </div>
      </section>

      {/* Visi & Misi */}
      <section className="grid grid-cols-1 gap-6 md:grid-cols-12">
        <div className="rounded-[22px] bg-[#4A1525] p-8 text-white md:col-span-5">
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#E8A0B8]">
            Visi Kami
          </p>
          <h2 className="mt-3 font-serif text-2xl font-semibold leading-snug text-white">
            Estetika Elegan yang Higienis &amp; Praktis
          </h2>
          <p className="mt-4 text-sm leading-relaxed text-[#F9D8E3]/90">{settings.vision}</p>
        </div>

        <div className="rounded-[22px] border border-[#F2D7E0] bg-[#FDF2F6] p-8 md:col-span-7">
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Misi Kami
          </p>
          <ul className="mt-4 space-y-3.5">
            {settings.missions.map((mission, idx) => (
              <li key={idx} className="flex items-start gap-3 text-sm leading-relaxed text-[#4A1525]">
                <span className="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#B83B6A] text-xs font-bold text-white">
                  {idx + 1}
                </span>
                <span>{mission}</span>
              </li>
            ))}
          </ul>
        </div>
      </section>

      {/* Master Artists & Values */}
      <section className="space-y-8">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Tim Artist &amp; Nilai Kami
          </p>
          <h2 className="mt-2 font-serif text-3xl font-semibold text-[#3B0F1D]">
            Ditangani oleh Tangan Terlatih
          </h2>
        </div>

        <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
          {[
            {
              name: 'Ayunda Putri',
              role: 'Founder & Lead Nail Artist',
              bio: 'Spesialis Russian Manicure, Bridal Nail Art, dan Custom Gel Design dengan sertifikasi teknik kuku Korea & Jepang.',
              img: '/images/treatment-nail-art.jpg',
            },
            {
              name: 'Nadia Sekar',
              role: 'Senior Lash & Brow Specialist',
              bio: 'Berpengalaman menangani lebih dari 700 sesi Wispy Natural, Soft Volume Eyelash, serta Keratin Lash Lift ramah mata sensitif.',
              img: '/images/treatment-eyelash.jpg',
            },
          ].map((artist) => (
            <div
              key={artist.name}
              className="flex flex-col overflow-hidden rounded-[22px] border border-[#F2D7E0] bg-white sm:flex-row"
            >
              <div className="relative h-56 w-full shrink-0 sm:h-auto sm:w-48">
                <Image
                  src={artist.img}
                  alt={artist.name}
                  fill
                  sizes="192px"
                  referrerPolicy="no-referrer"
                  className="object-cover"
                />
              </div>
              <div className="p-6">
                <p className="text-xs font-semibold uppercase tracking-wider text-[#B83B6A]">
                  {artist.role}
                </p>
                <h3 className="mt-1 font-serif text-2xl font-semibold text-[#3B0F1D]">
                  {artist.name}
                </h3>
                <p className="mt-3 text-sm leading-relaxed text-[#5A4A4F]">{artist.bio}</p>
              </div>
            </div>
          ))}
        </div>

        <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
          {[
            { icon: ShieldCheck, label: 'Sterilisasi Autoclave' },
            { icon: Sparkles, label: 'Gel Jepang & Korea' },
            { icon: Heart, label: 'Ramah Mata Sensitif' },
            { icon: Award, label: 'Garansi Perawatan' },
          ].map((val) => {
            const Icon = val.icon;
            return (
              <div
                key={val.label}
                className="flex items-center gap-3 rounded-2xl border border-[#F2D7E0] bg-white p-4"
              >
                <Icon className="h-5 w-5 shrink-0 text-[#B83B6A]" />
                <span className="text-xs font-semibold text-[#3B0F1D]">{val.label}</span>
              </div>
            );
          })}
        </div>
      </section>

      {/* Studio Location + Google Maps Embed */}
      <section className="grid grid-cols-1 gap-8 overflow-hidden rounded-[24px] border border-[#F2D7E0] bg-white lg:grid-cols-12">
        <div className="flex flex-col justify-between p-8 lg:col-span-5">
          <div className="space-y-4">
            <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
              Lokasi Studio
            </p>
            <h2 className="font-serif text-2xl font-semibold text-[#3B0F1D]">
              Kunjungi Moudi Beauty Ciracas
            </h2>
            <div className="space-y-3 text-sm text-[#5A4A4F]">
              <p className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-[#B83B6A]" />
                <span>{settings.address}</span>
              </p>
              <p className="flex items-start gap-2.5">
                <Clock className="mt-0.5 h-4 w-4 shrink-0 text-[#B83B6A]" />
                <span>
                  {settings.weekdayHours}
                  <br />
                  {settings.sundayHours}
                </span>
              </p>
              <p className="flex items-center gap-2.5">
                <Phone className="h-4 w-4 shrink-0 text-[#B83B6A]" />
                <a
                  href={buildWhatsappUrl(settings.whatsappNumber, 'Halo Moudi Beauty!')}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-semibold text-[#B83B6A] hover:underline"
                >
                  {settings.whatsappNumber}
                </a>
              </p>
            </div>
          </div>

          <button
            type="button"
            onClick={onStartBooking}
            className="mt-6 w-full rounded-full bg-[#B83B6A] px-6 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#9E2D58]"
          >
            Reservasi Kunjungan Studio
          </button>
        </div>

        <div className="min-h-[320px] bg-[#FCEBF1] lg:col-span-7">
          <iframe
            title="Peta Lokasi Moudi Beauty Ciracas Jakarta Timur"
            src={settings.mapsUrl}
            className="h-full min-h-[320px] w-full border-0"
            loading="lazy"
            referrerPolicy="no-referrer-when-downgrade"
          />
        </div>
      </section>
    </div>
  );
}
