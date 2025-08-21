<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingAge extends Model
{
    protected $fillable = [
        'listing_age_name',
        'listing_age_slug',
        'seo_title',
        'seo_keywords',
        'seo_meta_description'
    ];

    public function rListing() {
        return $this->hasMany( Listing::class, 'listing_age_id', 'id' );
    }

}
