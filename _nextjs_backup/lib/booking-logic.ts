import type {
  Booking,
  DailySlotTime,
  DesignReference,
  DesignStyle,
  Payment,
  ScheduleSlot,
  ServiceType,
  Treatment,
  TreatmentCategory,
} from './types';

export const DAILY_SLOTS: DailySlotTime[] = ['11:00', '13:00', '15:00', '17:00', '19:00'];

export function formatRupiah(amount: number): string {
  const safe = Math.max(0, Math.round(amount));
  return 'Rp ' + safe.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

export function formatDateId(dateIso: string): string {
  if (!dateIso) return '-';
  const parts = dateIso.split('-').map(Number);
  if (parts.length !== 3 || parts.some(Number.isNaN)) return dateIso;
  const months = [
    'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
    'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
  ];
  const [year, month, day] = parts;
  return `${String(day).padStart(2, '0')} ${months[month - 1] ?? ''} ${year}`;
}

export function getCategoryLabel(category: TreatmentCategory): string {
  switch (category) {
    case 'nails':
      return 'Nails';
    case 'lashes':
      return 'Lashes';
    case 'additional':
      return 'Additional';
    case 'wedding':
      return 'Home Treatment Wedding';
    case 'nail_tour':
      return 'Program Nail Tour';
  }
}

export function getStyleLabel(style: DesignStyle): string {
  switch (style) {
    case 'minimalist':
      return 'Minimalist';
    case 'glitter':
      return 'Glitter';
    case 'french':
      return 'French';
    case 'flower':
      return 'Flower';
    case 'marble':
      return 'Marble';
    case 'custom':
      return 'Custom Art';
  }
}

export function getServiceTypeLabel(serviceType: ServiceType): string {
  switch (serviceType) {
    case 'studio':
      return 'Studio (Ciracas)';
    case 'wedding':
      return 'Home Treatment Wedding';
    case 'nail_tour':
      return 'Program Nail Tour';
  }
}

export function getBookingStatusLabel(status: Booking['status']): string {
  switch (status) {
    case 'menunggu_dp':
      return 'Menunggu DP';
    case 'verifikasi_admin':
      return 'Verifikasi Admin';
    case 'dikonfirmasi':
      return 'Dikonfirmasi';
    case 'selesai':
      return 'Selesai';
    case 'dibatalkan':
      return 'Dibatalkan';
  }
}

export function getBookingStepIndex(status: Booking['status']): number {
  switch (status) {
    case 'menunggu_dp':
      return 1;
    case 'verifikasi_admin':
      return 2;
    case 'dikonfirmasi':
      return 3;
    case 'selesai':
      return 4;
    case 'dibatalkan':
      return 0;
  }
}

export function calculateBookingSummary(
  treatments: Treatment[],
  selectedIds: string[],
  guestCount: number,
  defaultDp: number
): {
  selectedTreatments: Treatment[];
  totalPrice: number;
  totalDuration: number;
  dpAmount: number;
  remainingAmount: number;
} {
  const safeGuests = Math.max(1, Math.min(15, Math.floor(guestCount || 1)));
  const idSet = new Set(selectedIds);
  const selectedTreatments = treatments.filter((t) => t.isActive && idSet.has(t.id));

  const totalPrice = selectedTreatments.reduce((sum, t) => sum + t.price * safeGuests, 0);
  const totalDuration = selectedTreatments.reduce((sum, t) => sum + t.durationMinutes, 0);
  const dpAmount = totalPrice > 0 ? Math.min(totalPrice, defaultDp) : defaultDp;
  const remainingAmount = Math.max(0, totalPrice - dpAmount);

  return {
    selectedTreatments,
    totalPrice,
    totalDuration,
    dpAmount,
    remainingAmount,
  };
}

export function getSlotsForDate(
  date: string,
  schedules: ScheduleSlot[],
  bookings: Booking[],
  excludeBookingId?: string
): ScheduleSlot[] {
  return DAILY_SLOTS.map((slotTime) => {
    const manualSchedule = schedules.find((s) => s.date === date && s.slotTime === slotTime);
    const activeBooking = bookings.find(
      (b) =>
        b.bookingDate === date &&
        b.slotTime === slotTime &&
        b.status !== 'dibatalkan' &&
        b.id !== excludeBookingId
    );

    if (activeBooking) {
      return {
        id: manualSchedule?.id ?? `${date}-${slotTime}`,
        date,
        slotTime,
        serviceType: activeBooking.serviceType,
        status: 'booked',
        eventTitle: manualSchedule?.eventTitle,
        eventLocation: manualSchedule?.eventLocation ?? activeBooking.eventLocation,
        bookingId: activeBooking.id,
      };
    }

    if (manualSchedule) {
      return {
        ...manualSchedule,
        status: manualSchedule.status === 'booked' ? 'available' : manualSchedule.status,
      };
    }

    return {
      id: `${date}-${slotTime}`,
      date,
      slotTime,
      serviceType: 'studio',
      status: 'available',
    };
  });
}

export function isSlotAvailable(
  date: string,
  slotTime: DailySlotTime,
  schedules: ScheduleSlot[],
  bookings: Booking[],
  excludeBookingId?: string
): boolean {
  const slots = getSlotsForDate(date, schedules, bookings, excludeBookingId);
  const slot = slots.find((s) => s.slotTime === slotTime);
  return slot?.status === 'available';
}

export function filterTreatments(
  treatments: Treatment[],
  category: TreatmentCategory | 'all',
  query: string
): Treatment[] {
  const q = query.trim().toLowerCase();
  return treatments.filter((t) => {
    if (!t.isActive) return false;
    if (category !== 'all' && t.category !== category) return false;
    if (q && !t.name.toLowerCase().includes(q) && !t.shortDescription.toLowerCase().includes(q)) {
      return false;
    }
    return true;
  });
}

export function filterDesigns(
  designs: DesignReference[],
  category: TreatmentCategory | 'all',
  style: DesignStyle | 'all',
  query: string
): DesignReference[] {
  const q = query.trim().toLowerCase();
  return designs.filter((d) => {
    if (!d.isActive) return false;
    if (category !== 'all' && category !== 'additional' && d.category !== category) return false;
    if (style !== 'all' && d.style !== style) return false;
    if (q && !d.title.toLowerCase().includes(q) && !d.description.toLowerCase().includes(q)) {
      return false;
    }
    return true;
  });
}

export function buildWhatsappUrl(phone: string, message: string): string {
  let digits = phone.replace(/[^0-9]/g, '');
  if (digits.startsWith('0')) {
    digits = '62' + digits.slice(1);
  }
  return `https://wa.me/${digits}?text=${encodeURIComponent(message)}`;
}

export function computeDashboardMetrics(
  bookings: Booking[],
  payments: Payment[],
  todayIso: string
): {
  todayBookings: number;
  pendingCount: number;
  confirmedCount: number;
  monthlyRevenue: number;
} {
  const monthPrefix = todayIso.slice(0, 7);
  const todayBookings = bookings.filter((b) => b.bookingDate === todayIso && b.status !== 'dibatalkan').length;
  const pendingCount = bookings.filter(
    (b) => b.status === 'menunggu_dp' || b.status === 'verifikasi_admin'
  ).length;
  const confirmedCount = bookings.filter((b) => b.status === 'dikonfirmasi').length;

  const bookingIdsInMonth = new Set(
    bookings
      .filter((b) => b.bookingDate.startsWith(monthPrefix) && b.status !== 'dibatalkan')
      .map((b) => b.id)
  );
  const monthlyRevenue = payments
    .filter((p) => p.status === 'verified' && bookingIdsInMonth.has(p.bookingId))
    .reduce((sum, p) => sum + p.amount, 0);

  return {
    todayBookings,
    pendingCount,
    confirmedCount,
    monthlyRevenue,
  };
}

export function computeAnalyticsReport(
  bookings: Booking[],
  payments: Payment[],
  startDate: string,
  endDate: string
): {
  totalRevenue: number;
  completedCount: number;
  avgPerCustomer: number;
  topTreatments: { name: string; sessions: number; sales: number }[];
  transactions: Booking[];
} {
  const inRange = bookings.filter(
    (b) => b.bookingDate >= startDate && b.bookingDate <= endDate
  );
  const inRangeIds = new Set(inRange.map((b) => b.id));

  const totalRevenue = payments
    .filter((p) => p.status === 'verified' && inRangeIds.has(p.bookingId))
    .reduce((sum, p) => sum + p.amount, 0);

  const completedCount = inRange.filter((b) => b.status === 'selesai').length;
  const activeCount = inRange.filter((b) => b.status !== 'dibatalkan').length;
  const avgPerCustomer = activeCount > 0 ? Math.round(totalRevenue / activeCount) : 0;

  const treatmentMap = new Map<string, { name: string; sessions: number; sales: number }>();
  for (const b of inRange) {
    if (b.status === 'dibatalkan') continue;
    for (const d of b.details) {
      const prev = treatmentMap.get(d.treatmentName) ?? {
        name: d.treatmentName,
        sessions: 0,
        sales: 0,
      };
      prev.sessions += d.quantity;
      prev.sales += d.subtotal;
      treatmentMap.set(d.treatmentName, prev);
    }
  }

  const topTreatments = Array.from(treatmentMap.values())
    .sort((a, b) => b.sessions - a.sessions)
    .slice(0, 5);

  return {
    totalRevenue,
    completedCount,
    avgPerCustomer,
    topTreatments,
    transactions: [...inRange].sort((a, b) => b.bookingDate.localeCompare(a.bookingDate)),
  };
}
