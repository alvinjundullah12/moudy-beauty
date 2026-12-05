'use client';

import React, { createContext, useContext, useEffect, useState, useCallback } from 'react';
import {
  calculateBookingSummary,
  formatRupiah,
  isSlotAvailable,
} from './booking-logic';
import { createInitialSeedState, getTodayWibIso, type MoudiSeedState } from './seed-data';
import type {
  AuditLog,
  Booking,
  DailySlotTime,
  DesignReference,
  Payment,
  PaymentMethod,
  SalonSettings,
  ScheduleSlot,
  ServiceType,
  Testimonial,
  Treatment,
  User,
  UserRole,
} from './types';

const STORAGE_KEY = 'moudi_beauty_state_v1';

interface CreateBookingInput {
  customerName: string;
  customerPhone: string;
  serviceType: ServiceType;
  bookingDate: string;
  slotTime: DailySlotTime;
  guestCount: number;
  treatmentIds: string[];
  designReferenceId?: string;
  customDesignPreview?: string;
  eventLocation?: string;
  notes?: string;
  reminderChannel?: 'whatsapp' | 'email';
  isManualByAdmin?: boolean;
}

interface MoudiContextValue {
  state: MoudiSeedState;
  currentUser: User | null;
  todayIso: string;
  toast: { message: string; type: 'success' | 'error' | 'info' } | null;
  showToast: (message: string, type?: 'success' | 'error' | 'info') => void;
  clearToast: () => void;

  // Auth
  login: (email: string, password?: string) => { ok: boolean; user?: User; error?: string };
  register: (name: string, email: string, phone: string) => { ok: boolean; user?: User; error?: string };
  logout: () => void;

  // Customer & Admin Booking Flows
  createBooking: (input: CreateBookingInput) => { ok: boolean; booking?: Booking; error?: string };
  uploadDpProof: (
    bookingId: string,
    method: PaymentMethod,
    proofUrl: string,
    proofFileName: string
  ) => void;
  verifyDp: (bookingId: string) => void;
  rejectDpOrCancel: (bookingId: string, reason: string, cancelBooking: boolean) => void;
  completeBooking: (bookingId: string, settlementMethod: PaymentMethod) => void;
  requestReschedule: (
    bookingId: string,
    newDate: string,
    newSlot: DailySlotTime,
    reason: string
  ) => { ok: boolean; error?: string };
  processReschedule: (bookingId: string, approve: boolean) => void;
  markReminderSent: (bookingId: string) => void;

  // Schedules
  upsertScheduleSlot: (slot: Omit<ScheduleSlot, 'id'> & { id?: string }) => void;

  // Treatments
  saveTreatment: (treatment: Omit<Treatment, 'id' | 'slug'> & { id?: string }) => void;
  toggleTreatmentActive: (treatmentId: string) => void;
  deleteTreatment: (treatmentId: string) => void;

  // Designs
  saveDesign: (design: Omit<DesignReference, 'id' | 'viewsCount' | 'uploadedAt'> & { id?: string }) => void;
  incrementDesignView: (designId: string) => void;
  deleteDesign: (designId: string) => void;

  // Testimonials
  addTestimonial: (input: {
    customerName: string;
    treatmentLabel: string;
    rating: number;
    content: string;
    photoUrl?: string;
  }) => void;
  toggleTestimonialPublished: (id: string) => void;
  deleteTestimonial: (id: string) => void;

  // Users & Settings
  updateUserRole: (userId: string, role: UserRole) => void;
  updateSettings: (next: SalonSettings) => void;
  resetDemoData: () => void;
}

const MoudiContext = createContext<MoudiContextValue | null>(null);

function formatWibNowLabel(): string {
  const now = new Date();
  const wib = new Date(now.getTime() + 7 * 60 * 60 * 1000);
  const date = wib.toISOString().slice(0, 10);
  const time = wib.toISOString().slice(11, 16);
  return `${date} ${time} WIB`;
}

export function MoudiProvider({ children }: { children: React.ReactNode }) {
  const [state, setState] = useState<MoudiSeedState>(() => createInitialSeedState());
  const [currentUser, setCurrentUser] = useState<User | null>(null);
  const [hydrated, setHydrated] = useState(false);
  const [toast, setToast] = useState<{ message: string; type: 'success' | 'error' | 'info' } | null>(
    null
  );

  const todayIso = getTodayWibIso();

  useEffect(() => {
    const timer = window.setTimeout(() => {
      try {
        const saved = window.localStorage.getItem(STORAGE_KEY);
        if (saved) {
          const parsed = JSON.parse(saved) as {
            state?: MoudiSeedState;
            currentUserId?: string | null;
          };
          if (parsed.state && Array.isArray(parsed.state.treatments)) {
            setState(parsed.state);
            if (parsed.currentUserId) {
              const found = parsed.state.users.find((u) => u.id === parsed.currentUserId) ?? null;
              setCurrentUser(found);
            }
          }
        }
      } catch {
        // Ignore corrupted storage and keep fresh seed
      } finally {
        setHydrated(true);
      }
    }, 0);
    return () => window.clearTimeout(timer);
  }, []);

  useEffect(() => {
    if (!hydrated) return;
    try {
      window.localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify({ state, currentUserId: currentUser?.id ?? null })
      );
    } catch {
      // Ignore storage quota errors
    }
  }, [state, currentUser, hydrated]);

  const showToast = useCallback(
    (message: string, type: 'success' | 'error' | 'info' = 'success') => {
      setToast({ message, type });
    },
    []
  );

  useEffect(() => {
    if (!toast) return;
    const timer = window.setTimeout(() => setToast(null), 4200);
    return () => window.clearTimeout(timer);
  }, [toast]);

  const clearToast = useCallback(() => setToast(null), []);

  const appendAudit = useCallback(
    (prev: MoudiSeedState, action: string, target: string, summary: string): AuditLog[] => {
      const entry: AuditLog = {
        id: `log-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
        actorName: currentUser?.name ?? 'Ayunda Putri',
        action,
        target,
        summary,
        createdAt: formatWibNowLabel(),
      };
      return [entry, ...prev.auditLogs].slice(0, 60);
    },
    [currentUser]
  );

  const login = useCallback(
    (email: string): { ok: boolean; user?: User; error?: string } => {
      const clean = email.trim().toLowerCase();
      const found = state.users.find((u) => u.email.toLowerCase() === clean);
      if (!found) {
        return {
          ok: false,
          error: 'Email belum terdaftar. Gunakan akun demo atau daftar sebagai pelanggan baru.',
        };
      }
      setCurrentUser(found);
      showToast(`Selamat datang kembali, ${found.name}!`, 'success');
      return { ok: true, user: found };
    },
    [state.users, showToast]
  );

  const register = useCallback(
    (name: string, email: string, phone: string): { ok: boolean; user?: User; error?: string } => {
      const cleanEmail = email.trim().toLowerCase();
      if (!name.trim() || !cleanEmail || !phone.trim()) {
        return { ok: false, error: 'Mohon lengkapi nama, email, dan nomor WhatsApp.' };
      }
      if (state.users.some((u) => u.email.toLowerCase() === cleanEmail)) {
        return { ok: false, error: 'Email tersebut sudah terdaftar. Silakan masuk menggunakan email Anda.' };
      }
      const newUser: User = {
        id: `usr-${Date.now()}`,
        name: name.trim(),
        email: cleanEmail,
        phone: phone.trim(),
        role: 'customer',
        createdAt: new Date().toISOString(),
      };
      setState((prev) => ({
        ...prev,
        users: [newUser, ...prev.users],
      }));
      setCurrentUser(newUser);
      showToast(`Akun berhasil dibuat. Selamat datang di Moudi Beauty, ${newUser.name}!`, 'success');
      return { ok: true, user: newUser };
    },
    [state.users, showToast]
  );

  const logout = useCallback(() => {
    setCurrentUser(null);
    showToast('Anda telah keluar dari akun.', 'info');
  }, [showToast]);

  const createBooking = useCallback(
    (input: CreateBookingInput): { ok: boolean; booking?: Booking; error?: string } => {
      if (!input.customerName.trim() || !input.customerPhone.trim()) {
        return { ok: false, error: 'Nama lengkap dan nomor WhatsApp wajib diisi.' };
      }
      if (input.treatmentIds.length === 0) {
        return { ok: false, error: 'Pilih minimal satu layanan perawatan terlebih dahulu.' };
      }
      if ((input.serviceType === 'wedding' || input.serviceType === 'nail_tour') && !input.eventLocation?.trim()) {
        return {
          ok: false,
          error:
            input.serviceType === 'wedding'
              ? 'Mohon cantumkan alamat rumah atau nama hotel untuk Home Treatment Wedding.'
              : 'Mohon cantumkan lokasi event Program Nail Tour.',
        };
      }
      const available = isSlotAvailable(
        input.bookingDate,
        input.slotTime,
        state.schedules,
        state.bookings
      );
      if (!available) {
        return {
          ok: false,
          error: `Slot pukul ${input.slotTime} WIB pada tanggal tersebut sudah penuh atau ditutup. Silakan pilih jam lain.`,
        };
      }

      const summary = calculateBookingSummary(
        state.treatments,
        input.treatmentIds,
        input.guestCount,
        state.settings.defaultDpAmount
      );
      if (summary.selectedTreatments.length === 0) {
        return { ok: false, error: 'Layanan yang dipilih tidak valid.' };
      }

      const safeGuests = Math.max(1, Math.min(15, Math.floor(input.guestCount || 1)));
      const codeNum = 2610 + state.bookings.length + Math.floor(Math.random() * 80);
      const bookingId = `bk-${Date.now()}`;
      const newBooking: Booking = {
        id: bookingId,
        bookingCode: `MB-${codeNum}`,
        userId: currentUser?.role === 'customer' ? currentUser.id : undefined,
        customerName: input.customerName.trim(),
        customerPhone: input.customerPhone.trim(),
        serviceType: input.serviceType,
        bookingDate: input.bookingDate,
        slotTime: input.slotTime,
        guestCount: safeGuests,
        designReferenceId: input.designReferenceId || undefined,
        customDesignPreview: input.customDesignPreview || undefined,
        eventLocation: input.eventLocation?.trim() || undefined,
        notes: input.notes?.trim() || undefined,
        details: summary.selectedTreatments.map((t) => ({
          treatmentId: t.id,
          treatmentName: t.name,
          unitPrice: t.price,
          quantity: safeGuests,
          subtotal: t.price * safeGuests,
        })),
        totalPrice: summary.totalPrice,
        dpAmount: summary.dpAmount,
        status: input.isManualByAdmin ? 'dikonfirmasi' : 'menunggu_dp',
        rescheduleStatus: 'none',
        reminderChannel: input.reminderChannel ?? 'whatsapp',
        createdAt: new Date().toISOString(),
      };

      const manualPayment: Payment | null = input.isManualByAdmin
        ? {
            id: `pay-${Date.now()}`,
            bookingId,
            paymentType: 'dp',
            amount: summary.dpAmount,
            method: 'transfer_bank',
            status: 'verified',
            verifiedBy: currentUser?.name ?? 'Ayunda Putri',
            verifiedAt: formatWibNowLabel(),
            createdAt: new Date().toISOString(),
          }
        : null;

      setState((prev) => ({
        ...prev,
        bookings: [newBooking, ...prev.bookings],
        payments: manualPayment ? [manualPayment, ...prev.payments] : prev.payments,
        auditLogs: input.isManualByAdmin
          ? appendAudit(
              prev,
              'Booking Manual',
              `#${newBooking.bookingCode}`,
              `Admin membuat booking manual atas nama ${newBooking.customerName} (${newBooking.bookingDate} ${newBooking.slotTime} WIB).`
            )
          : prev.auditLogs,
      }));

      showToast(
        input.isManualByAdmin
          ? `Booking manual #${newBooking.bookingCode} berhasil dikonfirmasi & mengunci slot.`
          : `Booking #${newBooking.bookingCode} berhasil dibuat! Silakan unggah bukti DP untuk mengunci jadwal.`,
        'success'
      );

      return { ok: true, booking: newBooking };
    },
    [state.schedules, state.bookings, state.treatments, state.settings.defaultDpAmount, currentUser, appendAudit, showToast]
  );

  const uploadDpProof = useCallback(
    (bookingId: string, method: PaymentMethod, proofUrl: string, proofFileName: string) => {
      setState((prev) => {
        const target = prev.bookings.find((b) => b.id === bookingId);
        if (!target) return prev;

        const newPayment: Payment = {
          id: `pay-${Date.now()}`,
          bookingId,
          paymentType: 'dp',
          amount: target.dpAmount,
          method,
          proofUrl,
          proofFileName,
          status: 'pending',
          createdAt: new Date().toISOString(),
        };

        return {
          ...prev,
          bookings: prev.bookings.map((b) =>
            b.id === bookingId ? { ...b, status: 'verifikasi_admin' } : b
          ),
          payments: [newPayment, ...prev.payments.filter((p) => !(p.bookingId === bookingId && p.paymentType === 'dp' && p.status !== 'verified'))],
        };
      });
      showToast('Bukti DP berhasil diunggah! Menunggu verifikasi admin Moudi Beauty.', 'success');
    },
    [showToast]
  );

  const verifyDp = useCallback(
    (bookingId: string) => {
      setState((prev) => {
        const target = prev.bookings.find((b) => b.id === bookingId);
        if (!target) return prev;
        const hasDp = prev.payments.some((p) => p.bookingId === bookingId && p.paymentType === 'dp');
        const nextPayments: Payment[] = hasDp
          ? prev.payments.map((p) =>
              p.bookingId === bookingId && p.paymentType === 'dp'
                ? {
                    ...p,
                    status: 'verified',
                    verifiedBy: currentUser?.name ?? 'Ayunda Putri',
                    verifiedAt: formatWibNowLabel(),
                  }
                : p
            )
          : [
              {
                id: `pay-${Date.now()}`,
                bookingId,
                paymentType: 'dp',
                amount: target.dpAmount,
                method: 'transfer_bank',
                status: 'verified',
                verifiedBy: currentUser?.name ?? 'Ayunda Putri',
                verifiedAt: formatWibNowLabel(),
                createdAt: new Date().toISOString(),
              },
              ...prev.payments,
            ];

        return {
          ...prev,
          bookings: prev.bookings.map((b) =>
            b.id === bookingId ? { ...b, status: 'dikonfirmasi' } : b
          ),
          payments: nextPayments,
          auditLogs: appendAudit(
            prev,
            'Verifikasi DP',
            `#${target.bookingCode}`,
            `DP ${formatRupiah(target.dpAmount)} diverifikasi. Slot ${target.bookingDate} ${target.slotTime} WIB terkunci.`
          ),
        };
      });
      showToast('Pembayaran DP diverifikasi & jadwal resmi dikonfirmasi.', 'success');
    },
    [currentUser, appendAudit, showToast]
  );

  const rejectDpOrCancel = useCallback(
    (bookingId: string, reason: string, cancelBooking: boolean) => {
      setState((prev) => {
        const target = prev.bookings.find((b) => b.id === bookingId);
        if (!target) return prev;
        return {
          ...prev,
          bookings: prev.bookings.map((b) =>
            b.id === bookingId
              ? { ...b, status: cancelBooking ? 'dibatalkan' : 'menunggu_dp' }
              : b
          ),
          payments: prev.payments.map((p) =>
            p.bookingId === bookingId && p.paymentType === 'dp' && p.status === 'pending'
              ? { ...p, status: 'rejected', rejectionNote: reason || 'Bukti transfer tidak terbaca' }
              : p
          ),
          auditLogs: appendAudit(
            prev,
            cancelBooking ? 'Batalkan Booking' : 'Tolak Bukti DP',
            `#${target.bookingCode}`,
            reason || (cancelBooking ? 'Booking dibatalkan dan slot dibuka kembali.' : 'Bukti DP ditolak, pelanggan diminta unggah ulang.')
          ),
        };
      });
      showToast(
        cancelBooking
          ? 'Booking dibatalkan dan slot jadwal otomatis dibuka kembali.'
          : 'Bukti DP ditolak. Pelanggan dapat mengunggah ulang bukti transfer.',
        'info'
      );
    },
    [appendAudit, showToast]
  );

  const completeBooking = useCallback(
    (bookingId: string, settlementMethod: PaymentMethod) => {
      setState((prev) => {
        const target = prev.bookings.find((b) => b.id === bookingId);
        if (!target) return prev;
        const paidSoFar = prev.payments
          .filter((p) => p.bookingId === bookingId && p.status === 'verified')
          .reduce((sum, p) => sum + p.amount, 0);
        const remaining = Math.max(0, target.totalPrice - paidSoFar);
        const settlement: Payment | null =
          remaining > 0
            ? {
                id: `pay-${Date.now()}`,
                bookingId,
                paymentType: 'pelunasan',
                amount: remaining,
                method: settlementMethod,
                status: 'verified',
                verifiedBy: currentUser?.name ?? 'Ayunda Putri',
                verifiedAt: formatWibNowLabel(),
                createdAt: new Date().toISOString(),
              }
            : null;

        return {
          ...prev,
          bookings: prev.bookings.map((b) =>
            b.id === bookingId ? { ...b, status: 'selesai' } : b
          ),
          payments: settlement ? [settlement, ...prev.payments] : prev.payments,
          auditLogs: appendAudit(
            prev,
            'Selesaikan & Pelunasan',
            `#${target.bookingCode}`,
            `Sesi selesai. Pelunasan ${formatRupiah(remaining)} dicatat (${settlementMethod.toUpperCase()}).`
          ),
        };
      });
      showToast('Treatment selesai & pelunasan berhasil dicatat ke laporan.', 'success');
    },
    [currentUser, appendAudit, showToast]
  );

  const requestReschedule = useCallback(
    (
      bookingId: string,
      newDate: string,
      newSlot: DailySlotTime,
      reason: string
    ): { ok: boolean; error?: string } => {
      const available = isSlotAvailable(newDate, newSlot, state.schedules, state.bookings, bookingId);
      if (!available) {
        return {
          ok: false,
          error: `Slot ${newSlot} WIB pada tanggal ${newDate} sudah terisi. Silakan pilih jam lain.`,
        };
      }
      setState((prev) => ({
        ...prev,
        bookings: prev.bookings.map((b) =>
          b.id === bookingId
            ? {
                ...b,
                rescheduleRequestedDate: newDate,
                rescheduleRequestedSlot: newSlot,
                rescheduleReason: reason.trim() || 'Permintaan perubahan jadwal pelanggan',
                rescheduleStatus: 'pending',
              }
            : b
        ),
      }));
      showToast('Pengajuan reschedule berhasil dikirim ke Admin Moudi Beauty.', 'success');
      return { ok: true };
    },
    [state.schedules, state.bookings, showToast]
  );

  const processReschedule = useCallback(
    (bookingId: string, approve: boolean) => {
      setState((prev) => {
        const target = prev.bookings.find((b) => b.id === bookingId);
        if (!target || !target.rescheduleRequestedDate || !target.rescheduleRequestedSlot) return prev;
        return {
          ...prev,
          bookings: prev.bookings.map((b) => {
            if (b.id !== bookingId) return b;
            if (approve) {
              return {
                ...b,
                bookingDate: b.rescheduleRequestedDate!,
                slotTime: b.rescheduleRequestedSlot!,
                rescheduleStatus: 'approved',
              };
            }
            return {
              ...b,
              rescheduleStatus: 'rejected',
            };
          }),
          auditLogs: appendAudit(
            prev,
            approve ? 'Setujui Reschedule' : 'Tolak Reschedule',
            `#${target.bookingCode}`,
            approve
              ? `Jadwal dipindahkan ke ${target.rescheduleRequestedDate} pukul ${target.rescheduleRequestedSlot} WIB.`
              : `Pengajuan reschedule ke ${target.rescheduleRequestedDate} ditolak.`
          ),
        };
      });
      showToast(
        approve ? 'Jadwal berhasil dipindahkan ke slot baru.' : 'Pengajuan reschedule ditolak.',
        approve ? 'success' : 'info'
      );
    },
    [appendAudit, showToast]
  );

  const markReminderSent = useCallback(
    (bookingId: string) => {
      setState((prev) => {
        const target = prev.bookings.find((b) => b.id === bookingId);
        if (!target) return prev;
        return {
          ...prev,
          bookings: prev.bookings.map((b) =>
            b.id === bookingId ? { ...b, reminderSentAt: formatWibNowLabel() } : b
          ),
          auditLogs: appendAudit(
            prev,
            'Kirim Pengingat',
            `#${target.bookingCode}`,
            `Auto-reminder ${target.reminderChannel.toUpperCase()} dikirim ke ${target.customerName}.`
          ),
        };
      });
      showToast('Pengingat jadwal berhasil dikirim ke pelanggan.', 'success');
    },
    [appendAudit, showToast]
  );

  const upsertScheduleSlot = useCallback(
    (slot: Omit<ScheduleSlot, 'id'> & { id?: string }) => {
      setState((prev) => {
        const existingIdx = prev.schedules.findIndex(
          (s) => s.date === slot.date && s.slotTime === slot.slotTime
        );
        const nextSlot: ScheduleSlot = {
          ...slot,
          id: slot.id ?? `sch-${slot.date}-${slot.slotTime}`,
        };
        const schedules =
          existingIdx >= 0
            ? prev.schedules.map((s, idx) => (idx === existingIdx ? nextSlot : s))
            : [nextSlot, ...prev.schedules];
        return {
          ...prev,
          schedules,
          auditLogs: appendAudit(
            prev,
            'Perbarui Slot Jadwal',
            `${slot.date} · ${slot.slotTime} WIB`,
            `Status slot diubah menjadi ${slot.status.toUpperCase()} (${slot.serviceType}${slot.eventTitle ? ` - ${slot.eventTitle}` : ''}).`
          ),
        };
      });
      showToast(`Slot ${slot.slotTime} WIB (${slot.date}) berhasil diperbarui.`, 'success');
    },
    [appendAudit, showToast]
  );

  const saveTreatment = useCallback(
    (input: Omit<Treatment, 'id' | 'slug'> & { id?: string }) => {
      setState((prev) => {
        const slug = input.name
          .toLowerCase()
          .replace(/[^a-z0-9]+/g, '-')
          .replace(/(^-|-$)/g, '');
        if (input.id) {
          const existing = prev.treatments.find((t) => t.id === input.id);
          return {
            ...prev,
            treatments: prev.treatments.map((t) =>
              t.id === input.id ? { ...input, id: t.id, slug } : t
            ),
            auditLogs: appendAudit(
              prev,
              'Ubah Layanan',
              input.name,
              existing && existing.price !== input.price
                ? `Harga diubah dari ${formatRupiah(existing.price)} menjadi ${formatRupiah(input.price)}.`
                : `Detail layanan ${input.name} diperbarui.`
            ),
          };
        }
        const created: Treatment = {
          ...input,
          id: `trt-${Date.now()}`,
          slug,
        };
        return {
          ...prev,
          treatments: [created, ...prev.treatments],
          auditLogs: appendAudit(
            prev,
            'Tambah Layanan',
            created.name,
            `Layanan baru ditambahkan dengan tarif ${formatRupiah(created.price)}.`
          ),
        };
      });
      showToast('Data layanan berhasil disimpan.', 'success');
    },
    [appendAudit, showToast]
  );

  const toggleTreatmentActive = useCallback(
    (treatmentId: string) => {
      setState((prev) => {
        const target = prev.treatments.find((t) => t.id === treatmentId);
        if (!target) return prev;
        return {
          ...prev,
          treatments: prev.treatments.map((t) =>
            t.id === treatmentId ? { ...t, isActive: !t.isActive } : t
          ),
          auditLogs: appendAudit(
            prev,
            'Status Layanan',
            target.name,
            `Layanan ${!target.isActive ? 'diaktifkan' : 'dinonaktifkan'}.`
          ),
        };
      });
      showToast('Status ketersediaan layanan diperbarui.', 'info');
    },
    [appendAudit, showToast]
  );

  const deleteTreatment = useCallback(
    (treatmentId: string) => {
      setState((prev) => {
        const target = prev.treatments.find((t) => t.id === treatmentId);
        if (!target) return prev;
        return {
          ...prev,
          treatments: prev.treatments.filter((t) => t.id !== treatmentId),
          auditLogs: appendAudit(prev, 'Hapus Layanan', target.name, 'Layanan dihapus dari daftar.'),
        };
      });
      showToast('Layanan berhasil dihapus.', 'info');
    },
    [appendAudit, showToast]
  );

  const saveDesign = useCallback(
    (input: Omit<DesignReference, 'id' | 'viewsCount' | 'uploadedAt'> & { id?: string }) => {
      setState((prev) => {
        if (input.id) {
          return {
            ...prev,
            designs: prev.designs.map((d) =>
              d.id === input.id ? { ...d, ...input } : d
            ),
          };
        }
        const created: DesignReference = {
          ...input,
          id: `dsn-${Date.now()}`,
          viewsCount: 1,
          uploadedAt: todayIso,
        };
        return {
          ...prev,
          designs: [created, ...prev.designs],
          auditLogs: appendAudit(prev, 'Tambah Katalog', created.title, 'Desain baru ditambahkan ke portofolio.'),
        };
      });
      showToast('Katalog desain berhasil disimpan.', 'success');
    },
    [todayIso, appendAudit, showToast]
  );

  const incrementDesignView = useCallback((designId: string) => {
    setState((prev) => ({
      ...prev,
      designs: prev.designs.map((d) =>
        d.id === designId ? { ...d, viewsCount: d.viewsCount + 1 } : d
      ),
    }));
  }, []);

  const deleteDesign = useCallback(
    (designId: string) => {
      setState((prev) => ({
        ...prev,
        designs: prev.designs.filter((d) => d.id !== designId),
      }));
      showToast('Desain dihapus dari katalog.', 'info');
    },
    [showToast]
  );

  const addTestimonial = useCallback(
    (input: {
      customerName: string;
      treatmentLabel: string;
      rating: number;
      content: string;
      photoUrl?: string;
    }) => {
      const created: Testimonial = {
        id: `tst-${Date.now()}`,
        customerName: input.customerName.trim(),
        treatmentLabel: input.treatmentLabel.trim(),
        rating: Math.max(1, Math.min(5, input.rating)),
        content: input.content.trim(),
        photoUrl: input.photoUrl,
        isPublished: true,
        createdAt: todayIso,
      };
      setState((prev) => ({
        ...prev,
        testimonials: [created, ...prev.testimonials],
      }));
      showToast('Terima kasih! Ulasan cantik Anda sudah tampil di halaman Testimoni.', 'success');
    },
    [todayIso, showToast]
  );

  const toggleTestimonialPublished = useCallback(
    (id: string) => {
      setState((prev) => ({
        ...prev,
        testimonials: prev.testimonials.map((t) =>
          t.id === id ? { ...t, isPublished: !t.isPublished } : t
        ),
      }));
      showToast('Status publikasi testimoni diperbarui.', 'info');
    },
    [showToast]
  );

  const deleteTestimonial = useCallback(
    (id: string) => {
      setState((prev) => ({
        ...prev,
        testimonials: prev.testimonials.filter((t) => t.id !== id),
      }));
      showToast('Testimoni berhasil dihapus.', 'info');
    },
    [showToast]
  );

  const updateUserRole = useCallback(
    (userId: string, role: UserRole) => {
      setState((prev) => {
        const target = prev.users.find((u) => u.id === userId);
        if (!target) return prev;
        return {
          ...prev,
          users: prev.users.map((u) => (u.id === userId ? { ...u, role } : u)),
          auditLogs: appendAudit(
            prev,
            'Ubah Peran Pengguna',
            target.name,
            `Peran ${target.email} diubah menjadi ${role.toUpperCase()}.`
          ),
        };
      });
      showToast('Peran pengguna berhasil diperbarui.', 'success');
    },
    [appendAudit, showToast]
  );

  const updateSettings = useCallback(
    (next: SalonSettings) => {
      setState((prev) => ({
        ...prev,
        settings: next,
        auditLogs: appendAudit(
          prev,
          'Update Pengaturan',
          'Profil Salon & Auto-Reminder',
          `Pengaturan salon diperbarui (DP default ${formatRupiah(next.defaultDpAmount)}, toleransi ${next.lateToleranceMinutes} menit).`
        ),
      }));
      showToast('Pengaturan salon & pengingat otomatis berhasil disimpan.', 'success');
    },
    [appendAudit, showToast]
  );

  const resetDemoData = useCallback(() => {
    const fresh = createInitialSeedState();
    setState(fresh);
    setCurrentUser(null);
    window.localStorage.removeItem(STORAGE_KEY);
    showToast('Data demo Moudi Beauty dikembalikan ke kondisi awal.', 'info');
  }, [showToast]);

  return (
    <MoudiContext.Provider
      value={{
        state,
        currentUser,
        todayIso,
        toast,
        showToast,
        clearToast,
        login,
        register,
        logout,
        createBooking,
        uploadDpProof,
        verifyDp,
        rejectDpOrCancel,
        completeBooking,
        requestReschedule,
        processReschedule,
        markReminderSent,
        upsertScheduleSlot,
        saveTreatment,
        toggleTreatmentActive,
        deleteTreatment,
        saveDesign,
        incrementDesignView,
        deleteDesign,
        addTestimonial,
        toggleTestimonialPublished,
        deleteTestimonial,
        updateUserRole,
        updateSettings,
        resetDemoData,
      }}
    >
      {children}
    </MoudiContext.Provider>
  );
}

export function useMoudi(): MoudiContextValue {
  const ctx = useContext(MoudiContext);
  if (!ctx) {
    throw new Error('useMoudi harus digunakan di dalam MoudiProvider.');
  }
  return ctx;
}
