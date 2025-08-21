<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingPhoto extends Model
{
    protected $fillable = [
        'listing_id',
        'photo'
    ];

    // public function rListing() {
    //     return $this->hasMany( Listing::class, 'id', 'listing_id' );
    // }

}
