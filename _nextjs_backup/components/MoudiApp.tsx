'use client';

import React, { useState } from 'react';
import { AnimatePresence, motion } from 'motion/react';
import { CheckCircle2, AlertCircle, Info, X } from 'lucide-react';
import { useMoudi } from '@/lib/store';
import Navbar, { type CustomerRoute } from './Navbar';
import Footer from './Footer';
import HomeView from './customer/HomeView';
import CatalogView from './customer/CatalogView';
import TreatmentDetailView from './customer/TreatmentDetailView';
import BookingView from './customer/BookingView';
import BookingStatusView from './customer/BookingStatusView';
import TestimonialsView from './customer/TestimonialsView';
import AboutView from './customer/AboutView';
import AuthProfileView from './customer/AuthProfileView';
import AdminShell from './admin/AdminShell';
import type { ServiceType, Treatment } from '@/lib/types';

export default function MoudiApp() {
  const { state, toast, clearToast } = useMoudi();
  const [portal, setPortal] = useState<'customer' | 'admin'>('customer');
  const [route, setRoute] = useState<CustomerRoute>('home');
  const [selectedTreatment, setSelectedTreatment] = useState<Treatment | null>(null);
  const [bookingPreset, setBookingPreset] = useState<{
    treatmentId?: string;
    serviceType?: ServiceType;
    designId?: string;
  }>({});
  const [activeBookingId, setActiveBookingId] = useState<string | undefined>(undefined);

  const navigate = (next: CustomerRoute) => {
    setPortal('customer');
    setRoute(next);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const startBooking = (opts?: {
    treatmentId?: string;
    serviceType?: ServiceType;
    designId?: string;
  }) => {
    setBookingPreset(opts ?? {});
    navigate('booking');
  };

  const openTreatmentDetail = (treatment: Treatment) => {
    setSelectedTreatment(treatment);
    navigate('treatment-detail');
  };

  const openBookingStatus = (bookingId: string) => {
    setActiveBookingId(bookingId);
    navigate('booking-status');
  };

  const openAdmin = () => {
    setPortal('admin');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const currentTreatment =
    selectedTreatment ?? state.treatments.find((t) => t.isActive) ?? state.treatments[0];

  return (
    <>
      {portal === 'admin' ? (
        <AdminShell onExitAdmin={() => navigate('home')} />
      ) : (
        <div className="flex min-h-screen flex-col bg-[#FFFBF7]">
          <Navbar activeRoute={route} onNavigate={navigate} onOpenAdmin={openAdmin} />

          <main className="flex-1">
            <AnimatePresence mode="wait">
              <motion.div
                key={`${route}-${currentTreatment?.id ?? ''}-${activeBookingId ?? ''}`}
                initial={{ opacity: 0, y: 8 }}
                animate={{ opacity: 1, y: 0 }}
                exit={{ opacity: 0, y: -6 }}
                transition={{ duration: 0.22 }}
              >
                {route === 'home' && (
                  <HomeView
                    onNavigate={navigate}
                    onSelectTreatment={openTreatmentDetail}
                    onStartBooking={startBooking}
                  />
                )}

                {route === 'services' && (
                  <CatalogView
                    initialTab="services"
                    onSelectTreatment={openTreatmentDetail}
                    onStartBooking={startBooking}
                  />
                )}

                {route === 'catalog' && (
                  <CatalogView
                    initialTab="designs"
                    onSelectTreatment={openTreatmentDetail}
                    onStartBooking={startBooking}
                  />
                )}

                {route === 'treatment-detail' && currentTreatment && (
                  <TreatmentDetailView
                    treatment={currentTreatment}
                    onBack={() => navigate('services')}
                    onBookTreatment={(opts) => startBooking(opts)}
                  />
                )}

                {route === 'booking' && (
                  <BookingView
                    initialTreatmentId={bookingPreset.treatmentId}
                    initialServiceType={bookingPreset.serviceType}
                    initialDesignId={bookingPreset.designId}
                    onBookingCreated={(booking) => openBookingStatus(booking.id)}
                  />
                )}

                {route === 'booking-status' && (
                  <BookingStatusView
                    initialBookingId={activeBookingId}
                    onNewBooking={() => startBooking()}
                  />
                )}

                {route === 'testimonials' && <TestimonialsView />}

                {route === 'about' && <AboutView onStartBooking={() => startBooking()} />}

                {route === 'auth' && (
                  <AuthProfileView
                    onOpenBookingStatus={openBookingStatus}
                    onStartBooking={() => startBooking()}
                    onOpenAdmin={openAdmin}
                  />
                )}
              </motion.div>
            </AnimatePresence>
          </main>

          <Footer onNavigate={navigate} onOpenAdmin={openAdmin} />
        </div>
      )}

      {/* Global Toast Notification */}
      <AnimatePresence>
        {toast && (
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: 20 }}
            className="fixed bottom-5 right-5 z-50 flex max-w-sm items-center gap-3 rounded-2xl border border-[#F2D7E0] bg-[#3B0F1D] px-4 py-3 text-xs font-medium text-white shadow-2xl"
          >
            {toast.type === 'success' ? (
              <CheckCircle2 className="h-4 w-4 shrink-0 text-emerald-400" />
            ) : toast.type === 'error' ? (
              <AlertCircle className="h-4 w-4 shrink-0 text-rose-400" />
            ) : (
              <Info className="h-4 w-4 shrink-0 text-[#E8A0B8]" />
            )}
            <span className="leading-snug">{toast.message}</span>
            <button
              type="button"
              onClick={clearToast}
              aria-label="Tutup notifikasi"
              className="ml-1 rounded-full p-1 text-white/70 hover:text-white"
            >
              <X className="h-3.5 w-3.5" />
            </button>
          </motion.div>
        )}
      </AnimatePresence>
    </>
  );
}
