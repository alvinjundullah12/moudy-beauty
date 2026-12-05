'use client';

import React, { useState, useEffect } from 'react';
import { Menu, X, User, ShieldCheck, CalendarCheck2 } from 'lucide-react';
import { useMoudi } from '@/lib/store';

export type CustomerRoute =
  | 'home'
  | 'services'
  | 'catalog'
  | 'treatment-detail'
  | 'booking'
  | 'booking-status'
  | 'testimonials'
  | 'about'
  | 'auth';

interface NavbarProps {
  activeRoute: CustomerRoute;
  onNavigate: (route: CustomerRoute) => void;
  onOpenAdmin: () => void;
}

const NAV_ITEMS: { id: CustomerRoute; label: string }[] = [
  { id: 'home', label: 'Beranda' },
  { id: 'services', label: 'Layanan' },
  { id: 'catalog', label: 'Katalog' },
  { id: 'testimonials', label: 'Testimoni' },
  { id: 'about', label: 'Tentang Kami' },
];

export default function Navbar({ activeRoute, onNavigate, onOpenAdmin }: NavbarProps) {
  const { currentUser } = useMoudi();
  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 18);
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  const handleNav = (route: CustomerRoute) => {
    onNavigate(route);
    setMobileOpen(false);
  };

  return (
    <header
      className={`sticky top-0 z-40 transition-all duration-300 ${
        scrolled
          ? 'bg-[#FFFBF7]/95 backdrop-blur-md border-b border-[#F2D7E0] shadow-[0_6px_24px_-12px_rgba(74,21,37,0.12)]'
          : 'bg-[#FFFBF7]/85 backdrop-blur-sm border-b border-transparent'
      }`}
    >
      <div className="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
        {/* Zone 1: Brand Wordmark */}
        <button
          type="button"
          onClick={() => handleNav('home')}
          className="shrink-0 whitespace-nowrap text-left font-serif text-2xl font-semibold tracking-tight text-[#3B0F1D] transition-opacity hover:opacity-85"
        >
          Moudi <span className="italic text-[#B83B6A]">Beauty</span>
        </button>

        {/* Zone 2: Primary Navigation */}
        <nav aria-label="Navigasi utama" className="hidden items-center gap-7 lg:flex">
          {NAV_ITEMS.map((item) => {
            const isActive =
              activeRoute === item.id ||
              (item.id === 'services' && activeRoute === 'treatment-detail');
            return (
              <button
                key={item.id}
                type="button"
                onClick={() => handleNav(item.id)}
                className={`relative whitespace-nowrap shrink-0 py-1 text-sm font-medium transition-colors ${
                  isActive
                    ? 'text-[#B83B6A]'
                    : 'text-[#5A4A4F] hover:text-[#3B0F1D]'
                }`}
              >
                {item.label}
                {isActive && (
                  <span className="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-[#B83B6A]" />
                )}
              </button>
            );
          })}
        </nav>

        {/* Zone 3: Actions & Primary CTA */}
        <div className="hidden items-center gap-4 lg:flex">
          {currentUser?.role === 'admin' ? (
            <button
              type="button"
              onClick={onOpenAdmin}
              className="inline-flex shrink-0 whitespace-nowrap items-center gap-1.5 text-sm font-medium text-[#4A1525] hover:text-[#B83B6A] transition-colors"
            >
              <ShieldCheck className="h-4 w-4" />
              Admin Panel
            </button>
          ) : (
            <button
              type="button"
              onClick={() => handleNav('auth')}
              className="inline-flex shrink-0 whitespace-nowrap items-center gap-1.5 text-sm font-medium text-[#4A1525] hover:text-[#B83B6A] transition-colors"
            >
              <User className="h-4 w-4" />
              {currentUser ? currentUser.name.split(' ')[0] : 'Login / Daftar'}
            </button>
          )}

          <button
            type="button"
            onClick={() => handleNav('booking')}
            className="inline-flex shrink-0 whitespace-nowrap items-center gap-2 rounded-full bg-[#B83B6A] px-5 py-2.5 text-sm font-semibold text-white shadow-[0_8px_20px_-8px_rgba(184,59,106,0.55)] transition-all hover:bg-[#9E2D58] active:scale-[0.98]"
          >
            <CalendarCheck2 className="h-4 w-4" />
            Booking Sekarang
          </button>
        </div>

        {/* Mobile Toggle */}
        <button
          type="button"
          onClick={() => setMobileOpen((v) => !v)}
          aria-label="Buka menu navigasi"
          className="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#F2D7E0] text-[#3B0F1D] lg:hidden"
        >
          {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
        </button>
      </div>

      {/* Mobile Drawer */}
      {mobileOpen && (
        <div className="border-t border-[#F2D7E0] bg-[#FFFBF7] px-5 pb-6 pt-4 lg:hidden">
          <div className="flex flex-col gap-1">
            {NAV_ITEMS.map((item) => {
              const isActive = activeRoute === item.id;
              return (
                <button
                  key={item.id}
                  type="button"
                  onClick={() => handleNav(item.id)}
                  className={`rounded-xl px-4 py-3 text-left text-sm font-medium transition-colors ${
                    isActive
                      ? 'bg-[#FCEBF1] text-[#B83B6A]'
                      : 'text-[#3B0F1D] hover:bg-[#FDF2F6]'
                  }`}
                >
                  {item.label}
                </button>
              );
            })}
            <button
              type="button"
              onClick={() => handleNav('booking-status')}
              className="rounded-xl px-4 py-3 text-left text-sm font-medium text-[#3B0F1D] hover:bg-[#FDF2F6]"
            >
              Lacak Status Booking
            </button>
          </div>
          <div className="mt-4 flex flex-col gap-2.5 border-t border-[#F2D7E0] pt-4">
            <button
              type="button"
              onClick={() => {
                setMobileOpen(false);
                if (currentUser?.role === 'admin') {
                  onOpenAdmin();
                } else {
                  handleNav('auth');
                }
              }}
              className="w-full rounded-full border border-[#E8A0B8] px-4 py-2.5 text-center text-sm font-semibold text-[#4A1525]"
            >
              {currentUser?.role === 'admin'
                ? 'Buka Admin Panel'
                : currentUser
                  ? `Profil ${currentUser.name.split(' ')[0]}`
                  : 'Login / Daftar'}
            </button>
            <button
              type="button"
              onClick={() => handleNav('booking')}
              className="w-full rounded-full bg-[#B83B6A] px-4 py-2.5 text-center text-sm font-semibold text-white"
            >
              Booking Sekarang
            </button>
          </div>
        </div>
      )}
    </header>
  );
}
