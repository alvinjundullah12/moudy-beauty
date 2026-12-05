<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MoudiRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_customer_and_admin_pages_render_successfully(): void
    {
        $this->seed();

        $customerRoutes = [
            '/',
            '/layanan',
            '/layanan/signature-russian-manicure-gel',
            '/katalog',
            '/booking/status',
            '/booking/status/MB-2601',
            '/testimoni',
            '/tentang-kami',
            '/faq',
            '/login',
            '/daftar',
            '/api/slots',
        ];

        foreach ($customerRoutes as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        // Guest accessing /booking should be redirected to /login
        $this->get('/booking')->assertRedirect(route('login'));

        $customer = User::where('role', 'customer')->first();
        $this->assertNotNull($customer);
        $this->actingAs($customer)->get('/booking')->assertStatus(200);

        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $adminRoutes = [
            '/admin',
            '/admin/bookings',
            '/admin/history',
            '/admin/schedules',
            '/admin/services',
            '/admin/crm',
            '/admin/settings',
        ];

        foreach ($adminRoutes as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }
    }

    public function test_booking_flow_prevents_double_booking_and_past_dates(): void
    {
        $this->seed();

        $customer = User::where('role', 'customer')->firstOrFail();
        $treatment = Treatment::where('is_active', true)->first();
        $futureDate = Carbon::now('Asia/Jakarta')->addDays(5)->toDateString();
        $pastDate = Carbon::now('Asia/Jakarta')->subDay()->toDateString();

        // Guest POST /booking should redirect to /login
        $this->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '11:00',
            'guest_count' => 1,
            'customer_name' => 'Guest',
            'customer_phone' => '081234567890',
            'reminder_channel' => 'whatsapp',
        ])->assertRedirect(route('login'));

        // Past date should fail validation
        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $pastDate,
            'slot_time' => '11:00',
            'guest_count' => 1,
            'customer_name' => 'Test Past',
            'customer_phone' => '081234567890',
            'reminder_channel' => 'whatsapp',
        ])->assertSessionHasErrors('booking_date');

        // Wedding without event_location should fail
        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'wedding',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '11:00',
            'guest_count' => 1,
            'customer_name' => 'Test Wedding',
            'customer_phone' => '081234567890',
            'reminder_channel' => 'whatsapp',
        ])->assertSessionHasErrors(['event_location', 'travel_area']);

        // Wedding with location & travel_area includes travel_fee in total_price
        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'wedding',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '19:00',
            'guest_count' => 1,
            'customer_name' => 'Wedding Fee Test',
            'customer_phone' => '081234567890',
            'event_location' => 'Hotel Gran Mahakam',
            'travel_area' => 'jakarta_selatan_pusat',
            'reminder_channel' => 'whatsapp',
            'agree_tc' => '1',
        ])->assertSessionHasNoErrors();

        $weddingBooking = Booking::where('customer_name', 'Wedding Fee Test')->firstOrFail();
        $this->assertEquals(55000, $weddingBooking->travel_fee);
        $this->assertEquals($treatment->price + 55000, $weddingBooking->total_price);

        // Booking without agreeing to T&C should fail
        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '13:00',
            'guest_count' => 1,
            'customer_name' => 'No TC',
            'customer_phone' => '081299887766',
            'reminder_channel' => 'whatsapp',
        ])->assertSessionHasErrors('agree_tc');

        // Valid booking succeeds
        $response = $this->actingAs($customer)->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '13:00',
            'guest_count' => 2,
            'customer_name' => 'Siti Aminah',
            'customer_phone' => '081299887766',
            'reminder_channel' => 'whatsapp',
            'agree_tc' => '1',
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();

        $booking = Booking::where('customer_name', 'Siti Aminah')->first();
        $this->assertNotNull($booking);
        $this->assertEquals($customer->id, $booking->user_id);
        $this->assertEquals($treatment->price * 2, $booking->total_price);
        $response->assertRedirect(route('booking.status', ['code' => $booking->booking_code]));

        // Duplicate Nail slot on same date should be rejected
        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '13:00',
            'guest_count' => 1,
            'customer_name' => 'Other Customer',
            'customer_phone' => '081211223344',
            'reminder_channel' => 'whatsapp',
            'agree_tc' => '1',
        ])->assertSessionHasErrors('slot_time');

        // Lashes on the SAME date & 13:00 slot should SUCCEED because Lashes has its own team
        $lashesTreatment = Treatment::where('category', 'lashes')->where('is_active', true)->first();
        if ($lashesTreatment) {
            $this->actingAs($customer)->post('/booking', [
                'service_type' => 'studio',
                'treatment_ids' => [$lashesTreatment->id],
                'booking_date' => $futureDate,
                'slot_time' => '13:00',
                'guest_count' => 1,
                'customer_name' => 'Lashes Parallel',
                'customer_phone' => '081211223355',
                'reminder_channel' => 'whatsapp',
                'agree_tc' => '1',
            ])->assertSessionHasNoErrors();
        }

        // Cancel booking frees the slot
        $this->actingAs($customer)->post(route('booking.cancel', $booking))->assertRedirect();
        $this->assertEquals('dibatalkan', $booking->fresh()->status);

        // Now the slot can be booked again
        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '13:00',
            'guest_count' => 1,
            'customer_name' => 'Rebooked Customer',
            'customer_phone' => '081211223344',
            'reminder_channel' => 'whatsapp',
            'agree_tc' => '1',
        ])->assertSessionHasNoErrors();
    }

    public function test_admin_can_verify_dp_and_record_pelunasan(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $customer = User::where('role', 'customer')->firstOrFail();
        $treatment = Treatment::where('is_active', true)->first();
        $futureDate = Carbon::now('Asia/Jakarta')->addDays(6)->toDateString();

        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '15:00',
            'guest_count' => 1,
            'customer_name' => 'Dewi Lestari',
            'customer_phone' => '081355667788',
            'reminder_channel' => 'whatsapp',
            'agree_tc' => '1',
        ]);

        $booking = Booking::where('customer_name', 'Dewi Lestari')->firstOrFail();

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'dp',
            'amount' => $booking->dp_amount,
            'method' => 'transfer_bank',
            'status' => 'pending',
        ]);
        $booking->update(['status' => 'verifikasi_admin']);

        $this->actingAs($admin)->post(route('admin.payments.verify', $payment), [
            'action' => 'verify',
        ])->assertRedirect();

        $this->assertEquals('dikonfirmasi', $booking->fresh()->status);

        // Record pelunasan & mark completed
        $this->actingAs($admin)->post(route('admin.bookings.pelunasan', $booking), [
            'method' => 'qris',
            'mark_completed' => 1,
        ])->assertRedirect();

        $this->assertEquals('selesai', $booking->fresh()->status);
        $this->assertEquals($booking->total_price, $booking->payments()->where('status', 'verified')->sum('amount'));

        // Mark reminder sent
        $this->actingAs($admin)->post(route('admin.bookings.reminder', $booking))->assertRedirect();
        $this->assertNotNull($booking->fresh()->reminder_sent_at);

        // Rejecting a payment on slot 17:00 should cancel booking and reopen slot 17:00
        $this->actingAs($customer)->post('/booking', [
            'service_type' => 'studio',
            'treatment_ids' => [$treatment->id],
            'booking_date' => $futureDate,
            'slot_time' => '17:00',
            'guest_count' => 1,
            'customer_name' => 'Rina Rejected',
            'customer_phone' => '081399001122',
            'reminder_channel' => 'whatsapp',
            'agree_tc' => '1',
        ])->assertSessionHasNoErrors();

        $rejectedBooking = Booking::where('customer_name', 'Rina Rejected')->firstOrFail();
        $rejectedPayment = Payment::create([
            'booking_id' => $rejectedBooking->id,
            'payment_type' => 'dp',
            'amount' => $rejectedBooking->dp_amount,
            'method' => 'transfer_bank',
            'status' => 'pending',
        ]);
        $rejectedBooking->update(['status' => 'verifikasi_admin']);

        $this->actingAs($admin)->post(route('admin.payments.verify', $rejectedPayment), [
            'action' => 'reject',
            'rejection_note' => 'Nominal tidak sesuai',
        ])->assertRedirect();

        $this->assertEquals('ditolak', $rejectedBooking->fresh()->status);

        $slotsResp = $this->getJson('/api/slots?date=' . $futureDate)->assertStatus(200);
        $slot17 = collect($slotsResp->json('slots'))->firstWhere('slot_time', '17:00');
        $this->assertEquals('available', $slot17['status']);

        // Admin can edit and delete treatment
        $this->actingAs($admin)->post(route('admin.services.treatment.update', $treatment), [
            'name' => $treatment->name . ' Updated',
            'category' => $treatment->category,
            'badge_label' => 'Best Seller',
            'price' => 175000,
            'duration_minutes' => 80,
            'short_description' => $treatment->short_description,
            'description' => $treatment->description,
            'is_featured' => 1,
        ])->assertRedirect();
        $this->assertEquals(175000, $treatment->fresh()->price);

        $this->actingAs($admin)->post(route('admin.services.treatment.delete', $treatment))->assertRedirect();
        $this->assertNull(Treatment::find($treatment->id));

        // Testimonial requires logged-in customer with a completed ('selesai') booking, and 1 booking can only be rated once
        auth()->logout();
        $this->post('/testimoni', [
            'booking_code' => $booking->booking_code,
            'customer_name' => 'Guest',
            'rating' => 5,
            'content' => 'Pelayanan sangat bagus dan rapi sekali.',
        ])->assertRedirect(route('login'));

        $this->actingAs($customer)->post('/testimoni', [
            'booking_code' => 'MB-INVALID',
            'customer_name' => 'Test',
            'rating' => 5,
            'content' => 'Pelayanan sangat bagus dan rapi sekali.',
        ])->assertSessionHasErrors('booking_code');

        $this->actingAs($customer)->post('/testimoni', [
            'booking_code' => $booking->booking_code,
            'customer_name' => 'Dewi Lestari',
            'rating' => 5,
            'content' => 'Hasil nail art rapi banget dan studio nyaman!',
        ])->assertSessionHasNoErrors();

        // Same booking cannot be used to rate a second time
        $this->actingAs($customer)->post('/testimoni', [
            'booking_code' => $booking->booking_code,
            'customer_name' => 'Dewi Lestari',
            'rating' => 5,
            'content' => 'Mencoba rating ulang untuk pesanan yang sama.',
        ])->assertSessionHasErrors('booking_code');

        $this->get('/testimoni?rating=5')->assertStatus(200)->assertSee('Hasil nail art rapi banget');

        // Admin can delete a testimonial
        $createdTestimonial = \App\Models\Testimonial::where('booking_id', $booking->id)->firstOrFail();
        $this->actingAs($admin)->post(route('admin.testimonials.delete', $createdTestimonial))->assertRedirect();
        $this->assertNull(\App\Models\Testimonial::find($createdTestimonial->id));
    }
}
