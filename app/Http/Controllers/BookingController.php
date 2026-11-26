<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Car;
use App\Models\House;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function findItem($type, $id)
    {
        abort_unless(in_array($type, ['car', 'house'], true), 404);

        return $type === 'car'
            ? Car::with('bookings')->findOrFail($id)
            : House::with('bookings')->findOrFail($id);
    }

    /**
     * Customers must have a contact number and address on file before booking,
     * so the manager can reach them. Returns a redirect when something is missing.
     */
    private function requireCompleteProfile(string $returnTo)
    {
        if (auth()->user()->hasCompleteProfile()) {
            return null;
        }

        session(['after_profile' => $returnTo]);

        return redirect()->route('profile.edit')
            ->with('warning', 'Please add your contact number and address before booking, so the manager can reach you about your rental.');
    }

    public function create($type, $id)
    {
        $item = $this->findItem($type, $id);

        if ($redirect = $this->requireCompleteProfile(route('book.create', ['type' => $type, 'id' => $id]))) {
            return $redirect;
        }

        // Date ranges that are already taken (used to warn the customer)
        $bookedRanges = $item->bookedRanges()->map(fn ($r) => [
            'start' => $r['start']->format('Y-m-d'),
            'end'   => $r['end']->format('Y-m-d'),
        ])->values();

        return view('bookings.create', compact('item', 'type', 'bookedRanges'));
    }

    public function store(Request $request, $type, $id)
    {
        if ($redirect = $this->requireCompleteProfile(route('book.create', ['type' => $type, 'id' => $id]))) {
            return $redirect;
        }

        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
        ]);

        $item = $this->findItem($type, $id);

        if ($item->isManuallyUnavailable()) {
            return back()->withInput()->withErrors([
                'start_date' => 'Sorry, this ' . $type . ' is currently unavailable. Please choose another one or check back later.',
            ]);
        }

        $start = Carbon::parse($request->start_date)->startOfDay();
        $end   = Carbon::parse($request->end_date)->startOfDay();

        if ($type === 'car') {
            $days       = (int) $start->diffInDays($end) + 1;
            $totalPrice = $days * $item->price_per_day;
            $itemType   = 'App\Models\Car';
        } else {
            $months     = max(1, (int) ceil($start->diffInMonths($end)));
            $totalPrice = $months * $item->price_per_month;
            $itemType   = 'App\Models\House';
        }

        // 1) Someone else already has these dates (approved booking)
        $taken = Booking::where('item_type', $itemType)
            ->where('item_id', $item->id)
            ->where('status', 'approved')
            ->where('service_stage', '!=', 'completed')
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->exists();

        if ($taken) {
            return back()->withInput()->withErrors([
                'start_date' => 'Sorry, this ' . $type . ' is already booked for those dates. Please pick different dates.',
            ]);
        }

        // 2) The customer already asked for the same thing
        $duplicate = Booking::where('user_id', auth()->id())
            ->where('item_type', $itemType)
            ->where('item_id', $item->id)
            ->where('status', 'pending')
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'start_date' => 'You already have a pending request for this ' . $type . ' on overlapping dates.',
            ]);
        }

        $booking = Booking::create([
            'user_id'     => auth()->id(),
            'item_id'     => $item->id,
            'item_type'   => $itemType,
            'start_date'  => $start->toDateString(),
            'end_date'    => $end->toDateString(),
            'total_price' => $totalPrice,
            'status'      => 'pending',
        ]);

        ActivityLog::record('Booking Requested', 'Customer requested booking ' . $booking->reference() . ' (' . $item->displayName() . ')');

        return redirect()->route('dashboard')->with('success', 'Booking request ' . $booking->reference() . ' sent! Waiting for manager approval.');
    }
}
