<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Car;
use App\Models\House;
use App\Models\Setting;

class CustomerBookingController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $bookings = Booking::with('item')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $counts = [
            'all'       => $bookings->count(),
            'pending'   => $bookings->filter(fn ($b) => $b->customerGroup() === 'pending')->count(),
            'upcoming'  => $bookings->filter(fn ($b) => $b->customerGroup() === 'upcoming')->count(),
            'active'    => $bookings->filter(fn ($b) => $b->customerGroup() === 'active')->count(),
            'completed' => $bookings->filter(fn ($b) => $b->customerGroup() === 'completed')->count(),
            'cancelled' => $bookings->filter(fn ($b) => $b->customerGroup() === 'cancelled')->count(),
        ];

        $totalSpent = $bookings->where('status', 'approved')->sum('total_price');

        // The booking we highlight at the top: something the customer currently has,
        // otherwise the next one starting soonest.
        $featured = $bookings->first(fn ($b) => $b->customerGroup() === 'active')
            ?? $bookings->filter(fn ($b) => $b->customerGroup() === 'upcoming')->sortBy('start_date')->first()
            ?? $bookings->first(fn ($b) => $b->customerGroup() === 'pending');

        // "Available right now" suggestions for the customer
        $suggestions = Car::with('bookings')->latest()->take(12)->get()
            ->reject(fn ($i) => $i->isRented())->take(3)
            ->concat(
                House::with('bookings')->latest()->take(12)->get()
                    ->reject(fn ($i) => $i->isRented())->take(3)
            )->values();

        // Items that are not available right now (rented, reserved or switched off by staff)
        $unavailable = Car::with('bookings')->latest()->take(12)->get()
            ->filter(fn ($i) => $i->isRented())->take(3)
            ->concat(
                House::with('bookings')->latest()->take(12)->get()
                    ->filter(fn ($i) => $i->isRented())->take(3)
            )->values();

        $support = [
            'email' => Setting::get('site_email', 'support@renthub.com'),
            'phone' => Setting::get('site_phone', ''),
            'name'  => Setting::get('site_name', 'RentHUB'),
        ];

        return view('customer.dashboard', compact('bookings', 'counts', 'totalSpent', 'featured', 'support', 'suggestions', 'unavailable'));
    }

    /** Printable booking confirmation (approved bookings only) */
    public function confirmation($id)
    {
        $booking = Booking::with(['item', 'user'])->where('user_id', auth()->id())->findOrFail($id);

        if ($booking->status !== 'approved') {
            return redirect()->route('dashboard')->with('error', 'A confirmation is only available once a booking is approved.');
        }

        $support = [
            'email'   => Setting::get('site_email', 'support@renthub.com'),
            'phone'   => Setting::get('site_phone', ''),
            'name'    => Setting::get('site_name', 'RentHUB'),
            'address' => Setting::get('site_address', ''),
        ];

        return view('customer.confirmation', compact('booking', 'support'));
    }

    public function cancel($id)
    {
        // Only the owner can cancel their own booking
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

        if (!$booking->canCancel()) {
            return back()->with('error', 'This booking is already being processed. Please contact support to change it.');
        }

        $booking->update(['status' => 'cancelled']);

        ActivityLog::record('Booking Cancelled', 'Customer cancelled booking ' . $booking->reference());

        return back()->with('success', 'Booking ' . $booking->reference() . ' was cancelled.');
    }
}
