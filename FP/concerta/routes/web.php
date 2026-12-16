<?php

use App\Http\Controllers\{
    AdminController,
    AuthController,
    BookingController,
    ETicketController,
    HomeController,
    ReportController,
    ValidationController
};
use Illuminate\Support\Facades\Route;

// Public Landing & Concert Detail
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events/{slug}', [HomeController::class, 'show'])->name('events.show');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Payment Webhook
Route::post('/webhooks/payment', [BookingController::class, 'webhook'])->name('webhooks.payment');

// Customer Area (Authenticated)
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{code}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{code}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
    Route::post('/bookings/{code}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/tickets', [ETicketController::class, 'index'])->name('tickets');
    Route::get('/tickets/{code}/pdf', [ETicketController::class, 'downloadPdf'])->name('tickets.pdf');
});

// Ticket Officer / Check-In Validation (Officer, Organizer, Admin)
Route::middleware(['auth', 'role:officer,organizer,admin'])->prefix('officer')->name('officer.')->group(function () {
    Route::get('/checkin', [ValidationController::class, 'index'])->name('checkin');
    Route::post('/checkin/validate', [ValidationController::class, 'validateQr'])->name('checkin.validate');
});

// Admin & Organizer Portal
Route::middleware(['auth', 'role:admin,organizer'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::post('/events', [AdminController::class, 'storeEvent'])->name('events.store');
    Route::post('/events/{event}/tiers', [AdminController::class, 'storeTicketTier'])->name('events.tiers');
    Route::delete('/events/{event}', [AdminController::class, 'deleteEvent'])->name('events.destroy');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/approve', [AdminController::class, 'approveBooking'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [AdminController::class, 'rejectBooking'])->name('bookings.reject');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    });
});
