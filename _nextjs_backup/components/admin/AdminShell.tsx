'use client';

import React, { useState } from 'react';
import {
  LayoutDashboard,
  CalendarCheck2,
  Clock,
  Sparkles,
  Images,
  Users,
  MessageSquareHeart,
  Settings,
  BarChart3,
  ArrowLeft,
  Menu,
  X,
} from 'lucide-react';
import { useMoudi } from '@/lib/store';
import AdminDashboard from './AdminDashboard';
import AdminBookings from './AdminBookings';
import AdminSchedules from './AdminSchedules';
import AdminServicesCatalog from './AdminServicesCatalog';
import AdminCrmTestimonials from './AdminCrmTestimonials';
import AdminSettingsReports from './AdminSettingsReports';

export type AdminTab =
  | 'dashboard'
  | 'bookings'
  | 'schedules'
  | 'services'
  | 'catalog'
  | 'crm'
  | 'testimonials'
  | 'settings'
  | 'reports';

interface AdminShellProps {
  onExitAdmin: () => void;
}

const ADMIN_NAV: { id: AdminTab; label: string; icon: React.ComponentType<{ className?: string }> }[] = [
  { id: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
  { id: 'bookings', label: 'Pemesanan & DP', icon: CalendarCheck2 },
  { id: 'schedules', label: 'Jadwal & Slot', icon: Clock },
  { id: 'services', label: 'Manajemen Layanan', icon: Sparkles },
  { id: 'catalog', label: 'Katalog Portofolio', icon: Images },
  { id: 'crm', label: 'Data Pelanggan', icon: Users },
  { id: 'testimonials', label: 'Moderasi Testimoni', icon: MessageSquareHeart },
  { id: 'settings', label: 'Pengaturan & Audit', icon: Settings },
  { id: 'reports', label: 'Laporan Analitik', icon: BarChart3 },
];

export default function AdminShell({ onExitAdmin }: AdminShellProps) {
  const { state, currentUser } = useMoudi();
  const [activeTab, setActiveTab] = useState<AdminTab>('dashboard');
  const [sidebarOpen, setSidebarOpen] = useState(false);

  const pendingBadge = state.bookings.filter(
    (b) => b.status === 'verifikasi_admin' || b.rescheduleStatus === 'pending'
  ).length;

  const selectTab = (tab: AdminTab) => {
    setActiveTab(tab);
    setSidebarOpen(false);
  };

  const sidebarContent = (
    <div className="flex h-full flex-col justify-between bg-[#3B0F1D] text-[#F9D8E3]">
      <div>
        <div className="flex items-center justify-between border-b border-white/10 px-6 py-6">
          <div>
            <p className="font-serif text-xl font-semibold text-white">
              Moudi <span className="italic text-[#E8A0B8]">Beauty</span>
            </p>
            <p className="mt-0.5 text-[11px] uppercase tracking-[0.18em] text-[#E8A0B8]">
              Salon Administration
            </p>
          </div>
          <button
            type="button"
            onClick={() => setSidebarOpen(false)}
            className="rounded-lg p-1 text-[#F9D8E3] lg:hidden"
            aria-label="Tutup menu admin"
          >
            <X className="h-5 w-5" />
          </button>
        </div>

        <nav className="mt-4 space-y-1 px-3">
          {ADMIN_NAV.map((item) => {
            const Icon = item.icon;
            const active = activeTab === item.id;
            return (
              <button
                key={item.id}
                type="button"
                onClick={() => selectTab(item.id)}
                className={`flex w-full items-center justify-between rounded-xl px-4 py-2.5 text-left text-sm font-medium transition-colors ${
                  active
                    ? 'bg-[#B83B6A] text-white shadow-[0_8px_18px_-8px_rgba(184,59,106,0.7)]'
                    : 'text-[#F9D8E3]/80 hover:bg-white/10 hover:text-white'
                }`}
              >
                <span className="flex items-center gap-3">
                  <Icon className="h-4 w-4 shrink-0" />
                  <span>{item.label}</span>
                </span>
                {item.id === 'bookings' && pendingBadge > 0 && (
                  <span
                    className={`rounded-full px-2 py-0.5 text-[10px] font-bold tabular-nums ${
                      active ? 'bg-white text-[#B83B6A]' : 'bg-[#B83B6A] text-white'
                    }`}
                  >
                    {pendingBadge}
                  </span>
                )}
              </button>
            );
          })}
        </nav>
      </div>

      <div className="border-t border-white/10 p-4 space-y-3">
        <div className="rounded-xl bg-white/5 px-3.5 py-2.5 text-xs">
          <p className="font-semibold text-white">{currentUser?.name ?? 'Ayunda Putri'}</p>
          <p className="text-[#E8A0B8]">Admin · Ciracas Studio</p>
        </div>
        <button
          type="button"
          onClick={onExitAdmin}
          className="flex w-full items-center justify-center gap-2 rounded-full border border-[#E8A0B8]/35 px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-white/10"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          Kembali ke Website Pelanggan
        </button>
      </div>
    </div>
  );

  return (
    <div className="flex min-h-screen bg-[#FFFBF7]">
      {/* Desktop Sidebar */}
      <aside className="hidden w-64 shrink-0 lg:block">
        <div className="sticky top-0 h-screen">{sidebarContent}</div>
      </aside>

      {/* Mobile Drawer */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-50 flex bg-black/50 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        >
          <div className="h-full w-72 max-w-[85vw]" onClick={(e) => e.stopPropagation()}>
            {sidebarContent}
          </div>
        </div>
      )}

      {/* Main Content */}
      <div className="flex min-w-0 flex-1 flex-col">
        <header className="sticky top-0 z-30 flex items-center justify-between border-b border-[#F2D7E0] bg-[#FFFBF7]/95 px-5 py-4 backdrop-blur-md lg:hidden">
          <button
            type="button"
            onClick={() => setSidebarOpen(true)}
            className="inline-flex items-center gap-2 rounded-full border border-[#F2D7E0] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#3B0F1D]"
          >
            <Menu className="h-4 w-4" />
            Menu Admin
          </button>
          <button
            type="button"
            onClick={onExitAdmin}
            className="text-xs font-semibold text-[#B83B6A]"
          >
            Lihat Portal Pelanggan
          </button>
        </header>

        <main className="mx-auto w-full max-w-6xl flex-1 px-5 py-8 sm:px-8">
          {activeTab === 'dashboard' && (
            <AdminDashboard
              onGoBookings={() => setActiveTab('bookings')}
              onGoReports={() => setActiveTab('reports')}
            />
          )}
          {activeTab === 'bookings' && <AdminBookings />}
          {activeTab === 'schedules' && <AdminSchedules />}
          {activeTab === 'services' && <AdminServicesCatalog mode="services" />}
          {activeTab === 'catalog' && <AdminServicesCatalog mode="catalog" />}
          {activeTab === 'crm' && <AdminCrmTestimonials mode="crm" />}
          {activeTab === 'testimonials' && <AdminCrmTestimonials mode="testimonials" />}
          {activeTab === 'settings' && <AdminSettingsReports mode="settings" />}
          {activeTab === 'reports' && <AdminSettingsReports mode="reports" />}
        </main>
      </div>
    </div>
  );
}
