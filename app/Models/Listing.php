<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Listing extends Model
{
    protected $fillable = [
        'listing_name',
        'listing_slug',
        'listing_description',
        'listing_address',
        'listing_phone',
        'listing_type',
        'outside_1_hour_price',
        'outside_2_hours_price',
        'outside_night_price',
        'appart_1_hour_price',
        'appart_2_hours_price',
        'appart_night_price',
        'listing_breast',
        'listing_weight',
        'listing_height',
        'listing_hairs',
        'listing_eyes',
        'listing_nation',
        'listing_oh_monday',
        'listing_oh_tuesday',
        'listing_oh_wednesday',
        'listing_oh_thursday',
        'listing_oh_friday',
        'listing_oh_saturday',
        'listing_oh_sunday',
        'listing_featured_photo',
        'listing_age_id',
        'listing_location_id',
        'user_id',
        'admin_id',
        'user_type',
        'listing_status',
        'is_featured',
        'is_vip'
    ];

    // Автоматическое создание уникального слага при создании записи
     protected static function boot()
    {
        parent::boot();

        static::creating(function ($listing) {
            if (empty($listing->listing_slug)) {
                $listing->listing_slug = self::generateUniqueSlug($listing->listing_name);
            }
        });

        static::updating(function ($listing) {
            if (empty($listing->listing_slug) || $listing->isDirty('listing_name')) {
                $listing->listing_slug = self::generateUniqueSlug($listing->listing_name, $listing->id);
            }
        });
    }

     public static function generateUniqueSlug($name, $id = null)
	{
		// Замените пробелы на дефисы и уберите специальные символы
		$slug = Str::slug($name);

		// Проверка на уникальность
		$baseSlug = $slug;
		$count = 1;

		while (self::where('listing_slug', $slug)->when($id, function ($query) use ($id) {
			return $query->where('id', '!=', $id);
		})->exists()) {
			// Добавляем уникальный номер к слагу
			$slug = "{$baseSlug}-{$count}";
			$count++;
		}

		return $slug;
	}

    // Определения отношений
    public function rListingAge()
    {
        return $this->belongsTo(ListingAge::class, 'listing_age_id');
    }

    public function rListingLocation()
    {
        return $this->belongsTo(ListingLocation::class, 'listing_location_id');
    }

    public function listingAminities()
    {
        return $this->hasMany(ListingAmenity::class);
    }

    public function listingDops()
    {
        return $this->hasMany(ListingDop::class);
    }

    public function listingMassages()
    {
        return $this->hasMany(ListingMassage::class);
    }

    public function listingStriptises()
    {
        return $this->hasMany(ListingStriptise::class);
    }

    public function listingBdsms()
    {
        return $this->hasMany(ListingBdsm::class);
    }

    public function listingExtrimes()
    {
        return $this->hasMany(ListingExtrime::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

