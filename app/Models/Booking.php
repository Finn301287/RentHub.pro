<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'start_date'     => 'date',
        'end_date'       => 'date',
        'checklist'      => 'array',
        'confirmed_at'   => 'datetime',
        'preparing_at'   => 'datetime',
        'ready_at'       => 'datetime',
        'handed_over_at' => 'datetime',
        'completed_at'   => 'datetime',
        'declined_at'    => 'datetime',
    ];

    /** Service stages after a booking is approved, in order. */
    const STAGES = [
        'confirmed'   => 'Confirmed',
        'preparing'   => 'Preparing',
        'ready'       => 'Ready for Handover',
        'handed_over' => 'Handed Over',
        'completed'   => 'Completed',
    ];

    /** Which stage comes next, and the label of the button that moves it there. */
    const NEXT_STAGE = [
        'confirmed'   => ['preparing', 'Start Preparing'],
        'preparing'   => ['ready', 'Mark Ready for Handover'],
        'ready'       => ['handed_over', 'Hand Over to Customer'],
        'handed_over' => ['completed', 'Mark Returned / Completed'],
    ];

    /** Column that stores the timestamp of each stage. */
    const STAGE_COLUMN = [
        'confirmed'   => 'confirmed_at',
        'preparing'   => 'preparing_at',
        'ready'       => 'ready_at',
        'handed_over' => 'handed_over_at',
        'completed'   => 'completed_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    // item_type holds the full class name (App\Models\Car / House), so a morphTo works.
    public function item()
    {
        return $this->morphTo('item', 'item_type', 'item_id')->withTrashed();
    }

    public function isCar(): bool
    {
        return str_contains($this->item_type, 'Car');
    }

    public function itemTitle(): string
    {
        $item = $this->item;
        if (!$item) return 'Removed item #' . $this->item_id;

        return $this->isCar()
            ? trim($item->brand . ' ' . $item->name)
            : $item->title;
    }

    public function itemSubtitle(): string
    {
        $item = $this->item;
        if (!$item) return '';
        return $this->isCar() ? 'Car rental' : ($item->address . ' · House rental');
    }

    /** The preparation checklist for this booking (differs for cars and houses). */
    public function checklistItems(): array
    {
        $common = [
            'verify_id'       => 'Verify customer ID & contact details',
            'confirm_payment' => 'Confirm payment / deposit received',
        ];

        $car = [
            'clean_inspect' => 'Clean & inspect vehicle (interior and exterior)',
            'mechanical'    => 'Check fuel, tires, lights, brakes & fluids',
            'documents'     => 'Prepare rental agreement, OR/CR & insurance papers',
            'photos'        => 'Take pre-rental condition photos',
        ];

        $house = [
            'clean_inspect' => 'Clean & inspect the unit (rooms, fixtures, appliances)',
            'utilities'     => 'Check water, electricity, internet & locks',
            'documents'     => 'Prepare lease contract & house rules',
            'photos'        => 'Take move-in condition photos',
        ];

        return $common + ($this->isCar() ? $car : $house);
    }

    public function isChecked(string $key): bool
    {
        return !empty(($this->checklist ?? [])[$key]);
    }

    public function checklistDone(): int
    {
        return collect($this->checklistItems())
            ->keys()
            ->filter(fn ($key) => $this->isChecked($key))
            ->count();
    }

    public function checklistTotal(): int
    {
        return count($this->checklistItems());
    }

    public function isChecklistComplete(): bool
    {
        return $this->checklistDone() === $this->checklistTotal();
    }

    public function progressPercent(): int
    {
        return (int) round($this->checklistDone() / max(1, $this->checklistTotal()) * 100);
    }

    /** Short warning shown when a booking is about to start and is not ready yet. */
    public function urgencyLabel(): ?string
    {
        if (!in_array($this->service_stage, ['confirmed', 'preparing'])) {
            return null;
        }

        $days = now()->startOfDay()->diffInDays($this->start_date->copy()->startOfDay(), false);

        if ($days < 0)  return 'Overdue';
        if ($days == 0) return 'Starts today';
        if ($days == 1) return 'Starts tomorrow';
        return null;
    }

    /** What the customer sees on their own dashboard. */
    public function customerProgressText(): ?string
    {
        if ($this->status !== 'approved') return null;

        return match ($this->service_stage) {
            'confirmed'   => 'Confirmed - we will start preparing soon',
            'preparing'   => $this->isCar() ? 'We are preparing your car' : 'We are preparing your house',
            'ready'       => 'Ready for handover!',
            'handed_over' => 'Enjoy your rental',
            'completed'   => 'Completed - thank you!',
            default       => null,
        };
    }

    // ---------- Customer dashboard helpers ----------

    /** pending | upcoming | active | completed | cancelled */
    public function customerGroup(): string
    {
        if ($this->status === 'cancelled') return 'cancelled';
        if ($this->status === 'pending')   return 'pending';

        return match ($this->service_stage) {
            'handed_over' => 'active',
            'completed'   => 'completed',
            default       => 'upcoming',
        };
    }

    public function reference(): string
    {
        return 'RH-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    /** Whole days from today to the given date (negative = in the past). */
    public function daysTo($date): int
    {
        return (int) now()->startOfDay()->diffInDays($date->copy()->startOfDay(), false);
    }

    public function durationLabel(): string
    {
        if ($this->isCar()) {
            $days = (int) $this->start_date->diffInDays($this->end_date) + 1;
            return $days . ($days === 1 ? ' day' : ' days');
        }

        $months = max(1, (int) ceil($this->start_date->diffInMonths($this->end_date)));
        return $months . ($months === 1 ? ' month' : ' months');
    }

    /** A pending request that a manager turned down (the customer sees the reason). */
    public function isDeclined(): bool
    {
        return $this->status === 'cancelled' && $this->declined_at !== null;
    }

    public function canCancel(): bool
    {
        return $this->status === 'pending';
    }

    /** Can the customer book this item again? */
    public function canRebook(): bool
    {
        return $this->item && !$this->item->trashed();
    }

    public function itemImage(): string
    {
        if ($this->item && $this->item->image) {
            return asset('storage/' . $this->item->image);
        }

        return $this->isCar()
            ? 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=800'
            : 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?q=80&w=800';
    }
}
