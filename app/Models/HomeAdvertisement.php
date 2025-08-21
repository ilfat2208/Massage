<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeAdvertisement extends Model
{
    protected $fillable = [
        'above_age_1',
        'above_age_1_url',
        'above_age_2',
        'above_age_2_url',
        'above_age_status',
        'above_featured_listing_1',
        'above_featured_listing_1_url',
        'above_featured_listing_2',
        'above_featured_listing_2_url',
        'above_featured_listing_status',
        'above_location_1',
        'above_location_1_url',
        'above_location_2',
        'above_location_2_url',
        'above_location_status'
    ];

}
