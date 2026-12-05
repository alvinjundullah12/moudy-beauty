<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\ScheduleSlot;
use Carbon\Carbon;

class BookingHelper
{
    public const DAILY_SLOTS = ['11:00', '13:00', '15:00', '17:00', '19:00'];

    public const TRAVEL_ZONES = [
        'jakarta_timur' => ['label' => 'Jakarta Timur (Ciracas & sekitarnya)', 'fee' => 35000],
        'jakarta_selatan_pusat' => ['label' => 'Jakarta Selatan / Jakarta Pusat', 'fee' => 55000],
        'jakarta_barat_utara' => ['label' => 'Jakarta Barat / Jakarta Utara', 'fee' => 75000],
        'depok_bekasi' => ['label' => 'Depok / Bekasi', 'fee' => 75000],
        'bogor_tangerang' => ['label' => 'Bogor / Tangerang', 'fee' => 100000],
    ];

    public static function getTravelZoneLabel(?string $zone): string
    {
        if (!$zone) {
            return '-';
        }
        return self::TRAVEL_ZONES[$zone]['label'] ?? ucfirst(str_replace('_', ' ', $zone));
    }

    public static function formatRupiah(int|float $amount): string
    {
        $safe = max(0, (int) round($amount));
        return 'Rp ' . number_format($safe, 0, ',', '.');
    }

    public static function formatDateId(?string $dateIso): string
    {
        if (!$dateIso) {
            return '-';
        }
        try {
            $dt = Carbon::parse($dateIso);
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return sprintf('%02d %s %d', $dt->day, $months[$dt->month - 1] ?? '', $dt->year);
        } catch (\Throwable) {
            return $dateIso;
        }
    }

    public static function getCategoryLabel(string $category): string
    {
        return match ($category) {
            'nails' => 'Nails',
            'lashes' => 'Lashes',
            'additional' => 'Additional',
            'wedding' => 'Home Treatment Wedding',
            'nail_tour' => 'Program Nail Tour',
            default => ucfirst($category),
        };
    }

    public static function getStyleLabel(string $style): string
    {
        return match ($style) {
            'minimalist' => 'Minimalist',
            'glitter' => 'Glitter',
            'french' => 'French',
            'flower' => 'Flower',
            'marble' => 'Marble',
            'custom' => 'Custom Art',
            default => ucfirst($style),
        };
    }

    public static function getServiceTypeLabel(string $serviceType): string
    {
        return match ($serviceType) {
            'studio' => 'Studio (Ciracas)',
            'wedding' => 'Home Treatment Wedding',
            'nail_tour' => 'Program Nail Tour',
            default => ucfirst($serviceType),
        };
    }

    public static function getBookingStatusLabel(string $status): string
    {
        return match ($status) {
            'menunggu_dp' => 'Menunggu DP',
            'verifikasi_admin' => 'Verifikasi Admin',
            'dikonfirmasi' => 'Dikonfirmasi',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            'ditolak' => 'Ditolak',
            default => ucfirst($status),
        };
    }

    public static function getBookingStatusBadgeClass(string $status): string
    {
        return match ($status) {
            'menunggu_dp' => 'bg-amber-50 text-amber-800 border-amber-200',
            'verifikasi_admin' => 'bg-sky-50 text-sky-800 border-sky-200',
            'dikonfirmasi' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'selesai' => 'bg-[#FCEBF1] text-[#3B0F1D] border-[#F2D7E0]',
            'dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200',
            'ditolak' => 'bg-rose-100 text-rose-900 border-rose-300',
            default => 'bg-gray-50 text-gray-800 border-gray-200',
        };
    }

    public static function getBookingStepIndex(string $status): int
    {
        return match ($status) {
            'menunggu_dp' => 1,
            'verifikasi_admin' => 2,
            'dikonfirmasi' => 3,
            'selesai' => 4,
            default => 0,
        };
    }

    /**
     * Determine which service tracks (nail, lashes) are required by a list of treatment categories.
     *
     * @param array<int, string> $categories
     * @return array{nail: bool, lashes: bool}
     */
    public static function getTracksForCategories(array $categories): array
    {
        $nail = false;
        $lashes = false;

        foreach ($categories as $cat) {
            if ($cat === 'lashes') {
                $lashes = true;
            } else {
                $nail = true;
            }
        }

        if (!$nail && !$lashes) {
            $nail = true;
        }

        return ['nail' => $nail, 'lashes' => $lashes];
    }

    public static function getTrackNameFromCategories(array $categories): string
    {
        $tracks = self::getTracksForCategories($categories);
        if ($tracks['nail'] && $tracks['lashes']) {
            return 'both';
        }
        return $tracks['lashes'] ? 'lashes' : 'nail';
    }

    /**
     * Returns slot status for a given date combining ScheduleSlot overrides and active Bookings
     * across parallel teams: Nail (1 team + Owner) and Lashes (1 team).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getSlotsForDate(string $date, ?int $excludeBookingId = null, string $track = 'all'): array
    {
        $manualSchedules = ScheduleSlot::where('date', $date)->get()->keyBy('slot_time');
        $activeBookings = Booking::with('details.treatment')
            ->where('booking_date', $date)
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->get()
            ->groupBy('slot_time');

        $nowJakarta = Carbon::now('Asia/Jakarta');
        $isPastDate = $date < $nowJakarta->toDateString();
        $isToday = $date === $nowJakarta->toDateString();

        $result = [];
        foreach (self::DAILY_SLOTS as $slotTime) {
            $manual = $manualSchedules->get($slotTime);
            $slotBookings = $activeBookings->get($slotTime, collect());

            $nailBooking = null;
            $lashesBooking = null;

            foreach ($slotBookings as $bk) {
                $cats = $bk->details->map(fn ($d) => $d->treatment?->category ?? 'nails')->all();
                $tracks = self::getTracksForCategories($cats);
                if ($tracks['nail'] && !$nailBooking) {
                    $nailBooking = $bk;
                }
                if ($tracks['lashes'] && !$lashesBooking) {
                    $lashesBooking = $bk;
                }
            }

            $baseUnavailable = null;
            if ($manual && $manual->status === 'blocked') {
                $baseUnavailable = 'blocked';
            } elseif ($isPastDate) {
                $baseUnavailable = 'passed';
            } elseif ($isToday) {
                $slotMoment = Carbon::parse($date . ' ' . $slotTime, 'Asia/Jakarta');
                if ($slotMoment->lte($nowJakarta)) {
                    $baseUnavailable = 'passed';
                }
            }

            $nailStatus = $nailBooking ? 'booked' : ($baseUnavailable ?? 'available');
            $lashesStatus = $lashesBooking ? 'booked' : ($baseUnavailable ?? 'available');

            if ($track === 'nail') {
                $status = $nailStatus;
            } elseif ($track === 'lashes') {
                $status = $lashesStatus;
            } elseif ($track === 'both') {
                if ($nailStatus === 'booked' || $lashesStatus === 'booked') {
                    $status = 'booked';
                } else {
                    $status = $baseUnavailable ?? 'available';
                }
            } else {
                // 'all': available if at least one team is available
                if ($nailStatus === 'available' || $lashesStatus === 'available') {
                    $status = 'available';
                } elseif ($nailStatus === 'booked' || $lashesStatus === 'booked') {
                    $status = 'booked';
                } else {
                    $status = $baseUnavailable ?? 'available';
                }
            }

            $primaryBooking = $track === 'lashes'
                ? ($lashesBooking ?? $nailBooking)
                : ($nailBooking ?? $lashesBooking);

            $result[] = [
                'date' => $date,
                'slot_time' => $slotTime,
                'service_type' => $manual?->service_type ?? ($primaryBooking?->service_type ?? 'studio'),
                'status' => $status,
                'nail_status' => $nailStatus,
                'lashes_status' => $lashesStatus,
                'nail_booking' => $nailBooking,
                'lashes_booking' => $lashesBooking,
                'event_title' => $manual?->event_title,
                'event_location' => $manual?->event_location,
                'block_reason' => $manual?->block_reason,
                'booking' => $primaryBooking,
            ];
        }

        return $result;
    }

    public static function normalizeWaNumber(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }
        return $digits;
    }

    public static function buildWhatsAppUrl(string $phone, string $message): string
    {
        $wa = self::normalizeWaNumber($phone);
        return 'https://wa.me/' . $wa . '?text=' . rawurlencode($message);
    }
}
