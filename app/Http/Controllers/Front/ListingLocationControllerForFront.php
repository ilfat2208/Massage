<?php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Mail\ListingPageMessage;
use App\Mail\ListingPageReport;
use App\Models\EmailTemplate;
use App\Models\GeneralSetting;
use App\Models\Listing;
use App\Models\ListingAdditionalFeature;
use App\Models\ListingAmenity;
use App\Models\ListingDop;
use App\Models\ListingMassage;
use App\Models\ListingStriptise;
use App\Models\ListingBdsm;
use App\Models\ListingExtrime;
use App\Models\ListingAge;
use App\Models\Age;
use App\Models\ListingLocation;
use App\Models\ListingPhoto;
use App\Models\ListingSocialItem;
use App\Models\ListingVideo;
use App\Models\Amenity;
use App\Models\Dop;
use App\Models\Massage;
use App\Models\Striptise;
use App\Models\Bdsm;
use App\Models\Extrime;
use App\Models\PageListingAgeItem;
use App\Models\PageListingItem;
use App\Models\PageListingLocationItem;
use App\Models\Review;
use App\Models\Wishlist;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use DB;
use Auth;
use Illuminate\Support\Facades\Mail;

class ListingLocationControllerForFront extends Controller
{
	public function index(Request $request)
	{
		// Валидация, если нужно
		$request->validate([
			'location_name' => 'required|string',
		]);

		// Сохранение выбранного города в сессию
		session(['location_name' => $request->input('location_name')]);

		// Перенаправление на нужную страницу (например, на главную)
		return redirect()->back();
	}


}
