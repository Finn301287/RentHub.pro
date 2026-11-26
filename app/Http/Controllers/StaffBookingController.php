<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Car;
use App\Models\House;
use App\Models\User;
use Illuminate\Http\Request;

class StaffBookingController extends Controller
{
    // ------------------------------------------------------------------
    //  Dashboard
    // ------------------------------------------------------------------

    public function dashboard(Request $request)
    {
        $tab  = $request->input('tab', 'pending');
        $q    = trim((string) $request->input('q', ''));
        $type = in_array($request->input('type'), ['car', 'house'], true) ? $request->input('type') : 'all';

        $approved = fn () => Booking::where('status', 'approved');

        $counts = [
            'pending' => Booking::where('status', 'pending')->count(),
            'prepare' => $approved()->whereIn('service_stage', ['confirmed', 'preparing'])->count(),
            'ready'   => $approved()->where('service_stage', 'ready')->count(),
            'active'  => $approved()->where('service_stage', 'handed_over')->count(),
            'done'    => $approved()->where('service_stage', 'completed')->count(),
        ];

        $query = Booking::with(['user', 'item']);

        switch ($tab) {
            case 'prepare':
                $query->where('status', 'approved')->whereIn('service_stage', ['confirmed', 'preparing'])->orderBy('start_date');
                break;
            case 'ready':
                $query->where('status', 'approved')->where('service_stage', 'ready')->orderBy('start_date');
                break;
            case 'active':
                $query->where('status', 'approved')->where('service_stage', 'handed_over')->orderBy('end_date');
                break;
            case 'done':
                $query->where('status', 'approved')->where('service_stage', 'completed')->latest('completed_at');
                break;
            default:
                $tab = 'pending';
                $query->where('status', 'pending')->latest();
        }

        if ($type !== 'all') {
            $query->where('item_type', $type === 'car' ? Car::class : House::class);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->whereHas('user', function ($u) use ($q) {
                    $u->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%");
                });

                // "RH-00012", "rh12" or just "12" finds the booking by its reference
                if (preg_match('/^(?:rh-?)?0*(\d+)$/i', $q, $m)) {
                    $w->orWhere('id', (int) $m[1]);
                }
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        // Today's schedule
        $pickupsToday = Booking::with(['user', 'item'])
            ->where('status', 'approved')
            ->whereIn('service_stage', ['confirmed', 'preparing', 'ready'])
            ->whereDate('start_date', '<=', today())
            ->orderBy('start_date')
            ->get();

        $returnsDue = Booking::with(['user', 'item'])
            ->where('status', 'approved')
            ->where('service_stage', 'handed_over')
            ->whereDate('end_date', '<=', today())
            ->orderBy('end_date')
            ->get();

        // Headline numbers
        $overdueReturns = $returnsDue->filter(fn ($b) => $b->end_date->lt(today()))->count();
        $revenueMonth = Booking::where('status', 'approved')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_price');

        $utilization = $this->utilization();

        return view('staff.dashboard', compact(
            'tab', 'q', 'type', 'counts', 'bookings', 'pickupsToday', 'returnsDue',
            'overdueReturns', 'revenueMonth', 'utilization'
        ));
    }

    /** How many cars / houses are rented out right now. */
    private function utilization(): array
    {
        $result = [];

        foreach (['cars' => Car::with('bookings')->get(), 'houses' => House::with('bookings')->get()] as $key => $items) {
            $total  = $items->count();
            $rented = $items->filter(fn ($i) => $i->isRented())->count();

            $result[$key] = [
                'total'   => $total,
                'rented'  => $rented,
                'percent' => $total > 0 ? (int) round($rented / $total * 100) : 0,
            ];
        }

        return $result;
    }

    // ------------------------------------------------------------------
    //  Inventory & customers (read-only lookups for staff)
    // ------------------------------------------------------------------

    public function inventory(Request $request)
    {
        $type  = in_array($request->input('type'), ['car', 'house'], true) ? $request->input('type') : 'all';
        $state = in_array($request->input('state'), ['available', 'rented'], true) ? $request->input('state') : 'all';
        $q     = trim((string) $request->input('q', ''));

        $items = collect();
        if ($type !== 'house') {
            $items = $items->concat(Car::with('bookings')->orderBy('brand')->orderBy('name')->get());
        }
        if ($type !== 'car') {
            $items = $items->concat(House::with('bookings')->orderBy('title')->get());
        }

        if ($q !== '') {
            $needle = mb_strtolower($q);
            $items = $items->filter(fn ($i) => str_contains(mb_strtolower($i->displayName() . ' ' . $i->displaySubtitle()), $needle));
        }

        $rentedCount = $items->filter(fn ($i) => $i->isRented())->count();
        $totals = [
            'all'       => $items->count(),
            'rented'    => $rentedCount,
            'available' => $items->count() - $rentedCount,
        ];

        if ($state === 'rented') {
            $items = $items->filter(fn ($i) => $i->isRented());
        } elseif ($state === 'available') {
            $items = $items->reject(fn ($i) => $i->isRented());
        }

        $items = $items->values();

        return view('staff.inventory', compact('items', 'type', 'state', 'q', 'totals'));
    }

    /** Staff click: switch a car / house between available and unavailable. */
    public function toggleAvailability(Request $request, $type, $id)
    {
        abort_unless(in_array($type, ['car', 'house'], true), 404);

        $item = $type === 'car' ? Car::findOrFail($id) : House::findOrFail($id);

        $makeUnavailable = !$item->isManuallyUnavailable();
        $item->update(['status' => $makeUnavailable ? 'unavailable' : 'available']);

        ActivityLog::record(
            $makeUnavailable ? 'Item Unavailable' : 'Item Available',
            'Staff marked ' . $item->displayName() . ' as ' . ($makeUnavailable ? 'unavailable' : 'available')
        );

        return back()->with('success', $item->displayName() . ' is now marked ' . ($makeUnavailable ? 'unavailable' : 'available') . '.');
    }

    public function customers(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $customers = User::where('role', 'customer')
            ->withCount('bookings')
            ->withMax('bookings', 'created_at')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $totalCustomers = User::where('role', 'customer')->count();
        $missingContact = User::where('role', 'customer')
            ->where(fn ($w) => $w->whereNull('phone')->orWhere('phone', ''))
            ->count();

        return view('staff.customers', compact('customers', 'q', 'totalCustomers', 'missingContact'));
    }

    // ------------------------------------------------------------------
    //  Reviewing a request
    // ------------------------------------------------------------------

    /** An already-approved booking for the same item on overlapping dates (if any). */
    private function findConflict(Booking $booking): ?Booking
    {
        return Booking::where('id', '!=', $booking->id)
            ->where('item_type', $booking->item_type)
            ->where('item_id', $booking->item_id)
            ->where('status', 'approved')
            ->where('service_stage', '!=', 'completed')
            ->whereDate('start_date', '<=', $booking->end_date)
            ->whereDate('end_date', '>=', $booking->start_date)
            ->first();
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return redirect()->route('staff.dashboard')
                ->with('error', 'Only pending requests can be approved.');
        }

        // Never approve two customers for the same item on the same dates
        if ($conflict = $this->findConflict($booking)) {
            return back()->with('error',
                'Cannot approve: these dates overlap booking ' . $conflict->reference() . ' ('
                . $conflict->start_date->format('M d') . ' - ' . $conflict->end_date->format('M d, Y')
                . '). Decline this request or ask the customer to choose other dates.');
        }

        $booking->update([
            'status'        => 'approved',
            'service_stage' => 'confirmed',
            'confirmed_at'  => now(),
            'handled_by'    => auth()->id(),
            'checklist'     => [],
        ]);

        ActivityLog::record('Booking Approved', 'Staff approved booking #' . $id);

        return redirect()->route('staff.booking.show', $id)
            ->with('success', 'Booking approved! Work through the preparation checklist below.');
    }

    public function decline(Request $request, $id)
    {
        $request->validate([
            'decline_reason' => 'required|string|min:3|max:500',
        ], [
            'decline_reason.required' => 'Please tell the customer why the request is declined.',
            'decline_reason.min'      => 'Please give a slightly longer reason.',
        ]);

        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return redirect()->route('staff.dashboard')
                ->with('error', 'Only pending requests can be declined.');
        }

        $booking->update([
            'status'         => 'cancelled',
            'decline_reason' => $request->decline_reason,
            'declined_at'    => now(),
            'handled_by'     => auth()->id(),
        ]);

        ActivityLog::record('Booking Declined', 'Staff declined booking ' . $booking->reference() . ': ' . $request->decline_reason);

        return redirect()->route('staff.dashboard')
            ->with('success', 'Booking ' . $booking->reference() . ' was declined. The customer will see your reason.');
    }

    // ------------------------------------------------------------------
    //  Preparing an approved booking
    // ------------------------------------------------------------------

    public function show($id)
    {
        $booking = Booking::with(['user', 'item', 'handler'])->findOrFail($id);

        if (!in_array($booking->status, ['pending', 'approved'], true)) {
            return redirect()->route('staff.dashboard')
                ->with('error', 'This booking was declined or cancelled, so there is nothing to prepare.');
        }

        $conflict = $booking->status === 'pending' ? $this->findConflict($booking) : null;

        $customerStats = [
            'total'     => Booking::where('user_id', $booking->user_id)->count(),
            'completed' => Booking::where('user_id', $booking->user_id)->where('service_stage', 'completed')->count(),
        ];

        return view('staff.booking', compact('booking', 'conflict', 'customerStats'));
    }

    public function toggleChecklist($id, $key)
    {
        $booking = Booking::findOrFail($id);

        if (!array_key_exists($key, $booking->checklistItems())) {
            abort(404);
        }

        if (in_array($booking->service_stage, ['handed_over', 'completed'])) {
            return back()->with('error', 'This booking has already been handed over.');
        }

        $checklist = $booking->checklist ?? [];
        $checklist[$key] = empty($checklist[$key]) ? now()->toDateTimeString() : null;

        $data = ['checklist' => $checklist, 'handled_by' => $booking->handled_by ?? auth()->id()];

        // First ticked item automatically starts the preparation
        if ($booking->service_stage === 'confirmed' && !empty($checklist[$key])) {
            $data['service_stage'] = 'preparing';
            $data['preparing_at'] = now();
        }

        // Unticking an item pulls a "ready" booking back to "preparing"
        if ($booking->service_stage === 'ready' && empty($checklist[$key])) {
            $data['service_stage'] = 'preparing';
            $data['ready_at'] = null;
        }

        $booking->update($data);

        return back();
    }

    public function advance($id)
    {
        $booking = Booking::findOrFail($id);

        if (!isset(Booking::NEXT_STAGE[$booking->service_stage])) {
            return back()->with('error', 'This booking cannot be moved any further.');
        }

        [$next, $label] = Booking::NEXT_STAGE[$booking->service_stage];

        if ($next === 'ready' && !$booking->isChecklistComplete()) {
            return back()->with('error', 'Complete every checklist item before marking this booking ready.');
        }

        $booking->update([
            'service_stage'                => $next,
            Booking::STAGE_COLUMN[$next]   => now(),
            'handled_by'                   => $booking->handled_by ?? auth()->id(),
        ]);

        ActivityLog::record(
            'Service: ' . Booking::STAGES[$next],
            'Booking #' . $booking->id . ' (' . $booking->itemTitle() . ') moved to "' . Booking::STAGES[$next] . '"'
        );

        return back()->with('success', 'Booking moved to: ' . Booking::STAGES[$next]);
    }

    public function updateNotes(Request $request, $id)
    {
        $request->validate(['staff_notes' => 'nullable|string|max:1000']);

        Booking::findOrFail($id)->update(['staff_notes' => $request->staff_notes]);

        return back()->with('success', 'Notes saved.');
    }
}
