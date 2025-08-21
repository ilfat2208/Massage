<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Massage extends Model
{
    protected $fillable = [
        'massage_name',
        'massage_slug'
    ];

}
