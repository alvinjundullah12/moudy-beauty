export type UserRole = 'customer' | 'admin';

export type TreatmentCategory = 'nails' | 'lashes' | 'additional' | 'wedding' | 'nail_tour';

export type DesignStyle = 'minimalist' | 'glitter' | 'french' | 'flower' | 'marble' | 'custom';

export type ServiceType = 'studio' | 'wedding' | 'nail_tour';

export type DailySlotTime = '11:00' | '13:00' | '15:00' | '17:00' | '19:00';

export type BookingStatus =
  | 'menunggu_dp'
  | 'verifikasi_admin'
  | 'dikonfirmasi'
  | 'selesai'
  | 'dibatalkan';

export type PaymentMethod = 'transfer_bank' | 'qris' | 'tunai';

export type PaymentStatus = 'pending' | 'verified' | 'rejected';

export interface User {
  id: string;
  name: string;
  email: string;
  phone: string;
  role: UserRole;
  notes?: string;
  createdAt: string;
}

export interface RitualStep {
  step: string;
  detail: string;
}

export interface Treatment {
  id: string;
  slug: string;
  name: string;
  category: TreatmentCategory;
  badgeLabel: string;
  price: number;
  durationMinutes: number;
  shortDescription: string;
  description: string;
  ritualSteps: RitualStep[];
  inclusions: string[];
  imageUrl: string;
  isFeatured: boolean;
  isActive: boolean;
}

export interface DesignReference {
  id: string;
  title: string;
  category: Exclude<TreatmentCategory, 'additional'>;
  style: DesignStyle;
  imageUrl: string;
  description: string;
  viewsCount: number;
  isActive: boolean;
  uploadedAt: string;
}

export interface ScheduleSlot {
  id: string;
  date: string;
  slotTime: DailySlotTime;
  serviceType: ServiceType;
  status: 'available' | 'booked' | 'blocked';
  eventTitle?: string;
  eventLocation?: string;
  blockReason?: string;
  bookingId?: string;
}

export interface BookingDetail {
  treatmentId: string;
  treatmentName: string;
  unitPrice: number;
  quantity: number;
  subtotal: number;
}

export interface Payment {
  id: string;
  bookingId: string;
  paymentType: 'dp' | 'pelunasan';
  amount: number;
  method: PaymentMethod;
  proofUrl?: string;
  proofFileName?: string;
  status: PaymentStatus;
  verifiedBy?: string;
  verifiedAt?: string;
  rejectionNote?: string;
  createdAt: string;
}

export interface Booking {
  id: string;
  bookingCode: string;
  userId?: string;
  customerName: string;
  customerPhone: string;
  serviceType: ServiceType;
  bookingDate: string;
  slotTime: DailySlotTime;
  guestCount: number;
  designReferenceId?: string;
  customDesignPreview?: string;
  eventLocation?: string;
  notes?: string;
  details: BookingDetail[];
  totalPrice: number;
  dpAmount: number;
  status: BookingStatus;
  rescheduleRequestedDate?: string;
  rescheduleRequestedSlot?: DailySlotTime;
  rescheduleReason?: string;
  rescheduleStatus: 'none' | 'pending' | 'approved' | 'rejected';
  reminderChannel: 'whatsapp' | 'email';
  reminderSentAt?: string;
  createdAt: string;
}

export interface Testimonial {
  id: string;
  customerName: string;
  treatmentLabel: string;
  rating: number;
  content: string;
  photoUrl?: string;
  isPublished: boolean;
  createdAt: string;
}

export interface SalonSettings {
  salonName: string;
  slogan: string;
  subSlogan: string;
  aboutStory: string;
  vision: string;
  missions: string[];
  address: string;
  mapsUrl: string;
  whatsappNumber: string;
  email: string;
  weekdayHours: string;
  sundayHours: string;
  instagramHandle: string;
  tiktokHandle: string;
  bankName: string;
  bankAccount: string;
  bankHolder: string;
  defaultDpAmount: number;
  lateToleranceMinutes: number;
  autoReminderEnabled: boolean;
  reminderHoursBefore: number;
  reminderTemplate: string;
}

export interface AuditLog {
  id: string;
  actorName: string;
  action: string;
  target: string;
  summary: string;
  createdAt: string;
}
