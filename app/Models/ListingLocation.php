<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingLocation extends Model
{
    protected $fillable = [
        'listing_location_name',
        'listing_location_slug',
        'order_id',
        'seo_title',
        'seo_keywords',
        'seo_meta_description'
    ];

    public function rListing() {
        return $this->hasMany( Listing::class, 'listing_location_id', 'id' );
    }

}
