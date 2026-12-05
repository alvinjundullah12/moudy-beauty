<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\DesignReference;
use App\Models\Payment;
use App\Models\SalonSetting;
use App\Models\ScheduleSlot;
use App\Models\Testimonial;
use App\Models\Treatment;
use App\Models\User;
use App\Support\BookingHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $settings = SalonSetting::first();
        $todayIso = Carbon::now('Asia/Jakarta')->toDateString();
        $todaySlots = BookingHelper::getSlotsForDate($todayIso);
        $totalBookings = Booking::count();
        $pendingVerifications = Booking::where('status', 'verifikasi_admin')->count();
        $pendingReschedules = Booking::where('reschedule_status', 'pending')->count();
        $verifiedRevenue = Payment::where('status', 'verified')->sum('amount');
        $recentBookings = Booking::with(['details', 'payments'])->latest()->take(6)->get();
        $pendingPaymentBookings = Booking::with(['payments', 'details'])
            ->where('status', 'verifikasi_admin')
            ->latest()
            ->get();
        $pendingRescheduleBookings = Booking::with(['details'])
            ->where('reschedule_status', 'pending')
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'settings',
            'todayIso',
            'todaySlots',
            'totalBookings',
            'pendingVerifications',
            'pendingReschedules',
            'verifiedRevenue',
            'recentBookings',
            'pendingPaymentBookings',
            'pendingRescheduleBookings'
        ));
    }

    public function bookings(Request $request)
    {
        $settings = SalonSetting::first();
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));
        $activeStatuses = ['menunggu_dp', 'verifikasi_admin', 'dikonfirmasi'];

        $query = Booking::with(['details', 'payments', 'designReference'])
            ->whereIn('status', $activeStatuses)
            ->latest();

        if ($status !== 'all' && in_array($status, $activeStatuses)) {
            $query->where('status', $status);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $bookings = $query->get();
        return view('admin.bookings', compact('settings', 'bookings', 'status', 'search'));
    }

    public function history(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));
        $historyStatuses = ['selesai', 'dibatalkan', 'ditolak'];

        $query = Booking::with(['details', 'payments', 'designReference'])
            ->whereIn('status', $historyStatuses)
            ->latest();

        if ($status !== 'all' && in_array($status, $historyStatuses)) {
            $query->where('status', $status);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $bookings = $query->get();
        $completedCount = Booking::where('status', 'selesai')->count();
        $cancelledCount = Booking::whereIn('status', ['dibatalkan', 'ditolak'])->count();
        $completedRevenue = Payment::where('status', 'verified')
            ->whereHas('booking', fn ($q) => $q->where('status', 'selesai'))
            ->sum('amount');

        return view('admin.history', compact('bookings', 'status', 'search', 'completedCount', 'cancelledCount', 'completedRevenue'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu_dp,verifikasi_admin,dikonfirmasi,selesai,dibatalkan,ditolak',
        ]);

        $oldStatus = $booking->status;
        $booking->update(['status' => $validated['status']]);

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Update Status Booking',
            'target' => 'Booking #' . $booking->booking_code,
            'summary' => "Status diubah dari {$oldStatus} menjadi {$validated['status']}.",
        ]);

        return back()->with('success', "Status booking #{$booking->booking_code} berhasil diperbarui.");
    }

    public function verifyPayment(Request $request, Payment $payment)
    {
        $action = $request->input('action', 'verify');
        $booking = $payment->booking;

        if ($action === 'verify') {
            $payment->update([
                'status' => 'verified',
                'verified_by' => Auth::user()->name,
                'verified_at' => Carbon::now('Asia/Jakarta')->format('d M Y H:i') . ' WIB',
            ]);
            if ($booking && $booking->status === 'verifikasi_admin') {
                $booking->update(['status' => 'dikonfirmasi']);
            }
            AuditLog::create([
                'actor_name' => Auth::user()->name,
                'action' => 'Verifikasi Pembayaran',
                'target' => 'Booking #' . ($booking?->booking_code ?? $payment->booking_id),
                'summary' => 'Pembayaran ' . strtoupper($payment->payment_type) . ' ' . BookingHelper::formatRupiah($payment->amount) . ' diverifikasi.',
            ]);
            return back()->with('success', 'Pembayaran berhasil diverifikasi & booking dikonfirmasi.');
        }

        $payment->update([
            'status' => 'rejected',
            'rejection_note' => $request->input('rejection_note') ?: 'Bukti transfer tidak valid atau ditolak Admin.',
        ]);
        if ($booking) {
            $booking->update(['status' => 'ditolak']);
            AuditLog::create([
                'actor_name' => Auth::user()->name,
                'action' => 'Tolak Pembayaran',
                'target' => 'Booking #' . $booking->booking_code,
                'summary' => 'Pembayaran ditolak (' . $payment->rejection_note . '). Status booking menjadi Ditolak & slot ' . $booking->slot_time . ' WIB dibuka kembali.',
            ]);
        }
        return back()->with('success', 'Pembayaran ditolak, status booking menjadi Ditolak, dan slot jadwal dibuka kembali.');
    }

    public function handleReschedule(Request $request, Booking $booking)
    {
        $action = $request->input('action', 'approve');
        if ($action === 'approve' && $booking->reschedule_requested_date && $booking->reschedule_requested_slot) {
            $bookingTrack = BookingHelper::getTrackNameFromCategories(
                $booking->details()->with('treatment')->get()->map(fn ($d) => $d->treatment?->category ?? 'nails')->all()
            );
            $slots = BookingHelper::getSlotsForDate($booking->reschedule_requested_date, $booking->id, $bookingTrack);
            $targetSlot = collect($slots)->firstWhere('slot_time', $booking->reschedule_requested_slot);
            if (!$targetSlot || $targetSlot['status'] !== 'available') {
                return back()->withErrors([
                    'reschedule' => "Slot {$booking->reschedule_requested_slot} WIB pada {$booking->reschedule_requested_date} sudah tidak tersedia.",
                ]);
            }

            $booking->update([
                'booking_date' => $booking->reschedule_requested_date,
                'slot_time' => $booking->reschedule_requested_slot,
                'reschedule_status' => 'approved',
            ]);
            AuditLog::create([
                'actor_name' => Auth::user()->name,
                'action' => 'Approve Reschedule',
                'target' => 'Booking #' . $booking->booking_code,
                'summary' => "Jadwal dipindahkan ke {$booking->booking_date} pukul {$booking->slot_time} WIB.",
            ]);
            return back()->with('success', "Reschedule #{$booking->booking_code} disetujui.");
        }

        $booking->update(['reschedule_status' => 'rejected']);
        return back()->with('success', "Permintaan reschedule #{$booking->booking_code} ditolak.");
    }

    public function recordPelunasan(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'method' => 'required|in:tunai,transfer_bank,qris',
            'mark_completed' => 'nullable|boolean',
        ]);

        $paidAmount = (int) $booking->payments()->where('status', 'verified')->sum('amount');
        $remaining = max(0, (int) $booking->total_price - $paidAmount);

        if ($remaining > 0) {
            Payment::create([
                'booking_id' => $booking->id,
                'payment_type' => 'pelunasan',
                'amount' => $remaining,
                'method' => $validated['method'],
                'status' => 'verified',
                'verified_by' => Auth::user()->name,
                'verified_at' => Carbon::now('Asia/Jakarta')->format('d M Y H:i') . ' WIB',
            ]);
        }

        if ($request->boolean('mark_completed', true)) {
            $booking->update(['status' => 'selesai']);
        }

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Catat Pelunasan',
            'target' => 'Booking #' . $booking->booking_code,
            'summary' => 'Pelunasan ' . BookingHelper::formatRupiah($remaining) . ' (' . $validated['method'] . ') dicatat & diverifikasi.',
        ]);

        return back()->with('success', "Pelunasan untuk #{$booking->booking_code} berhasil dicatat.");
    }

    public function markReminderSent(Booking $booking)
    {
        $nowStr = Carbon::now('Asia/Jakarta')->format('d M Y H:i') . ' WIB';
        $booking->update(['reminder_sent_at' => $nowStr]);

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Kirim Pengingat Jadwal',
            'target' => 'Booking #' . $booking->booking_code,
            'summary' => "Pengingat jadwal dikirim ke {$booking->customer_name} ({$nowStr}).",
        ]);

        return back()->with('success', "Status pengingat untuk #{$booking->booking_code} ditandai sudah dikirim.");
    }

    public function schedules(Request $request)
    {
        $todayIso = Carbon::now('Asia/Jakarta')->toDateString();
        $date = $request->query('date', $todayIso);
        $slots = BookingHelper::getSlotsForDate($date);
        $upcomingEvents = ScheduleSlot::where('date', '>=', $todayIso)
            ->orderBy('date')
            ->orderBy('slot_time')
            ->get();

        return view('admin.schedules', compact('date', 'todayIso', 'slots', 'upcomingEvents'));
    }

    public function updateScheduleSlot(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'slot_time' => 'required|in:11:00,13:00,15:00,17:00,19:00',
            'status' => 'required|in:available,blocked',
            'service_type' => 'nullable|in:studio,wedding,nail_tour',
            'block_reason' => 'nullable|string|max:255',
            'event_title' => 'nullable|string|max:255',
            'event_location' => 'nullable|string|max:255',
        ]);

        ScheduleSlot::updateOrCreate(
            ['date' => $validated['date'], 'slot_time' => $validated['slot_time']],
            [
                'status' => $validated['status'],
                'service_type' => $validated['service_type'] ?? 'studio',
                'block_reason' => $validated['status'] === 'blocked' ? ($validated['block_reason'] ?: 'Ditutup oleh Admin') : null,
                'event_title' => $validated['event_title'] ?? null,
                'event_location' => $validated['event_location'] ?? null,
            ]
        );

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => $validated['status'] === 'blocked' ? 'Pemblokiran Slot' : 'Buka/Set Slot',
            'target' => "{$validated['date']} · {$validated['slot_time']} WIB",
            'summary' => $validated['block_reason'] ?? $validated['event_title'] ?? 'Jadwal diperbarui.',
        ]);

        return back()->with('success', "Slot {$validated['slot_time']} WIB pada {$validated['date']} diperbarui.");
    }

    public function services()
    {
        $treatments = Treatment::orderBy('id')->get();
        $designs = DesignReference::orderByDesc('views_count')->get();
        return view('admin.services', compact('treatments', 'designs'));
    }

    public function storeTreatment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'category' => 'required|in:nails,lashes,additional,wedding,nail_tour',
            'badge_label' => 'required|string|max:60',
            'price' => 'required|integer|min:0',
            'duration_minutes' => 'required|integer|min:10',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'image_url' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:4096',
        ]);

        $imageUrl = $validated['image_url'] ?: '/images/treatment-nail-art.jpg';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'treatment-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/treatments'), $filename);
            $imageUrl = '/uploads/treatments/' . $filename;
        }

        Treatment::create([
            'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
            'name' => $validated['name'],
            'category' => $validated['category'],
            'badge_label' => $validated['badge_label'],
            'price' => $validated['price'],
            'duration_minutes' => $validated['duration_minutes'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'ritual_steps' => [
                ['step' => '01 · Konsultasi & Sanitasi', 'detail' => 'Sterilisasi dan konsultasi preferensi pelanggan.'],
                ['step' => '02 · Pengerjaan Presisi', 'detail' => 'Pengerjaan oleh artist bersertifikat Moudi Beauty.'],
            ],
            'inclusions' => ['Alat steril autoclave', 'Garansi kepuasan studio'],
            'image_url' => $imageUrl,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Layanan treatment baru berhasil ditambahkan.');
    }

    public function updateTreatment(Request $request, Treatment $treatment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'category' => 'required|in:nails,lashes,additional,wedding,nail_tour',
            'badge_label' => 'required|string|max:60',
            'price' => 'required|integer|min:0',
            'duration_minutes' => 'required|integer|min:10',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'image_file' => 'nullable|image|max:4096',
        ]);

        $data = [
            'name' => $validated['name'],
            'category' => $validated['category'],
            'badge_label' => $validated['badge_label'],
            'price' => $validated['price'],
            'duration_minutes' => $validated['duration_minutes'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'treatment-' . $treatment->id . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/treatments'), $filename);
            $data['image_url'] = '/uploads/treatments/' . $filename;
        }

        $treatment->update($data);

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Update Layanan',
            'target' => $treatment->name,
            'summary' => 'Detail dan/atau foto layanan diperbarui.',
        ]);

        return back()->with('success', "Layanan \"{$treatment->name}\" berhasil diperbarui.");
    }

    public function toggleTreatment(Treatment $treatment)
    {
        $treatment->update(['is_active' => !$treatment->is_active]);
        return back()->with('success', 'Status layanan diperbarui.');
    }

    public function destroyTreatment(Treatment $treatment)
    {
        $name = $treatment->name;
        $treatment->delete();

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Hapus Layanan',
            'target' => $name,
            'summary' => "Layanan \"{$name}\" dihapus oleh Admin.",
        ]);

        return back()->with('success', "Layanan \"{$name}\" berhasil dihapus.");
    }

    public function storeDesign(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'category' => 'required|in:nails,lashes,wedding,nail_tour',
            'style' => 'required|in:minimalist,glitter,french,flower,marble,custom',
            'description' => 'required|string|max:500',
            'image_url' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:4096',
        ]);

        $imageUrl = $validated['image_url'] ?: '/images/gallery-berry.jpg';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'catalog-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/catalog'), $filename);
            $imageUrl = '/uploads/catalog/' . $filename;
        }

        DesignReference::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'style' => $validated['style'],
            'description' => $validated['description'],
            'image_url' => $imageUrl,
            'views_count' => 1,
            'is_active' => true,
            'uploaded_at' => Carbon::now('Asia/Jakarta')->toDateString(),
        ]);

        return back()->with('success', 'Referensi desain katalog baru berhasil ditambahkan.');
    }

    public function updateDesign(Request $request, DesignReference $design)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'category' => 'required|in:nails,lashes,wedding,nail_tour',
            'style' => 'required|in:minimalist,glitter,french,flower,marble,custom',
            'description' => 'required|string|max:500',
            'image_file' => 'nullable|image|max:4096',
        ]);

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'style' => $validated['style'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'catalog-' . $design->id . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/catalog'), $filename);
            $data['image_url'] = '/uploads/catalog/' . $filename;
        }

        $design->update($data);

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Update Katalog Desain',
            'target' => $design->title,
            'summary' => 'Detail dan/atau foto katalog desain diperbarui.',
        ]);

        return back()->with('success', "Desain \"{$design->title}\" berhasil diperbarui.");
    }

    public function toggleDesign(DesignReference $design)
    {
        $design->update(['is_active' => !$design->is_active]);
        return back()->with('success', 'Status publikasi desain katalog diperbarui.');
    }

    public function destroyDesign(DesignReference $design)
    {
        $title = $design->title;
        $design->delete();

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Hapus Katalog Desain',
            'target' => $title,
            'summary' => "Desain katalog \"{$title}\" dihapus oleh Admin.",
        ]);

        return back()->with('success', "Desain \"{$title}\" berhasil dihapus.");
    }

    public function crm()
    {
        $customers = User::where('role', 'customer')->withCount('bookings')->latest()->get();
        $testimonials = Testimonial::latest()->get();
        return view('admin.crm', compact('customers', 'testimonials'));
    }

    public function toggleTestimonial(Testimonial $testimonial)
    {
        $testimonial->update(['is_published' => !$testimonial->is_published]);
        return back()->with('success', 'Status publikasi testimoni diperbarui.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $customer = $testimonial->customer_name;
        $testimonial->delete();

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Hapus Testimoni',
            'target' => $customer,
            'summary' => "Testimoni dari {$customer} dihapus oleh Admin.",
        ]);

        return back()->with('success', "Testimoni dari {$customer} berhasil dihapus.");
    }

    public function settings()
    {
        $settings = SalonSetting::first();
        $auditLogs = AuditLog::latest()->take(20)->get();
        return view('admin.settings', compact('settings', 'auditLogs'));
    }

    public function updateSettings(Request $request)
    {
        $settings = SalonSetting::first();
        $validated = $request->validate([
            'salon_name' => 'required|string|max:120',
            'slogan' => 'required|string|max:200',
            'whatsapp_number' => 'required|string|max:40',
            'email' => 'required|email|max:120',
            'address' => 'required|string|max:255',
            'bank_name' => 'required|string|max:80',
            'bank_account' => 'required|string|max:80',
            'bank_holder' => 'required|string|max:120',
            'default_dp_amount' => 'required|integer|min:0',
            'late_tolerance_minutes' => 'required|integer|min:0',
            'reminder_template' => 'required|string',
        ]);

        $validated['auto_reminder_enabled'] = $request->boolean('auto_reminder_enabled');
        $settings->update($validated);

        AuditLog::create([
            'actor_name' => Auth::user()->name,
            'action' => 'Update Pengaturan',
            'target' => 'Pengaturan Studio & Pembayaran',
            'summary' => 'Profil studio, rekening DP, dan template pengingat diperbarui.',
        ]);

        return back()->with('success', 'Pengaturan studio berhasil disimpan.');
    }
}
