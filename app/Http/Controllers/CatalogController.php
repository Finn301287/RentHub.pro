<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\House;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /** Landing page */
    public function landing()
    {
        $newCars   = Car::with('bookings')->latest()->take(3)->get();
        $newHouses = House::with('bookings')->latest()->take(3)->get();

        $summary = function ($items) {
            $rented = $items->filter(fn ($i) => $i->isRented())->count();
            return ['total' => $items->count(), 'rented' => $rented, 'available' => $items->count() - $rented];
        };

        $stats = [
            'cars'   => $summary(Car::with('bookings')->get()),
            'houses' => $summary(House::with('bookings')->get()),
        ];

        return view('landing', compact('newCars', 'newHouses', 'stats'));
    }

    public function cars(Request $request)
    {
        return $this->listing($request, 'car');
    }

    public function houses(Request $request)
    {
        return $this->listing($request, 'house');
    }

    /** Public display section: available + already rented items */
    private function listing(Request $request, string $type)
    {
        $model = $type === 'car' ? Car::class : House::class;
        $all   = $model::with('bookings')->latest()->get();

        $counts = [
            'all'       => $all->count(),
            'available' => $all->filter(fn ($i) => !$i->isRented())->count(),
            'rented'    => $all->filter(fn ($i) => $i->isRented())->count(),
        ];

        $q      = trim((string) $request->input('q', ''));
        $status = in_array($request->input('status'), ['available', 'rented'], true) ? $request->input('status') : 'all';
        $sort   = in_array($request->input('sort'), ['price_asc', 'price_desc'], true) ? $request->input('sort') : 'newest';

        $items = $all;

        if ($q !== '') {
            $needle = mb_strtolower($q);
            $items = $items->filter(fn ($i) => str_contains(mb_strtolower($i->displayName() . ' ' . $i->displaySubtitle()), $needle));
        }

        if ($status === 'available') {
            $items = $items->filter(fn ($i) => !$i->isRented());
        } elseif ($status === 'rented') {
            $items = $items->filter(fn ($i) => $i->isRented());
        }

        if ($sort === 'price_asc') {
            $items = $items->sortBy(fn ($i) => $i->priceValue());
        } elseif ($sort === 'price_desc') {
            $items = $items->sortByDesc(fn ($i) => $i->priceValue());
        }

        $items = $items->values();

        return view('catalog.index', compact('type', 'items', 'counts', 'q', 'status', 'sort'));
    }

    /**
     * Entry point for every "Rent / Book now" button.
     * Guests are asked to log in first and are sent straight back to the booking form afterwards.
     */
    public function rent($type, $id)
    {
        abort_unless(in_array($type, ['car', 'house'], true), 404);

        $target = route('book.create', ['type' => $type, 'id' => $id]);

        if (!auth()->check()) {
            session(['url.intended' => $target]);

            return redirect()->route('login')
                ->with('status', 'Please log in or create an account to rent. We will bring you straight back to your booking.');
        }

        return redirect($target);
    }
}
