<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'is_approved',
    'phone',
    'address',
    'emergency_contact_name',
    'emergency_contact_phone',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /** Strip spaces, dashes and brackets from a phone number (a leading + is kept). */
    public static function cleanPhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        return preg_replace('/(?!^\+)[^0-9]/', '', trim($phone));
    }

    /** A customer must have a contact number and an address before they can book. */
    public function hasCompleteProfile(): bool
    {
        return filled($this->phone) && filled($this->address);
    }

    /** tel: link for click-to-call (null when there is no number). */
    public function phoneLink(): ?string
    {
        return filled($this->phone) ? 'tel:' . self::cleanPhone($this->phone) : null;
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($first . $last) ?: '?';
    }
}