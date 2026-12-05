<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\DesignReference;
use App\Models\SalonSetting;
use App\Models\Testimonial;
use App\Models\Treatment;
use App\Support\BookingHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $settings = SalonSetting::first();
        $featuredTreatments = Treatment::where('is_active', true)
            ->where('is_featured', true)
            ->take(4)
            ->get();
        $previewDesigns = DesignReference::where('is_active', true)
            ->take(6)
            ->get();
        $allPublished = Testimonial::where('is_published', true)->get();
        $publishedTestimonials = $allPublished->take(3);
        $avgRating = $allPublished->count() > 0
            ? number_format($allPublished->avg('rating'), 1)
            : '5.0';

        $todayIso = Carbon::now('Asia/Jakarta')->toDateString();
        $todaySlots = BookingHelper::getSlotsForDate($todayIso);

        return view('customer.home', compact(
            'settings',
            'featuredTreatments',
            'previewDesigns',
            'publishedTestimonials',
            'avgRating',
            'todayIso',
            'todaySlots'
        ));
    }

    public function services(Request $request)
    {
        $category = $request->query('category', 'all');
        $query = Treatment::where('is_active', true)->where('category', '!=', 'nail_tour');
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        $treatments = $query->orderBy('id')->get();
        $settings = SalonSetting::first();

        return view('customer.services', compact('treatments', 'category', 'settings'));
    }

    public function treatmentDetail(string $slug)
    {
        $treatment = Treatment::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedTreatments = Treatment::where('is_active', true)
            ->where('id', '!=', $treatment->id)
            ->where('category', $treatment->category)
            ->take(3)
            ->get();
        $settings = SalonSetting::first();

        return view('customer.treatment-detail', compact('treatment', 'relatedTreatments', 'settings'));
    }

    public function catalog(Request $request)
    {
        $category = $request->query('category', 'all');
        $style = $request->query('style', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = DesignReference::where('is_active', true);
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        if ($style !== 'all') {
            $query->where('style', $style);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $designs = $query->orderByDesc('views_count')->get();
        $settings = SalonSetting::first();

        return view('customer.catalog', compact('designs', 'category', 'style', 'search', 'settings'));
    }

    public function testimonials(Request $request)
    {
        $ratingFilter = $request->query('rating', 'all');
        $allPublished = Testimonial::where('is_published', true)->latest()->get();
        $avgRating = $allPublished->count() > 0 ? number_format($allPublished->avg('rating'), 1) : '5.0';

        $query = Testimonial::where('is_published', true)->latest();
        if (in_array($ratingFilter, ['5', '4', '3'])) {
            $query->where('rating', (int) $ratingFilter);
        }
        $testimonials = $query->get();

        $completedBookings = Auth::check()
            ? Booking::with('details')
                ->where('user_id', Auth::id())
                ->where('status', 'selesai')
                ->whereDoesntHave('testimonial')
                ->latest()
                ->get()
            : collect();

        $reviewedCount = Auth::check()
            ? Booking::where('user_id', Auth::id())
                ->where('status', 'selesai')
                ->whereHas('testimonial')
                ->count()
            : 0;

        $settings = SalonSetting::first();

        return view('customer.testimonials', compact('testimonials', 'avgRating', 'ratingFilter', 'completedBookings', 'reviewedCount', 'settings'));
    }

    public function storeTestimonial(Request $request)
    {
        $validated = $request->validate([
            'booking_code' => 'required|string|max:30',
            'customer_name' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:3|max:5',
            'content' => 'required|string|min:10|max:1000',
        ], [
            'booking_code.required' => 'Pilih pesanan selesai Anda terlebih dahulu.',
        ]);

        $cleanCode = ltrim(strtoupper(trim($validated['booking_code'])), '#');
        $booking = Booking::with(['details', 'testimonial'])
            ->where('booking_code', $cleanCode)
            ->where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->first();

        if (!$booking) {
            return back()->withInput()->withErrors([
                'booking_code' => 'Testimoni hanya dapat dikirim untuk pesanan milik akun Anda yang berstatus Selesai.',
            ]);
        }

        if ($booking->testimonial) {
            return back()->withInput()->withErrors([
                'booking_code' => 'Pesanan #' . $booking->booking_code . ' sudah pernah diberi ulasan dan tidak dapat digunakan lagi.',
            ]);
        }

        $treatmentLabel = $booking->details->pluck('treatment_name')->filter()->join(', ');
        if ($treatmentLabel === '') {
            $treatmentLabel = BookingHelper::getServiceTypeLabel($booking->service_type);
        }

        Testimonial::create([
            'booking_id' => $booking->id,
            'customer_name' => trim((string) ($validated['customer_name'] ?? '')) ?: $booking->customer_name,
            'treatment_label' => $treatmentLabel,
            'rating' => $validated['rating'],
            'content' => $validated['content'],
            'is_published' => true,
        ]);

        return redirect()->route('testimonials')->with('success', 'Terima kasih! Testimoni Anda untuk layanan "' . $treatmentLabel . '" telah ditambahkan.');
    }

    public function about()
    {
        $settings = SalonSetting::first();
        return view('customer.about', compact('settings'));
    }

    public function faq()
    {
        $settings = SalonSetting::first();
        return view('customer.faq', compact('settings'));
    }
}
