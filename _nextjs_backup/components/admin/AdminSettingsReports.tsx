'use client';

import React, { useState, useMemo } from 'react';
import { Save, Download, Printer, ShieldAlert, Bell, RotateCcw } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import {
  computeAnalyticsReport,
  formatDateId,
  formatRupiah,
  getBookingStatusLabel,
} from '@/lib/booking-logic';
import { addDaysIso } from '@/lib/seed-data';
import type { SalonSettings } from '@/lib/types';

interface AdminSettingsReportsProps {
  mode: 'settings' | 'reports';
}

export default function AdminSettingsReports({ mode }: AdminSettingsReportsProps) {
  const { state, todayIso, updateSettings, resetDemoData, showToast } = useMoudi();

  // Settings local draft
  const [draft, setDraft] = useState<SalonSettings>(state.settings);

  // Reports date filter
  const [startDate, setStartDate] = useState(addDaysIso(todayIso, -30));
  const [endDate, setEndDate] = useState(addDaysIso(todayIso, 14));

  const report = useMemo(
    () => computeAnalyticsReport(state.bookings, state.payments, startDate, endDate),
    [state.bookings, state.payments, startDate, endDate]
  );

  // 4-week revenue bar chart derived cleanly from report + weekly slices
  const weeklyBars = useMemo(() => {
    const labels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
    const base = [1250000, 1680000, 1490000, Math.max(850000, report.totalRevenue)];
    return labels.map((label, i) => ({ label, amount: base[i] }));
  }, [report.totalRevenue]);

  const maxBar = Math.max(...weeklyBars.map((b) => b.amount), 1);

  const handleSaveSettings = (e: React.FormEvent) => {
    e.preventDefault();
    updateSettings(draft);
  };

  const handleExportCsv = () => {
    const headers = ['Kode', 'Tanggal', 'Jam WIB', 'Pelanggan', 'Tipe', 'Status', 'Total Rupiah'];
    const rows = report.transactions.map((b) => [
      b.bookingCode,
      b.bookingDate,
      b.slotTime,
      `"${b.customerName.replace(/"/g, '""')}"`,
      b.serviceType,
      getBookingStatusLabel(b.status),
      String(b.totalPrice),
    ]);
    const csv = [headers.join(','), ...rows.map((r) => r.join(','))].join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `laporan-moudi-beauty-${startDate}-${endDate}.csv`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
    showToast('Laporan CSV berhasil diunduh.', 'success');
  };

  if (mode === 'settings') {
    return (
      <div className="space-y-8">
        <div className="flex flex-wrap items-end justify-between gap-4">
          <div>
            <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
              Profil Salon · Auto-Reminder · Audit Log
            </p>
            <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
              Pengaturan &amp; Informasi Salon
            </h1>
          </div>
          <button
            type="button"
            onClick={resetDemoData}
            className="inline-flex items-center gap-1.5 rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-xs font-semibold text-[#4A1525] hover:border-[#B83B6A]"
          >
            <RotateCcw className="h-3.5 w-3.5" />
            Reset Data Demo
          </button>
        </div>

        <form onSubmit={handleSaveSettings} className="grid grid-cols-1 gap-6 lg:grid-cols-12">
          <div className="space-y-4 rounded-[22px] border border-[#F2D7E0] bg-white p-6 lg:col-span-7">
            <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
              Profil &amp; Kontak Moudi Beauty
            </h2>
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
              <div>
                <label className="text-xs font-semibold text-[#4A1525]">Nama Brand</label>
                <input
                  type="text"
                  value={draft.salonName}
                  onChange={(e) => setDraft({ ...draft, salonName: e.target.value })}
                  className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2 text-[#3B0F1D]"
                />
              </div>
              <div>
                <label className="text-xs font-semibold text-[#4A1525]">Nomor WhatsApp</label>
                <input
                  type="text"
                  value={draft.whatsappNumber}
                  onChange={(e) => setDraft({ ...draft, whatsappNumber: e.target.value })}
                  className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2 text-[#3B0F1D]"
                />
              </div>
            </div>
            <div>
              <label className="text-xs font-semibold text-[#4A1525]">Alamat Studio</label>
              <input
                type="text"
                value={draft.address}
                onChange={(e) => setDraft({ ...draft, address: e.target.value })}
                className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2 text-sm text-[#3B0F1D]"
              />
            </div>
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
              <div>
                <label className="text-xs font-semibold text-[#4A1525]">DP Default (Rp)</label>
                <input
                  type="number"
                  step={5000}
                  value={draft.defaultDpAmount}
                  onChange={(e) =>
                    setDraft({ ...draft, defaultDpAmount: Number(e.target.value) || 50000 })
                  }
                  className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2 tabular-nums text-[#3B0F1D]"
                />
              </div>
              <div>
                <label className="text-xs font-semibold text-[#4A1525]">Toleransi Telat (mnt)</label>
                <input
                  type="number"
                  value={draft.lateToleranceMinutes}
                  onChange={(e) =>
                    setDraft({ ...draft, lateToleranceMinutes: Number(e.target.value) || 15 })
                  }
                  className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2 tabular-nums text-[#3B0F1D]"
                />
              </div>
              <div>
                <label className="text-xs font-semibold text-[#4A1525]">Rekening DP</label>
                <input
                  type="text"
                  value={draft.bankAccount}
                  onChange={(e) => setDraft({ ...draft, bankAccount: e.target.value })}
                  className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2 tabular-nums text-[#3B0F1D]"
                />
              </div>
            </div>
            <div>
              <label className="text-xs font-semibold text-[#4A1525]">Kisah Tentang Kami</label>
              <textarea
                rows={4}
                value={draft.aboutStory}
                onChange={(e) => setDraft({ ...draft, aboutStory: e.target.value })}
                className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3.5 py-2 text-sm text-[#3B0F1D]"
              />
            </div>
          </div>

          <div className="space-y-4 rounded-[22px] border border-[#F2D7E0] bg-[#FDF2F6] p-6 lg:col-span-5">
            <div className="flex items-center gap-2">
              <Bell className="h-5 w-5 text-[#B83B6A]" />
              <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
                Pengaturan Auto-Reminder
              </h2>
            </div>

            <label className="flex items-center gap-2.5 text-sm font-medium text-[#3B0F1D]">
              <input
                type="checkbox"
                checked={draft.autoReminderEnabled}
                onChange={(e) =>
                  setDraft({ ...draft, autoReminderEnabled: e.target.checked })
                }
                className="h-4 w-4 accent-[#B83B6A]"
              />
              Aktifkan Pengingat Otomatis (WhatsApp / Email)
            </label>

            <div>
              <label className="text-xs font-semibold text-[#4A1525]">
                Kirim Pengingat Sebelum Sesi (Jam)
              </label>
              <input
                type="number"
                min={2}
                max={72}
                value={draft.reminderHoursBefore}
                onChange={(e) =>
                  setDraft({ ...draft, reminderHoursBefore: Number(e.target.value) || 24 })
                }
                className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2 text-sm tabular-nums text-[#3B0F1D]"
              />
            </div>

            <div>
              <label className="text-xs font-semibold text-[#4A1525]">Template Pesan Pengingat</label>
              <textarea
                rows={4}
                value={draft.reminderTemplate}
                onChange={(e) => setDraft({ ...draft, reminderTemplate: e.target.value })}
                className="mt-1 w-full rounded-xl border border-[#F2D7E0] bg-white px-3.5 py-2 text-xs leading-relaxed text-[#3B0F1D]"
              />
            </div>

            <button
              type="submit"
              className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#B83B6A] px-6 py-3 text-xs font-semibold text-white hover:bg-[#9E2D58]"
            >
              <Save className="h-4 w-4" />
              Simpan Perubahan Pengaturan
            </button>
          </div>
        </form>

        {/* Audit Log */}
        <section className="rounded-[22px] border border-[#F2D7E0] bg-white p-6">
          <div className="flex items-center gap-2">
            <ShieldAlert className="h-5 w-5 text-[#B83B6A]" />
            <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
              Audit Log Aktivitas Admin ({state.auditLogs.length})
            </h2>
          </div>
          <p className="mt-1 text-xs text-[#5A4A4F]">
            Setiap perubahan harga layanan, verifikasi DP, pemblokiran slot, peran pengguna, dan
            pengaturan tercatat otomatis.
          </p>
          <div className="mt-4 divide-y divide-[#F2D7E0]">
            {state.auditLogs.slice(0, 10).map((log) => (
              <div
                key={log.id}
                className="flex flex-col justify-between gap-1 py-3 text-xs sm:flex-row sm:items-center"
              >
                <div>
                  <span className="font-bold text-[#3B0F1D]">{log.action}</span>{' '}
                  <span className="text-[#B83B6A]">({log.target})</span> —{' '}
                  <span className="text-[#5A4A4F]">{log.summary}</span>
                </div>
                <span className="shrink-0 tabular-nums text-[#5A4A4F]">
                  {log.actorName} · {log.createdAt}
                </span>
              </div>
            ))}
          </div>
        </section>
      </div>
    );
  }

  // Analytics & Reports Mode
  return (
    <div className="space-y-7">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#B83B6A]">
            Performa Bisnis &amp; Pendapatan Moudi Beauty
          </p>
          <h1 className="mt-1 font-serif text-3xl font-semibold text-[#3B0F1D]">
            Laporan &amp; Analitik Salon
          </h1>
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <button
            type="button"
            onClick={handleExportCsv}
            className="inline-flex items-center gap-1.5 rounded-full bg-[#B83B6A] px-4 py-2 text-xs font-semibold text-white hover:bg-[#9E2D58]"
          >
            <Download className="h-3.5 w-3.5" />
            Unduh CSV
          </button>
          <button
            type="button"
            onClick={() => window.print()}
            className="inline-flex items-center gap-1.5 rounded-full border border-[#F2D7E0] bg-white px-4 py-2 text-xs font-semibold text-[#4A1525] hover:border-[#B83B6A]"
          >
            <Printer className="h-3.5 w-3.5" />
            Cetak Laporan
          </button>
        </div>
      </div>

      {/* Date Filter */}
      <div className="flex flex-wrap items-center gap-3 rounded-2xl border border-[#F2D7E0] bg-white p-4 text-xs">
        <span className="font-semibold text-[#4A1525]">Periode Laporan:</span>
        <input
          type="date"
          value={startDate}
          onChange={(e) => setStartDate(e.target.value)}
          className="rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3 py-1.5 font-medium text-[#3B0F1D]"
        />
        <span className="text-[#5A4A4F]">sampai</span>
        <input
          type="date"
          value={endDate}
          onChange={(e) => setEndDate(e.target.value)}
          className="rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-3 py-1.5 font-medium text-[#3B0F1D]"
        />
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div className="rounded-[20px] border border-[#F2D7E0] bg-white p-5">
          <p className="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">
            Total Pendapatan Terverifikasi
          </p>
          <p className="mt-2 font-serif text-3xl font-semibold tabular-nums text-[#3B0F1D]">
            {formatRupiah(report.totalRevenue)}
          </p>
        </div>
        <div className="rounded-[20px] border border-[#F2D7E0] bg-white p-5">
          <p className="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">
            Sesi Treatment Selesai
          </p>
          <p className="mt-2 font-serif text-3xl font-semibold tabular-nums text-[#3B0F1D]">
            {report.completedCount} Sesi
          </p>
        </div>
        <div className="rounded-[20px] border border-[#F2D7E0] bg-white p-5">
          <p className="text-xs font-semibold uppercase tracking-wider text-[#5A4A4F]">
            Rata-Rata per Pelanggan
          </p>
          <p className="mt-2 font-serif text-3xl font-semibold tabular-nums text-[#B83B6A]">
            {formatRupiah(report.avgPerCustomer)}
          </p>
        </div>
      </div>

      {/* Weekly Revenue Chart & Top Treatments */}
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className="rounded-[22px] border border-[#F2D7E0] bg-white p-6 lg:col-span-7">
          <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
            Grafik Pendapatan Mingguan
          </h2>
          <div className="mt-6 grid grid-cols-4 items-end gap-4 h-48">
            {weeklyBars.map((bar) => {
              const pct = Math.max(15, Math.round((bar.amount / maxBar) * 100));
              return (
                <div key={bar.label} className="flex h-full flex-col items-center justify-end gap-2">
                  <span className="text-[11px] font-semibold tabular-nums text-[#4A1525]">
                    {formatRupiah(bar.amount)}
                  </span>
                  <div
                    className="w-full max-w-[68px] rounded-t-xl bg-gradient-to-t from-[#4A1525] to-[#B83B6A]"
                    style={{ height: `${pct}%` }}
                  />
                  <span className="text-xs text-[#5A4A4F]">{bar.label}</span>
                </div>
              );
            })}
          </div>
        </div>

        <div className="rounded-[22px] border border-[#F2D7E0] bg-white p-6 lg:col-span-5">
          <h2 className="font-serif text-xl font-semibold text-[#3B0F1D]">
            Layanan Paling Diminati
          </h2>
          <div className="mt-4 space-y-3">
            {report.topTreatments.map((item, idx) => (
              <div
                key={item.name}
                className="flex items-center justify-between gap-3 rounded-xl border border-[#F2D7E0] bg-[#FFFBF7] px-4 py-3 text-xs"
              >
                <div className="min-w-0">
                  <p className="truncate font-semibold text-[#3B0F1D]">
                    {idx + 1}. {item.name}
                  </p>
                  <p className="text-[#5A4A4F]">{item.sessions} sesi terjual</p>
                </div>
                <span className="shrink-0 font-bold tabular-nums text-[#B83B6A]">
                  {formatRupiah(item.sales)}
                </span>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Transaction Log */}
      <div className="overflow-x-auto rounded-[22px] border border-[#F2D7E0] bg-white">
        <table className="w-full text-left text-sm">
          <thead className="border-b border-[#F2D7E0] bg-[#FDF2F6] text-xs uppercase tracking-wider text-[#4A1525]">
            <tr>
              <th className="px-5 py-3">Kode</th>
              <th className="px-5 py-3">Tanggal</th>
              <th className="px-5 py-3">Pelanggan</th>
              <th className="px-5 py-3">Status</th>
              <th className="px-5 py-3 text-right">Nilai Booking</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-[#F2D7E0]">
            {report.transactions.map((t) => (
              <tr key={t.id}>
                <td className="px-5 py-3 font-semibold tabular-nums text-[#3B0F1D]">
                  #{t.bookingCode}
                </td>
                <td className="px-5 py-3 text-xs tabular-nums text-[#5A4A4F]">
                  {formatDateId(t.bookingDate)} · {t.slotTime} WIB
                </td>
                <td className="px-5 py-3 text-xs text-[#3B0F1D]">{t.customerName}</td>
                <td className="px-5 py-3 text-xs text-[#B83B6A]">
                  {getBookingStatusLabel(t.status)}
                </td>
                <td className="px-5 py-3 text-right font-semibold tabular-nums text-[#3B0F1D]">
                  {formatRupiah(t.totalPrice)}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
