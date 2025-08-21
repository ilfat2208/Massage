<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageListingAgeItem extends Model
{
    protected $fillable = [
        'name',
        'detail',
        'banner',
        'status',
        'seo_title',
        'seo_keywords',
        'seo_meta_description'
    ];

}
