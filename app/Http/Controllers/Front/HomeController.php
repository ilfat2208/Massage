<?php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Models\PageHomeItem;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\ListingAge;
use App\Models\ListingLocation;
use App\Models\HomeAdvertisement;
use App\Models\Testimonial;
use App\Models\GeneralSetting;

use App\Models\EmailTemplate;
use App\Mail\HomePageMessage;
use App\Models\Admin;
use Auth;
use App\Models\Review;
use Illuminate\Support\Facades\Mail;
use Nette\InvalidArgumentException;
use DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $adv_home_data = HomeAdvertisement::where('id',1)->first();

    	$page_home_items = PageHomeItem::where('id',1)->first();

        $testimonials = Testimonial::get();

        $listing_ages = ListingAge::orderBy('listing_age_name','asc')->get();
        $listing_locations = ListingLocation::orderBy('order_id', 'asc')
        ->orderBy('listing_location_name','asc')
        ->get();



        $orderwise_listing_ages = DB::select('SELECT *
                        FROM listing_ages as r1
                        LEFT JOIN (SELECT listing_age_id, count(*) as total
                            FROM listings as l
                            JOIN listing_ages as lc
                            ON l.listing_age_id = lc.id
                            GROUP BY listing_age_id
                            ORDER BY total DESC) as r2
                        ON r1.id = r2.listing_age_id
                        ORDER BY r2.total DESC');

        $orderwise_listing_locations = DB::select('SELECT *
                        FROM listing_locations as r1
                        LEFT JOIN (SELECT listing_location_id, count(*) as total
                            FROM listings as l
                            JOIN listing_locations as ll
                            ON l.listing_location_id = ll.id
                            GROUP BY listing_location_id
                            ORDER BY total DESC) as r2
                        ON r1.id = r2.listing_location_id
                        ORDER BY r2.total DESC');


        $listings = Listing::with('rListingAge','rListingLocation','listingAminities')
            ->orderBy('is_vip','desc')
            ->where('listing_status','Active')
            ->where('is_featured','Yes')
            ->paginate($page_home_items->listing_total);

		$rows = Listing::with('rListingAge','rListingLocation','listingAminities')
					->orderBy('is_vip','desc')
					->where('listing_status','Active')
					->where('is_featured','Yes')
					->get();


        $reviews = Review::with('rListing')->orderBy('id', 'asc')->latest()->limit(5)->get();


        return view('front.index', compact('adv_home_data','reviews','page_home_items','orderwise_listing_ages','orderwise_listing_locations','listings','rows','listing_ages','listing_locations','testimonials'));
    }




    public function send_email(Request $request) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $g_setting = GeneralSetting::where('id', 1)->first();
        $request->validate([
            'visitor_name' => 'required',
        ], [
            'visitor_name.required' => ERR_NAME_REQUIRED,
        ]);

        if($g_setting->google_recaptcha_status == 'Show') {
            $request->validate([
                'g-recaptcha-response' => 'required'
            ], [
                'g-recaptcha-response.required' => ERR_RECAPTCHA_REQUIRED
            ]);
        }

        // Send Email
        $email_template_data = EmailTemplate::where('id', 11)->first();
        $subject = $email_template_data->et_subject;
        $message = $email_template_data->et_content;

        $message = str_replace('[[visitor_name]]', $request->visitor_name, $message);
        $message = str_replace('[[visitor_phone]]', $request->visitor_phone, $message);

        $admin_data = Admin::where('id',1)->first();

        Mail::to($admin_data->email)->send(new HomePageMessage($subject,$message));

        return redirect()->back()->with('success', SUCCESS_CONTACT_MESSAGE);
    }
}
