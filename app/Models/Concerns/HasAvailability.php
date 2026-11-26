<?php

namespace App\Models\Concerns;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Shared by Car and House. Works out whether an item is available or already
 * rented from its approved bookings.
 */
trait HasAvailability
{
    public function bookings()
    {
        return $this->morphMany(Booking::class, 'item');
    }

    /** Approved bookings that still block this item (not completed, not finished in the past). */
    public function blockingBookings(): Collection
    {
        $bookings = $this->relationLoaded('bookings') ? $this->bookings : $this->bookings()->get();

        return $bookings->filter(function ($b) {
            if ($b->status !== 'approved' || $b->service_stage === 'completed') {
                return false;
            }
            return $b->service_stage === 'handed_over' || $b->end_date->gte(today());
        })->sortBy('start_date')->values();
    }

    /** The booking that has this item right now (if any). */
    public function currentBooking(): ?Booking
    {
        return $this->blockingBookings()->first(function ($b) {
            return $b->service_stage === 'handed_over'
                || ($b->start_date->lte(today()) && $b->end_date->gte(today()));
        });
    }

    /**
     * True when the item can NOT be rented right now: it is out with a customer,
     * OR it already has an approved booking waiting to start (reserved).
     * An approved booking that has not started yet used to be ignored here,
     * which is why a rented item still showed "Available".
     */
    public function isRented(): bool
    {
        return $this->isManuallyUnavailable() || $this->blockingBookings()->isNotEmpty();
    }

    /** Staff switched this item off by hand (e.g. the customer rented it in person). */
    public function isManuallyUnavailable(): bool
    {
        return in_array($this->status, ['unavailable', 'rented'], true);
    }

    /** Approved and waiting for its start date / handover, but not with the customer yet. */
    public function isReserved(): bool
    {
        return $this->isRented() && !$this->isManuallyUnavailable() && $this->currentBooking() === null;
    }

    /** Badge text: Available | Unavailable | Reserved | Rented */
    public function availabilityLabel(): string
    {
        if (!$this->isRented()) {
            return 'Available';
        }

        if ($this->currentBooking()) {
            return 'Rented';
        }

        return $this->isManuallyUnavailable() ? 'Unavailable' : 'Reserved';
    }

    /** First date the item is free again (null when it is not rented or unknown). */
    public function availableFrom(): ?Carbon
    {
        $first = $this->currentBooking() ?? $this->blockingBookings()->first();
        if (!$first) {
            return null;
        }

        $from = $first->end_date->copy()->addDay();
        if ($from->lt(today())) {
            $from = today();
        }

        foreach ($this->blockingBookings() as $b) {
            if ($b->id !== $first->id && $b->start_date->lte($from) && $b->end_date->gte($from)) {
                $from = $b->end_date->copy()->addDay();
            }
        }

        return $from;
    }

    /** Upcoming / ongoing reserved date ranges. */
    public function bookedRanges(): Collection
    {
        return $this->blockingBookings()->map(fn ($b) => [
            'start' => $b->start_date,
            'end'   => $b->end_date,
        ]);
    }

    public function typeKey(): string
    {
        return $this instanceof \App\Models\Car ? 'car' : 'house';
    }

    public function displayName(): string
    {
        return $this->typeKey() === 'car' ? (string) $this->name : (string) $this->title;
    }

    public function displaySubtitle(): string
    {
        return $this->typeKey() === 'car' ? (string) $this->brand : (string) $this->address;
    }

    public function priceValue(): float
    {
        return (float) ($this->typeKey() === 'car' ? $this->price_per_day : $this->price_per_month);
    }

    public function priceUnit(): string
    {
        return $this->typeKey() === 'car' ? 'day' : 'month';
    }

    public function imageUrl(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        return $this->typeKey() === 'car'
            ? 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=1200'
            : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=1200';
    }
}
