'use client';

import React from 'react';
import { MapPin, Phone, Mail, Clock, Instagram, Sparkles, ShieldCheck } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import { buildWhatsappUrl } from '@/lib/booking-logic';
import type { CustomerRoute } from './Navbar';

interface FooterProps {
  onNavigate: (route: CustomerRoute) => void;
  onOpenAdmin: () => void;
}

export default function Footer({ onNavigate, onOpenAdmin }: FooterProps) {
  const { state } = useMoudi();
  const { settings } = state;

  const waLink = buildWhatsappUrl(
    settings.whatsappNumber,
    'Halo Moudi Beauty, saya ingin konsultasi layanan Nail Art & Eyelash.'
  );

  return (
    <footer className="bg-[#4A1525] text-[#F9D8E3]">
      <div className="mx-auto max-w-7xl px-5 py-16 sm:px-8">
        <div className="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
          {/* Brand */}
          <div className="space-y-4">
            <h2 className="font-serif text-2xl font-semibold text-white">
              Moudi <span className="italic text-[#E8A0B8]">Beauty</span>
            </h2>
            <p className="text-sm leading-relaxed text-[#F9D8E3]/85">
              &ldquo;{settings.slogan}&rdquo; — {settings.subSlogan}. Studio perawatan Nail Art,
              Eyelash Extension, Home Treatment Wedding &amp; Program Nail Tour di Ciracas, Jakarta Timur.
            </p>
            <div className="flex items-center gap-3 pt-1">
              <a
                href={`https://instagram.com/${settings.instagramHandle.replace('@', '')}`}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-1.5 rounded-full border border-white/20 px-3.5 py-1.5 text-xs font-medium text-white transition-colors hover:border-[#E8A0B8] hover:bg-white/10"
              >
                <Instagram className="h-3.5 w-3.5" />
                {settings.instagramHandle}
              </a>
              <a
                href={`https://tiktok.com/${settings.tiktokHandle}`}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-1.5 rounded-full border border-white/20 px-3.5 py-1.5 text-xs font-medium text-white transition-colors hover:border-[#E8A0B8] hover:bg-white/10"
              >
                <Sparkles className="h-3.5 w-3.5" />
                TikTok
              </a>
            </div>
          </div>

          {/* Navigasi */}
          <div>
            <h3 className="font-serif text-lg font-semibold text-white">Navigasi</h3>
            <ul className="mt-4 space-y-2.5 text-sm">
              {[
                { label: 'Beranda', route: 'home' as CustomerRoute },
                { label: 'Layanan & Harga', route: 'services' as CustomerRoute },
                { label: 'Katalog Desain', route: 'catalog' as CustomerRoute },
                { label: 'Booking Jadwal Online', route: 'booking' as CustomerRoute },
                { label: 'Lacak Status Booking', route: 'booking-status' as CustomerRoute },
                { label: 'Testimoni & Ulasan', route: 'testimonials' as CustomerRoute },
                { label: 'Tentang Moudi Beauty', route: 'about' as CustomerRoute },
              ].map((item) => (
                <li key={item.route}>
                  <button
                    type="button"
                    onClick={() => onNavigate(item.route)}
                    className="text-[#F9D8E3]/80 transition-colors hover:text-white"
                  >
                    {item.label}
                  </button>
                </li>
              ))}
            </ul>
          </div>

          {/* Jam Operasional */}
          <div>
            <h3 className="font-serif text-lg font-semibold text-white">Jam Operasional</h3>
            <div className="mt-4 space-y-3 text-sm text-[#F9D8E3]/85">
              <div className="flex items-start gap-2.5">
                <Clock className="mt-0.5 h-4 w-4 shrink-0 text-[#E8A0B8]" />
                <div>
                  <p className="font-medium text-white">{settings.weekdayHours}</p>
                  <p className="mt-1 text-[#F9D8E3]/80">{settings.sundayHours}</p>
                </div>
              </div>
              <div className="rounded-xl bg-[#3B0F1D]/70 p-3.5 text-xs leading-relaxed text-[#F9D8E3]/90">
                <p className="font-semibold text-white">5 Slot Harian Real-Time</p>
                <p className="mt-1 tabular-nums">11:00 · 13:00 · 15:00 · 17:00 · 19:00 WIB</p>
                <p className="mt-1 text-[#E8A0B8]">
                  Toleransi keterlambatan maksimal {settings.lateToleranceMinutes} menit.
                </p>
              </div>
            </div>
          </div>

          {/* Kontak */}
          <div>
            <h3 className="font-serif text-lg font-semibold text-white">Hubungi Kami</h3>
            <ul className="mt-4 space-y-3 text-sm text-[#F9D8E3]/85">
              <li className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-[#E8A0B8]" />
                <span>{settings.address}</span>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="h-4 w-4 shrink-0 text-[#E8A0B8]" />
                <a
                  href={waLink}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="hover:text-white underline-offset-4 hover:underline"
                >
                  WhatsApp {settings.whatsappNumber}
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <Mail className="h-4 w-4 shrink-0 text-[#E8A0B8]" />
                <span>{settings.email}</span>
              </li>
            </ul>
            <div className="mt-5">
              <button
                type="button"
                onClick={onOpenAdmin}
                className="inline-flex items-center gap-2 rounded-full border border-[#E8A0B8]/40 bg-[#3B0F1D] px-4 py-2 text-xs font-semibold text-[#F9D8E3] transition-colors hover:border-[#E8A0B8] hover:text-white"
              >
                <ShieldCheck className="h-3.5 w-3.5 text-[#E8A0B8]" />
                Masuk Portal Admin Salon
              </button>
            </div>
          </div>
        </div>

        <div className="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-[#F9D8E3]/70 sm:flex-row">
          <p>&copy; {new Date().getFullYear()} {settings.salonName} — Ciracas, Jakarta Timur. Hak Cipta Dilindungi.</p>
          <p>Sistem Booking &amp; Pelayanan Kecantikan · Waktu dalam WIB</p>
        </div>
      </div>
    </footer>
  );
}
