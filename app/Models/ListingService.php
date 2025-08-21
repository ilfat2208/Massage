<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingService extends Model
{
    protected $fillable = [
        'listing_id',
        'service_id'
    ];

}
