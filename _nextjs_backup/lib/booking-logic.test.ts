import test from 'node:test';
import assert from 'node:assert/strict';
import {
  calculateBookingSummary,
  computeAnalyticsReport,
  computeDashboardMetrics,
  filterDesigns,
  filterTreatments,
  formatRupiah,
  getSlotsForDate,
  isSlotAvailable,
} from './booking-logic';
import type { Booking, DesignReference, Payment, ScheduleSlot, Treatment } from './types';

const sampleTreatments: Treatment[] = [
  {
    id: 't1',
    slug: 'manicure',
    name: 'Russian Classic Manicure',
    category: 'nails',
    badgeLabel: 'Classic',
    price: 65000,
    durationMinutes: 60,
    shortDescription: 'Perawatan kuku',
    description: 'Detail manicure',
    ritualSteps: [],
    inclusions: [],
    imageUrl: '/images/treatment-nail-art.jpg',
    isFeatured: true,
    isActive: true,
  },
  {
    id: 't2',
    slug: 'lashes',
    name: 'Natural Eyelash Extension',
    category: 'lashes',
    badgeLabel: 'Favorit',
    price: 150000,
    durationMinutes: 90,
    shortDescription: 'Bulu mata natural',
    description: 'Detail eyelash',
    ritualSteps: [],
    inclusions: [],
    imageUrl: '/images/treatment-eyelash.jpg',
    isFeatured: true,
    isActive: true,
  },
];

test('formatRupiah formats Indonesian currency cleanly', () => {
  assert.equal(formatRupiah(50000), 'Rp 50.000');
  assert.equal(formatRupiah(132300), 'Rp 132.300');
  assert.equal(formatRupiah(0), 'Rp 0');
});

test('calculateBookingSummary computes multi-treatment totals, guests, and DP correctly', () => {
  const result = calculateBookingSummary(sampleTreatments, ['t1', 't2'], 2, 50000);
  assert.equal(result.selectedTreatments.length, 2);
  assert.equal(result.totalPrice, 430000);
  assert.equal(result.totalDuration, 150);
  assert.equal(result.dpAmount, 50000);
  assert.equal(result.remainingAmount, 380000);
});

test('anti double-booking locks active booking slots and respects blocked slots', () => {
  const bookings: Booking[] = [
    {
      id: 'b1',
      bookingCode: 'MB-2026001',
      customerName: 'Aisyah',
      customerPhone: '081311223344',
      serviceType: 'studio',
      bookingDate: '2026-12-02',
      slotTime: '11:00',
      guestCount: 1,
      details: [],
      totalPrice: 65000,
      dpAmount: 50000,
      status: 'dikonfirmasi',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: '2026-12-01T08:00:00Z',
    },
    {
      id: 'b2',
      bookingCode: 'MB-2026002',
      customerName: 'Lina',
      customerPhone: '081399887766',
      serviceType: 'studio',
      bookingDate: '2026-12-02',
      slotTime: '13:00',
      guestCount: 1,
      details: [],
      totalPrice: 65000,
      dpAmount: 50000,
      status: 'dibatalkan',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: '2026-12-01T08:00:00Z',
    },
  ];

  const schedules: ScheduleSlot[] = [
    {
      id: 's1',
      date: '2026-12-02',
      slotTime: '19:00',
      serviceType: 'studio',
      status: 'blocked',
      blockReason: 'Libur',
    },
  ];

  const slots = getSlotsForDate('2026-12-02', schedules, bookings);
  assert.equal(slots.length, 5);
  assert.equal(isSlotAvailable('2026-12-02', '11:00', schedules, bookings), false);
  assert.equal(isSlotAvailable('2026-12-02', '13:00', schedules, bookings), true);
  assert.equal(isSlotAvailable('2026-12-02', '19:00', schedules, bookings), false);
  assert.equal(isSlotAvailable('2026-12-02', '15:00', schedules, bookings), true);
});

test('catalog filtering filters treatments and designs accurately', () => {
  assert.equal(filterTreatments(sampleTreatments, 'lashes', '').length, 1);
  assert.equal(filterTreatments(sampleTreatments, 'all', 'manicure').length, 1);

  const designs: DesignReference[] = [
    {
      id: 'd1',
      title: 'Ivory Gold Marble',
      category: 'wedding',
      style: 'marble',
      imageUrl: '/images/treatment-wedding.jpg',
      description: 'Bridal marble',
      viewsCount: 200,
      isActive: true,
      uploadedAt: '2026-11-20',
    },
  ];
  assert.equal(filterDesigns(designs, 'wedding', 'marble', '').length, 1);
  assert.equal(filterDesigns(designs, 'wedding', 'french', '').length, 0);
});

test('dashboard metrics and analytics report aggregate verified revenue properly', () => {
  const bookings: Booking[] = [
    {
      id: 'b1',
      bookingCode: 'MB-2026001',
      customerName: 'Aisyah',
      customerPhone: '081311223344',
      serviceType: 'studio',
      bookingDate: '2026-12-01',
      slotTime: '11:00',
      guestCount: 1,
      details: [
        { treatmentId: 't1', treatmentName: 'Russian Classic Manicure', unitPrice: 65000, quantity: 1, subtotal: 65000 },
      ],
      totalPrice: 65000,
      dpAmount: 50000,
      status: 'selesai',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: '2026-12-01T08:00:00Z',
    },
  ];
  const payments: Payment[] = [
    { id: 'p1', bookingId: 'b1', paymentType: 'dp', amount: 50000, method: 'transfer_bank', status: 'verified', createdAt: '2026-12-01T08:00:00Z' },
    { id: 'p2', bookingId: 'b1', paymentType: 'pelunasan', amount: 15000, method: 'qris', status: 'verified', createdAt: '2026-12-01T12:00:00Z' },
  ];

  const metrics = computeDashboardMetrics(bookings, payments, '2026-12-01');
  assert.equal(metrics.todayBookings, 1);
  assert.equal(metrics.monthlyRevenue, 65000);

  const report = computeAnalyticsReport(bookings, payments, '2026-12-01', '2026-12-31');
  assert.equal(report.totalRevenue, 65000);
  assert.equal(report.completedCount, 1);
  assert.equal(report.topTreatments[0]?.name, 'Russian Classic Manicure');
});
