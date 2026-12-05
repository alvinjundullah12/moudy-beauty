import type { Metadata } from 'next';
import { Playfair_Display, Plus_Jakarta_Sans } from 'next/font/google';
import './globals.css';

const playfair = Playfair_Display({
  subsets: ['latin'],
  weight: ['400', '500', '600', '700'],
  variable: '--font-playfair',
  display: 'swap',
});

const jakarta = Plus_Jakarta_Sans({
  subsets: ['latin'],
  weight: ['400', '500', '600', '700'],
  variable: '--font-jakarta',
  display: 'swap',
});

export const metadata: Metadata = {
  title: 'Moudi Beauty — Nail Art & Eyelash Booking Ciracas Jakarta Timur',
  description:
    'Sistem Informasi Booking & Pelayanan Kecantikan Moudi Beauty. Nail Art, Eyelash Extension, Home Treatment Wedding & Nail Tour di Ciracas, Jakarta Timur.',
  openGraph: {
    title: 'Moudi Beauty — Nail It, Lash It, Love It!',
    description:
      'Booking slot real-time perawatan Nail Art, Eyelash Extension, Home Treatment Wedding, dan Program Nail Tour Moudi Beauty Ciracas, Jakarta Timur.',
    type: 'website',
  },
  twitter: {
    card: 'summary_large_image',
    title: 'Moudi Beauty — Nail It, Lash It, Love It!',
    description:
      'Booking slot real-time perawatan Nail Art & Eyelash Extension profesional di Ciracas, Jakarta Timur.',
  },
};

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="id" className={`${playfair.variable} ${jakarta.variable}`}>
      <body
        suppressHydrationWarning
        className="min-h-screen bg-[#FFFBF7] text-[#5A4A4F] antialiased selection:bg-[#FCEBF1] selection:text-[#3B0F1D]"
      >
        {children}
      </body>
    </html>
  );
}
