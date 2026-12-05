<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Customer Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services');
Route::get('/layanan/{slug}', [HomeController::class, 'treatmentDetail'])->name('treatments.show');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('catalog');
Route::get('/testimoni', [HomeController::class, 'testimonials'])->name('testimonials');
Route::post('/testimoni', [HomeController::class, 'storeTestimonial'])->middleware('auth')->name('testimonials.store');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

// Booking Routes (Public slot check & status lookup, Authenticated booking actions)
Route::get('/api/slots', [BookingController::class, 'slots'])->name('api.slots');
Route::get('/booking/status/{code?}', [BookingController::class, 'status'])->name('booking.status');

Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/booking/{booking}/payment-proof', [BookingController::class, 'uploadProof'])->name('booking.upload-proof');
    Route::post('/booking/{booking}/reschedule', [BookingController::class, 'requestReschedule'])->name('booking.reschedule');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
});

// Auth & Profile Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profil', [AuthController::class, 'profile'])->middleware('auth')->name('profile');
Route::post('/profil', [AuthController::class, 'updateProfile'])->middleware('auth')->name('profile.update');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/history', [AdminController::class, 'history'])->name('history');
    Route::post('/bookings/{booking}/status', [AdminController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::post('/payments/{payment}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/bookings/{booking}/reschedule', [AdminController::class, 'handleReschedule'])->name('bookings.reschedule');
    Route::post('/bookings/{booking}/pelunasan', [AdminController::class, 'recordPelunasan'])->name('bookings.pelunasan');
    Route::post('/bookings/{booking}/reminder', [AdminController::class, 'markReminderSent'])->name('bookings.reminder');

    Route::get('/schedules', [AdminController::class, 'schedules'])->name('schedules');
    Route::post('/schedules', [AdminController::class, 'updateScheduleSlot'])->name('schedules.update');

    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::post('/services/treatment', [AdminController::class, 'storeTreatment'])->name('services.treatment.store');
    Route::post('/services/treatment/{treatment}/update', [AdminController::class, 'updateTreatment'])->name('services.treatment.update');
    Route::post('/services/treatment/{treatment}/toggle', [AdminController::class, 'toggleTreatment'])->name('services.treatment.toggle');
    Route::post('/services/treatment/{treatment}/delete', [AdminController::class, 'destroyTreatment'])->name('services.treatment.delete');
    Route::post('/services/design', [AdminController::class, 'storeDesign'])->name('services.design.store');
    Route::post('/services/design/{design}/update', [AdminController::class, 'updateDesign'])->name('services.design.update');
    Route::post('/services/design/{design}/toggle', [AdminController::class, 'toggleDesign'])->name('services.design.toggle');
    Route::post('/services/design/{design}/delete', [AdminController::class, 'destroyDesign'])->name('services.design.delete');

    Route::get('/crm', [AdminController::class, 'crm'])->name('crm');
    Route::post('/testimonials/{testimonial}/toggle', [AdminController::class, 'toggleTestimonial'])->name('testimonials.toggle');
    Route::post('/testimonials/{testimonial}/delete', [AdminController::class, 'destroyTestimonial'])->name('testimonials.delete');

    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});
