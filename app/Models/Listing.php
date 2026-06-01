<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    // These match the columns we put in your migration earlier
    protected $fillable = [
        'campus',
        'name',
        'address',
        'price_monthly',
        'available_rooms',
        'nsfas_accredited',
        'backup_power',
        'verified',
        'status',
    ];
}
