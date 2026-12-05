<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\DesignReference;
use App\Models\Payment;
use App\Models\SalonSetting;
use App\Models\ScheduleSlot;
use App\Models\Treatment;
use App\Support\BookingHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $settings = SalonSetting::first();
        $treatments = Treatment::where('is_active', true)->where('category', '!=', 'nail_tour')->orderBy('id')->get();
        $designs = DesignReference::where('is_active', true)->orderByDesc('views_count')->get();

        $todayIso = Carbon::now('Asia/Jakarta')->toDateString();
        $selectedDate = $request->query('date', $todayIso);
        if ($selectedDate < $todayIso) {
            $selectedDate = $todayIso;
        }
        $slots = BookingHelper::getSlotsForDate($selectedDate);

        $preselectedTreatment = $request->query('treatment');
        $preselectedServiceType = $request->query('service_type', 'studio');
        $preselectedDesign = $request->query('design');
        $preselectedSlot = $request->query('slot');

        return view('customer.booking', compact(
            'settings',
            'treatments',
            'designs',
            'todayIso',
            'selectedDate',
            'slots',
            'preselectedTreatment',
            'preselectedServiceType',
            'preselectedDesign',
            'preselectedSlot'
        ));
    }

    public function slots(Request $request)
    {
        $date = $request->query('date', Carbon::now('Asia/Jakarta')->toDateString());
        $excludeId = $request->query('exclude_booking') ? (int) $request->query('exclude_booking') : null;
        $track = $request->query('track', 'all');
        if (!in_array($track, ['all', 'nail', 'lashes', 'both'])) {
            $track = 'all';
        }
        $slots = BookingHelper::getSlotsForDate($date, $excludeId, $track);

        return response()->json([
            'date' => $date,
            'date_label' => BookingHelper::formatDateId($date),
            'track' => $track,
            'slots' => array_map(fn ($s) => [
                'slot_time' => $s['slot_time'],
                'status' => $s['status'],
                'nail_status' => $s['nail_status'],
                'lashes_status' => $s['lashes_status'],
                'service_type' => $s['service_type'],
                'event_title' => $s['event_title'],
                'event_location' => $s['event_location'],
                'block_reason' => $s['block_reason'],
            ], $slots),
        ]);
    }

    public function store(Request $request)
    {
        $todayIso = Carbon::now('Asia/Jakarta')->toDateString();

        $validated = $request->validate([
            'service_type' => 'required|in:studio,wedding',
            'treatment_ids' => 'required|array|min:1',
            'treatment_ids.*' => 'exists:treatments,id',
            'booking_date' => 'required|date|after_or_equal:' . $todayIso,
            'slot_time' => 'required|in:11:00,13:00,15:00,17:00,19:00',
            'guest_count' => 'required|integer|min:1|max:15',
            'design_reference_id' => 'nullable|exists:design_references,id',
            'custom_design_file' => 'nullable|image|max:4096',
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|min:8|max:30',
            'event_location' => 'required_if:service_type,wedding,nail_tour|nullable|string|max:255',
            'travel_area' => 'required_if:service_type,wedding,nail_tour|nullable|in:' . implode(',', array_keys(BookingHelper::TRAVEL_ZONES)),
            'notes' => 'nullable|string|max:1000',
            'reminder_channel' => 'required|in:whatsapp,email',
            'agree_tc' => 'accepted',
        ], [
            'treatment_ids.required' => 'Pilih minimal 1 layanan treatment.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'slot_time.required' => 'Pilih salah satu slot jam WIB yang tersedia.',
            'event_location.required_if' => 'Lokasi acara / alamat pelanggan wajib diisi untuk layanan Home Treatment / Nail Tour.',
            'travel_area.required_if' => 'Pilih wilayah tujuan untuk menghitung biaya perjalanan.',
            'customer_phone.min' => 'Nomor WhatsApp minimal 8 digit.',
            'agree_tc.accepted' => 'Anda wajib menyetujui T&C / Rules Moudi Beauty sebelum membuat booking.',
        ]);

        $settings = SalonSetting::first();
        $defaultDp = $settings?->default_dp_amount ?? 25000;
        $selectedTreatments = Treatment::whereIn('id', $validated['treatment_ids'])->where('is_active', true)->get();

        if ($selectedTreatments->isEmpty()) {
            return back()->withInput()->withErrors([
                'treatment_ids' => 'Pilih minimal 1 layanan treatment yang aktif.',
            ]);
        }

        $requiredTrack = BookingHelper::getTrackNameFromCategories($selectedTreatments->pluck('category')->all());

        // Pre-check slot availability for the required team track (Nail & Owner / Lashes)
        $slots = BookingHelper::getSlotsForDate($validated['booking_date'], null, $requiredTrack);
        $targetSlot = collect($slots)->firstWhere('slot_time', $validated['slot_time']);
        if (!$targetSlot || $targetSlot['status'] !== 'available') {
            $teamLabel = $requiredTrack === 'lashes' ? 'Tim Eyelash' : ($requiredTrack === 'both' ? 'Tim Nail & Eyelash' : 'Tim Nail');
            $reason = ($targetSlot['status'] ?? '') === 'passed'
                ? 'Maaf, slot jam ' . $validated['slot_time'] . ' WIB hari ini sudah terlewat. Silakan pilih slot berikutnya atau tanggal lain.'
                : 'Maaf, slot jam ' . $validated['slot_time'] . ' WIB untuk ' . $teamLabel . ' pada tanggal tersebut sudah terisi atau diblokir.';
            return back()->withInput()->withErrors(['slot_time' => $reason]);
        }

        $guestCount = (int) $validated['guest_count'];
        $isHomeService = in_array($validated['service_type'], ['wedding', 'nail_tour']);
        $travelArea = $isHomeService ? ($validated['travel_area'] ?? null) : null;
        $travelFee = $isHomeService && $travelArea ? (BookingHelper::TRAVEL_ZONES[$travelArea]['fee'] ?? 0) : 0;

        $treatmentsTotal = $selectedTreatments->sum(fn ($t) => $t->price * $guestCount);
        $totalPrice = $treatmentsTotal + $travelFee;
        $dpAmount = $totalPrice > 0 ? min($totalPrice, $defaultDp) : $defaultDp;

        $customDesignPath = null;
        if ($request->hasFile('custom_design_file')) {
            $file = $request->file('custom_design_file');
            $filename = 'design-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/designs'), $filename);
            $customDesignPath = '/uploads/designs/' . $filename;
        }

        $booking = DB::transaction(function () use ($validated, $guestCount, $totalPrice, $dpAmount, $customDesignPath, $selectedTreatments, $requiredTrack, $travelArea, $travelFee) {
            // Re-verify inside transaction with row lock for the required team track
            $existingOnSlot = Booking::with('details.treatment')
                ->where('booking_date', $validated['booking_date'])
                ->where('slot_time', $validated['slot_time'])
                ->whereNotIn('status', ['dibatalkan', 'ditolak'])
                ->lockForUpdate()
                ->get();

            $conflict = false;
            foreach ($existingOnSlot as $ex) {
                $exTrack = BookingHelper::getTracksForCategories(
                    $ex->details->map(fn ($d) => $d->treatment?->category ?? 'nails')->all()
                );
                if (($requiredTrack === 'nail' || $requiredTrack === 'both') && $exTrack['nail']) {
                    $conflict = true;
                }
                if (($requiredTrack === 'lashes' || $requiredTrack === 'both') && $exTrack['lashes']) {
                    $conflict = true;
                }
            }

            $isBlocked = ScheduleSlot::where('date', $validated['booking_date'])
                ->where('slot_time', $validated['slot_time'])
                ->where('status', 'blocked')
                ->exists();

            if ($conflict || $isBlocked) {
                return null;
            }

            $nextNumber = 2601 + Booking::count();
            $bookingCode = 'MB-' . $nextNumber;
            while (Booking::where('booking_code', $bookingCode)->exists()) {
                $nextNumber++;
                $bookingCode = 'MB-' . $nextNumber;
            }

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'service_type' => $validated['service_type'],
                'booking_date' => $validated['booking_date'],
                'slot_time' => $validated['slot_time'],
                'guest_count' => $guestCount,
                'design_reference_id' => ($validated['design_reference_id'] ?? null) ?: null,
                'custom_design_preview' => $customDesignPath,
                'event_location' => $validated['service_type'] === 'studio' ? null : (($validated['event_location'] ?? null) ?: null),
                'travel_area' => $travelArea,
                'travel_fee' => $travelFee,
                'notes' => ($validated['notes'] ?? null) ?: null,
                'total_price' => $totalPrice,
                'dp_amount' => $dpAmount,
                'status' => 'menunggu_dp',
                'reschedule_status' => 'none',
                'reminder_channel' => $validated['reminder_channel'],
            ]);

            foreach ($selectedTreatments as $trt) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'treatment_id' => $trt->id,
                    'treatment_name' => $trt->name,
                    'unit_price' => $trt->price,
                    'quantity' => $guestCount,
                    'subtotal' => $trt->price * $guestCount,
                ]);
            }

            return $booking;
        });

        if (!$booking) {
            return back()->withInput()->withErrors([
                'slot_time' => 'Maaf, slot tersebut baru saja dipesan pelanggan lain. Silakan pilih slot yang masih tersedia.',
            ]);
        }

        return redirect()->route('booking.status', ['code' => $booking->booking_code])
            ->with('success', 'Booking #' . $booking->booking_code . ' berhasil dibuat! Silakan unggah bukti transfer DP untuk mengunci slot.');
    }

    public function status(Request $request, ?string $code = null)
    {
        $settings = SalonSetting::first();
        $searchCode = trim((string) ($code ?? $request->query('code', '')));
        $booking = null;

        if ($searchCode !== '') {
            $cleanCode = ltrim(strtoupper($searchCode), '#');
            $digitsOnly = preg_replace('/\D+/', '', $searchCode) ?? '';

            $booking = Booking::with(['details', 'payments', 'designReference'])
                ->where('booking_code', $cleanCode)
                ->when(strlen($digitsOnly) >= 8, function ($q) use ($searchCode, $digitsOnly) {
                    $q->orWhere('customer_phone', $searchCode)
                      ->orWhereRaw("REPLACE(REPLACE(REPLACE(customer_phone, '-', ''), ' ', ''), '+', '') LIKE ?", ["%{$digitsOnly}%"]);
                })
                ->latest()
                ->first();
        }

        $recentBookings = Auth::check()
            ? Booking::with('details')->where('user_id', Auth::id())->latest()->take(5)->get()
            : collect();

        $todayIso = Carbon::now('Asia/Jakarta')->toDateString();
        $rescheduleSlots = $booking
            ? BookingHelper::getSlotsForDate($todayIso, $booking->id)
            : BookingHelper::getSlotsForDate($todayIso);

        return view('customer.booking-status', compact('settings', 'searchCode', 'booking', 'recentBookings', 'todayIso', 'rescheduleSlots'));
    }

    public function uploadProof(Request $request, Booking $booking)
    {
        if ($booking->user_id && $booking->user_id !== Auth::id() && !Auth::user()?->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
        }

        $validated = $request->validate([
            'method' => 'required|in:transfer_bank,qris,tunai',
            'proof_file' => 'required|image|max:4096',
        ]);

        $file = $request->file('proof_file');
        $filename = 'dp-' . $booking->booking_code . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/payments'), $filename);

        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'dp',
            'amount' => $booking->dp_amount,
            'method' => $validated['method'],
            'proof_url' => '/uploads/payments/' . $filename,
            'proof_file_name' => $file->getClientOriginalName(),
            'status' => 'pending',
        ]);

        $booking->update(['status' => 'verifikasi_admin']);

        return redirect()->route('booking.status', ['code' => $booking->booking_code])
            ->with('success', 'Bukti pembayaran DP berhasil diunggah! Admin kami akan segera memverifikasi.');
    }

    public function requestReschedule(Request $request, Booking $booking)
    {
        if ($booking->user_id && $booking->user_id !== Auth::id() && !Auth::user()?->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
        }

        $todayIso = Carbon::now('Asia/Jakarta')->toDateString();

        // T&C: Maksimal reschedule H-1 dan hanya 1x reschedule
        if ($booking->reschedule_status !== 'none') {
            return back()->withErrors([
                'reschedule_requested_date' => 'Pengajuan reschedule hanya diperbolehkan maksimal 1x per reservasi.',
            ]);
        }

        if ($booking->booking_date <= $todayIso) {
            return back()->withErrors([
                'reschedule_requested_date' => 'Batas pengajuan reschedule adalah maksimal H-1 sebelum tanggal appointment.',
            ]);
        }

        $validated = $request->validate([
            'reschedule_requested_date' => 'required|date|after_or_equal:' . $todayIso,
            'reschedule_requested_slot' => 'required|in:11:00,13:00,15:00,17:00,19:00',
            'reschedule_reason' => 'required|string|min:5|max:500',
        ], [
            'reschedule_requested_date.after_or_equal' => 'Tanggal reschedule tidak boleh di masa lalu.',
        ]);

        $bookingTrack = BookingHelper::getTrackNameFromCategories(
            $booking->details()->with('treatment')->get()->map(fn ($d) => $d->treatment?->category ?? 'nails')->all()
        );
        $slots = BookingHelper::getSlotsForDate($validated['reschedule_requested_date'], $booking->id, $bookingTrack);
        $targetSlot = collect($slots)->firstWhere('slot_time', $validated['reschedule_requested_slot']);
        if (!$targetSlot || $targetSlot['status'] !== 'available') {
            return back()->withErrors([
                'reschedule_requested_slot' => 'Maaf, slot ' . $validated['reschedule_requested_slot'] . ' WIB pada tanggal tersebut tidak tersedia.',
            ]);
        }

        $booking->update([
            'reschedule_requested_date' => $validated['reschedule_requested_date'],
            'reschedule_requested_slot' => $validated['reschedule_requested_slot'],
            'reschedule_reason' => $validated['reschedule_reason'],
            'reschedule_status' => 'pending',
        ]);

        return redirect()->route('booking.status', ['code' => $booking->booking_code])
            ->with('success', 'Permintaan reschedule berhasil dikirim dan sedang menunggu persetujuan Admin.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->user_id && $booking->user_id !== Auth::id() && !Auth::user()?->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
        }

        if (!in_array($booking->status, ['menunggu_dp', 'verifikasi_admin'])) {
            return back()->withErrors(['cancel' => 'Booking yang sudah dikonfirmasi atau selesai tidak dapat dibatalkan mandiri. Silakan hubungi WhatsApp admin.']);
        }

        $booking->update(['status' => 'dibatalkan']);

        return redirect()->route('booking.status', ['code' => $booking->booking_code])
            ->with('success', 'Booking #' . $booking->booking_code . ' telah dibatalkan dan slot kembali dibuka.');
    }
}
