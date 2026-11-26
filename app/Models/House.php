<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import SoftDeletes
use App\Models\Concerns\HasAvailability;

class House extends Model
{
    use HasFactory, SoftDeletes, HasAvailability;

    protected $guarded = [];
}