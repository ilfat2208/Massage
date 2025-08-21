<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'listing_id',
        'agent_id',
        'agent_type',
        'rating',
        'review'
    ];

    public function lastcomments(){
        return $this->hasMany('App\Comment','blogitem_id')->with('userprofile')->latest()->limit(3)->get()->reverse();
    }


    public function rListing() {
        return $this->hasMany( Listing::class,  'id', 'listing_id' );
    }
}
