<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingSocialItem;
use App\Models\ListingAdditionalFeature;
use App\Models\ListingPhoto;
use App\Models\ListingVideo;
use App\Models\ListingAge;
use App\Models\age;
use App\Models\ListingLocation;
use App\Models\ListingAmenity;
use App\Models\Amenity;
use App\Models\Dop;
use App\Models\Massage;
use App\Models\Striptise;
use App\Models\Bdsm;
use App\Models\Extrime;
use App\Models\ListingDop;
use App\Models\ListingMassage;
use App\Models\ListingStriptise;
use App\Models\ListingBdsm;
use App\Models\ListingExtrime;
use App\Models\ListingService;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use DB;
use Auth;
use Intervention\Image\ImageManagerStatic;

class ListingController extends Controller
{
    public function __construct() {
        $this->middleware('auth.admin:admin');
    }

    public function index() {
        $listing = Listing::with('rListingAge','rListingLocation')->get();
        return view('admin.listing_view', compact('listing'));
    }

    public function create() {
        $listing = Listing::get();
        $listing_age = ListingAge::orderBy('id','asc')->get();
        $listing_location = ListingLocation::orderBy('id','asc')->get();
        $amenity = Amenity::orderBy('id','asc')->get();
        $dop = Dop::orderBy('id','asc')->get();
        $massage = Massage::orderBy('id','asc')->get();
        $striptise = Striptise::orderBy('id','asc')->get();
        $bdsm = Bdsm::orderBy('id','asc')->get();
        $extrime = Extrime::orderBy('id','asc')->get();
        return view('admin.listing_create', compact('listing','listing_age','listing_location','amenity','dop','massage','striptise','bdsm','extrime'));
    }

    public function store(Request $request) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $user_data = Auth::user();

        $request->validate([
            'listing_name' => 'required',
            'listing_slug' =>  'required',
            'listing_description' => 'required',
            'listing_featured_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'outside_1_hour_price' => 'nullable|numeric',
            'outside_2_hours_price' => 'nullable|numeric',
            'outside_night_price' => 'nullable|numeric',
            'appart_1_hour_price' => 'nullable|numeric',
            'appart_2_hours_price' => 'nullable|numeric',
            'appart_night_price' => 'nullable|numeric',
        ],[
            'listing_name.required' => ERR_NAME_REQUIRED,
            'listing_name.unique' => ERR_NAME_EXIST,
            'listing_slug.unique' => ERR_SLUG_UNIQUE,
            'listing_description.required' => ERR_DESCRIPTION_REQUIRED,
            'listing_featured_photo.required' => ERR_PHOTO_REQUIRED,
            'listing_featured_photo.image' => ERR_PHOTO_IMAGE,
            'listing_featured_photo.mimes' => ERR_PHOTO_JPG_PNG_GIF,
            'listing_featured_photo.max' => ERR_PHOTO_MAX,
            'outside_1_hour_price.nullable' => ERR_PRICE_REQUIRED,
            'outside_2_hours_price.nullable' => ERR_PRICE_REQUIRED,
            'outside_night_price.nullable' => ERR_PRICE_REQUIRED,
            'appart_1_hour_price.nullable' => ERR_PRICE_REQUIRED,
            'appart_2_hours_price.nullable' => ERR_PRICE_REQUIRED,
            'appart_night_price.nullable' => ERR_PRICE_REQUIRED,
            'outside_1_hour_price.numeric' => ERR_PRICE_NUMERIC,
            'outside_2_hours_price.numeric' => ERR_PRICE_NUMERIC,
            'outside_night_price.numeric' => ERR_PRICE_NUMERIC,
            'appart_1_hour_price.numeric' => ERR_PRICE_NUMERIC,
            'appart_2_hours_price.numeric' => ERR_PRICE_NUMERIC,
            'appart_night_price.numeric' => ERR_PRICE_NUMERIC,
        ]);

        $statement = DB::select("SHOW TABLE STATUS LIKE 'listings'");
        $ai_id = $statement[0]->Auto_increment;

        $rand_value = md5(mt_rand(11111111,99999999));
        $ext = $request->file('listing_featured_photo')->extension();
        $final_name = $rand_value.'.'.$ext;
        $request->file('listing_featured_photo')->move(public_path('uploads/listing_featured_photos'), $final_name);

        $obj = new Listing();
        $data = $request->only($obj->getFillable());

		if (empty($data['listing_slug'])) {
			unset($data['listing_slug']);
			$data['listing_slug'] = Str::slug($request->listing_name);
		}
		// Проверка уникальности слага
		$existingSlug = Listing::where('listing_slug', $data['listing_slug'])->where('id', '!=', $id)->first();
		$counter = 1;
		while ($existingSlug) {
			$data['listing_slug'] = Str::slug($request->listing_name) . '-' . $counter; // добавляем счетчик
			$existingSlug = Listing::where('listing_slug', $data['listing_slug'])->where('id', '!=', $id)->first();
		}
		if (preg_match('/\s/', $data['listing_slug'])) {
			return redirect()->back()->with('error', ERR_SLUG_WHITESPACE);
		}
        $data['listing_featured_photo'] = $final_name;
        $data['user_id'] = 0;
        $data['admin_id'] = $user_data->id;
        $obj->fill($data)->save();


        // Amenity
        if($request->amenity != '') {
            $arr_amenity = array();
            foreach($request->amenity as $item) {
                $arr_amenity[] = $item;
            }
            for($i=0;$i<count($arr_amenity);$i++) {
                $obj = new ListingAmenity;
                $obj->listing_id = $ai_id;
                $obj->amenity_id = $arr_amenity[$i];
                $obj->save();
            }
        }

       // Dop uslugi
       if($request->dop != '') {
        $arr_dop = array();
        foreach($request->dop as $item) {
            $arr_dop[] = $item;
        }
        for($i=0;$i<count($arr_dop);$i++) {
            $obj = new ListingDop;
            $obj->listing_id = $ai_id;
            $obj->dop_id = $arr_dop[$i];
            $obj->save();
        }
    }

    // massage uslugi
    if($request->massage != '') {
        $arr_massage = array();
        foreach($request->massage as $item) {
            $arr_massage[] = $item;
        }
        for($i=0;$i<count($arr_massage);$i++) {
            $obj = new ListingMassage;
            $obj->listing_id = $ai_id;
            $obj->massage_id = $arr_massage[$i];
            $obj->save();
        }
    }

    // Striprise uslugi
    if($request->striptise != '') {
        $arr_striptise = array();
        foreach($request->striptise as $item) {
            $arr_striptise[] = $item;
        }
        for($i=0;$i<count($arr_striptise);$i++) {
            $obj = new ListingStriptise;
            $obj->listing_id = $ai_id;
            $obj->striptise_id = $arr_striptise[$i];
            $obj->save();
        }
    }

    // Bdsm uslugi
    if($request->bdsm != '') {
        $arr_bdsm = array();
        foreach($request->bdsm as $item) {
            $arr_bdsm[] = $item;
        }
        for($i=0;$i<count($arr_bdsm);$i++) {
            $obj = new ListingBdsm;
            $obj->listing_id = $ai_id;
            $obj->bdsm_id = $arr_bdsm[$i];
            $obj->save();
        }
    }

    // Extrime uslugi
    if($request->extrime != '') {
        $arr_extrime = array();
        foreach($request->extrime as $item) {
            $arr_extrime[] = $item;
        }
        for($i=0;$i<count($arr_extrime);$i++) {
            $obj = new ListingExtrime;
            $obj->listing_id = $ai_id;
            $obj->extrime_id = $arr_extrime[$i];
            $obj->save();
        }
    }



        // Photo
        if($request->photo_list == '') {
            //echo 'No photo selected';
        } else {
            foreach($request->photo_list as $item) {
                $file_in_mb = $item->getSize()/1024/1024;
                $main_file_ext = $item->extension();
                $main_mime_type = $item->getMimeType();

                if( ($main_mime_type == 'image/jpeg' || $main_mime_type == 'image/png' || $main_mime_type == 'image/gif') && $file_in_mb <= 2 ) {
                    $rand_value = md5(mt_rand(11111111,99999999));
                    $final_photo_name = $rand_value.'.'.$main_file_ext;
                    $item->move(public_path('uploads/listing_photos'), $final_photo_name);

                    $obj = new ListingPhoto;
                    $obj->listing_id = $ai_id;
                    $obj->photo = $final_photo_name;
                    $obj->save();
                }
            }
        }




        // Social Icons
        if($request->social_icon[0] != '') {
            $arr_social_icon = array();
            $arr_social_url = array();
            foreach($request->social_icon as $item) {
                $arr_social_icon[] = $item;
            }
            foreach($request->social_url as $item) {
                $arr_social_url[] = $item;
            }
            for($i=0;$i<count($arr_social_icon);$i++) {
                if( ($arr_social_icon[$i] != '') && ($arr_social_url[$i] != '') ) {
                    $obj = new ListingSocialItem;
                    $obj->listing_id = $ai_id;
                    $obj->social_icon = $arr_social_icon[$i];
                    $obj->social_url = $arr_social_url[$i];
                    $obj->save();
                }
            }
        }


        return redirect()->route('admin_listing_view')->with('success', SUCCESS_ACTION);
    }

    public function edit($id) {

        $user_data = Auth::user();

        $listing = Listing::where('id', $id)->first();
		
	
        $listing_age = ListingAge::orderBy('id','asc')->get();
        $listing_location = ListingLocation::orderBy('id','asc')->get();
        // Amenity
        $amenity = Amenity::orderBy('id','asc')->get();

        $existing_amenities_array = array();
        $listing_amenities = ListingAmenity::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_amenities as $row) {
            $existing_amenities_array[] = $row->amenity_id;
        }
        // Dop uslugi
        $dop = Dop::orderBy('id','asc')->get();

        $existing_dops_array = array();
        $listing_dops = ListingDop::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_dops as $row) {
            $existing_dops_array[] = $row->dop_id;
        }

        // Massage uslugi
        $massage = Massage::orderBy('id','asc')->get();

        $existing_massages_array = array();
        $listing_massages = ListingMassage::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_massages as $row) {
            $existing_massages_array[] = $row->massage_id;
        }

        // Striptise uslugi
        $striptise = Striptise::orderBy('id','asc')->get();

        $existing_striptises_array = array();
        $listing_striptises = ListingStriptise::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_striptises as $row) {
            $existing_striptises_array[] = $row->striptise_id;
        }


        // Bdsm uslugi
        $bdsm = Bdsm::orderBy('id','asc')->get();

        $existing_bdsms_array = array();
        $listing_bdsms = ListingBdsm::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_bdsms as $row) {
            $existing_bdsms_array[] = $row->bdsm_id;
        }

        // Extrime uslugi
        $extrime = Extrime::orderBy('id','asc')->get();

        $existing_extrimes_array = array();
        $listing_extrimes = ListingExtrime::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_extrimes as $row) {
            $existing_extrimes_array[] = $row->extrime_id;
        }



        $listing_photos = ListingPhoto::where('listing_id',$id)->orderBy('id','asc')->get();



        $listing_social_items = ListingSocialItem::where('listing_id',$id)->orderBy('id','asc')->get();

        return view('admin.listing_edit', compact('listing','listing_age','listing_location','amenity',
        'dop',
        'massage',
        'striptise',
        'bdsm',
        'extrime',
        'listing_dops',
        'existing_dops_array',
        'listing_massages',
        'existing_massages_array',
        'listing_striptises',
        'existing_striptises_array',
        'listing_bdsms',
        'existing_bdsms_array',
        'listing_extrimes',
        'existing_extrimes_array',
        'listing_photos','listing_social_items','listing_amenities','existing_amenities_array'));

    }

    public function update(Request $request, $id) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $obj = Listing::findOrFail($id);
        $data = $request->only($obj->getFillable());
		
        if($request->hasFile('listing_featured_photo')) {

            $request->validate([
                'listing_featured_photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ],[
                'listing_featured_photo.image' => ERR_PHOTO_IMAGE,
                'listing_featured_photo.mimes' => ERR_PHOTO_JPG_PNG_GIF,
                'listing_featured_photo.max' => ERR_PHOTO_MAX
            ]);

            unlink(public_path('uploads/listing_featured_photos/'.$request->current_photo));

            // Uploading the file
            $ext = $request->file('listing_featured_photo')->extension();
            $rand_value = md5(mt_rand(11111111,99999999));
            $final_name = $rand_value.'.'.$ext;
            $request->file('listing_featured_photo')->move(public_path('uploads/listing_featured_photos/'), $final_name);

            unset($data['listing_featured_photo']);
            $data['listing_featured_photo'] = $final_name;
        }

        $request->validate([
			'listing_name' => [
				'required',
				// Удаляем уникальность для возможности дублирования имен
			],
			'listing_slug' => [
				'required',
			
			],
            'listing_description' => 'required',
            'outside_1_hour_price' => 'nullable|numeric',
            'outside_2_hours_price' => 'nullable|numeric',
            'outside_night_price' => 'nullable|numeric',
            'appart_1_hour_price' => 'nullable|numeric',
            'appart_2_hours_price' => 'nullable|numeric',
            'appart_night_price' => 'nullable|numeric',
        ],[
            'listing_name.required' => ERR_NAME_REQUIRED,
            'listing_name.unique' => ERR_NAME_EXIST,
            'listing_slug.unique' => ERR_SLUG_UNIQUE,
            'listing_description.required' => ERR_DESCRIPTION_REQUIRED,
            'outside_1_hour_price.nullable' => ERR_PRICE_REQUIRED,
            'outside_2_hours_price.nullable' => ERR_PRICE_REQUIRED,
            'outside_night_price.nullable' => ERR_PRICE_REQUIRED,
            'appart_1_hour_price.nullable' => ERR_PRICE_REQUIRED,
            'appart_2_hours_price.nullable' => ERR_PRICE_REQUIRED,
            'appart_night_price.nullable' => ERR_PRICE_REQUIRED,
            'outside_1_hour_price.numeric' => ERR_PRICE_NUMERIC,
            'outside_2_hours_price.numeric' => ERR_PRICE_NUMERIC,
            'outside_night_price.numeric' => ERR_PRICE_NUMERIC,
            'appart_1_hour_price.numeric' => ERR_PRICE_NUMERIC,
            'appart_2_hours_price.numeric' => ERR_PRICE_NUMERIC,
            'appart_night_price.numeric' => ERR_PRICE_NUMERIC,
        ]);
		   // Slug validation and creation
		if (empty($data['listing_slug'])) {
			unset($data['listing_slug']);
			$data['listing_slug'] = Str::slug($request->listing_name);
		}
		// Проверка уникальности слага
		$existingSlug = Listing::where('listing_slug', $data['listing_slug'])->where('id', '!=', $id)->first();
		$counter = 1;
		while ($existingSlug) {
			$data['listing_slug'] = Str::slug($request->listing_name) . '-' . $counter; // добавляем счетчик
			$existingSlug = Listing::where('listing_slug', $data['listing_slug'])->where('id', '!=', $id)->first();
		}
		if (preg_match('/\s/', $data['listing_slug'])) {
			return redirect()->back()->with('error', ERR_SLUG_WHITESPACE);
		}

        $obj->fill($data)->save();


        // Amenity
        $existing_amenities_array = array();
        $arr_amenity = array();
        $result1 = array();
        $result2 = array();

        $listing_amenities = ListingAmenity::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_amenities as $row) {
            $existing_amenities_array[] = $row->amenity_id;
        }

        if($request->amenity != '') {
            foreach($request->amenity as $item) {
                $arr_amenity[] = $item;
            }
        }

        $result1 = array_values(array_diff($existing_amenities_array, $arr_amenity));
        if(!empty($result1)) {
            for($i=0;$i<count($result1);$i++) {
                ListingAmenity::where('listing_id', $id)
                    ->where('amenity_id', $result1[$i])
                    ->delete();
            }
        }

        $result2 = array_values(array_diff($arr_amenity,$existing_amenities_array));
        if(!empty($result2)) {
            for($i=0;$i<count($result2);$i++) {
                $obj = new ListingAmenity;
                $obj->listing_id = $id;
                $obj->amenity_id = $result2[$i];
                $obj->save();
            }
        }


        // Dop uslugi
        $existing_dops_array = array();
        $arr_dop = array();
        $result3 = array();
        $result4 = array();

        $listing_dops = ListingDop::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_dops as $row) {
            $existing_dops_array[] = $row->dop_id;
        }

        if($request->dop != '') {
            foreach($request->dop as $item) {
                $arr_dop[] = $item;
            }
        }

        $result3 = array_values(array_diff($existing_dops_array, $arr_dop));
        if(!empty($result3)) {
            for($i=0;$i<count($result1);$i++) {
                ListingDop::where('listing_id', $id)
                    ->where('dop_id', $result3[$i])
                    ->delete();
            }
        }

        $result4 = array_values(array_diff($arr_dop,$existing_dops_array));
        if(!empty($result4)) {
            for($i=0;$i<count($result4);$i++) {
                $obj = new ListingDop;
                $obj->listing_id = $id;
                $obj->dop_id = $result4[$i];
                $obj->save();
            }
        }

        // Massage uslugi
        $existing_massages_array = array();
        $arr_massage = array();
        $result5 = array();
        $result6 = array();

        $listing_massages = ListingMassage::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_massages as $row) {
            $existing_massages_array[] = $row->massage_id;
        }

        if($request->massage != '') {
            foreach($request->massage as $item) {
                $arr_massage[] = $item;
            }
        }

        $result5 = array_values(array_diff($existing_massages_array, $arr_massage));
        if(!empty($result5)) {
            for($i=0;$i<count($result1);$i++) {
                ListingMassage::where('listing_id', $id)
                    ->where('massage_id', $result5[$i])
                    ->delete();
            }
        }

        $result6 = array_values(array_diff($arr_massage,$existing_massages_array));
        if(!empty($result6)) {
            for($i=0;$i<count($result6);$i++) {
                $obj = new ListingMassage;
                $obj->listing_id = $id;
                $obj->massage_id = $result6[$i];
                $obj->save();
            }
        }


        // Striptise uslugi
        $existing_striptises_array = array();
        $arr_striptise = array();
        $result7 = array();
        $result8 = array();

        $listing_striptises = ListingStriptise::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_striptises as $row) {
            $existing_striptises_array[] = $row->striptise_id;
        }

        if($request->striptise != '') {
            foreach($request->striptise as $item) {
                $arr_striptise[] = $item;
            }
        }

        $result7 = array_values(array_diff($existing_striptises_array, $arr_striptise));
        if(!empty($result7)) {
            for($i=0;$i<count($result1);$i++) {
                ListingStriptise::where('listing_id', $id)
                    ->where('striptise_id', $result7[$i])
                    ->delete();
            }
        }

        $result8 = array_values(array_diff($arr_striptise,$existing_striptises_array));
        if(!empty($result8)) {
            for($i=0;$i<count($result8);$i++) {
                $obj = new ListingStriptise;
                $obj->listing_id = $id;
                $obj->striptise_id = $result8[$i];
                $obj->save();
            }
        }


        // Bdsm uslugi
        $existing_bdsms_array = array();
        $arr_bdsm = array();
        $result9 = array();
        $result10 = array();

        $listing_bdsms = ListingBdsm::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_bdsms as $row) {
            $existing_bdsms_array[] = $row->bdsm_id;
        }

        if($request->bdsm != '') {
            foreach($request->bdsm as $item) {
                $arr_bdsm[] = $item;
            }
        }

        $result9 = array_values(array_diff($existing_bdsms_array, $arr_bdsm));
        if(!empty($result9)) {
            for($i=0;$i<count($result1);$i++) {
                ListingBdsm::where('listing_id', $id)
                    ->where('bdsm_id', $result9[$i])
                    ->delete();
            }
        }

        $result10 = array_values(array_diff($arr_bdsm,$existing_bdsms_array));
        if(!empty($result10)) {
            for($i=0;$i<count($result10);$i++) {
                $obj = new ListingBdsm;
                $obj->listing_id = $id;
                $obj->bdsm_id = $result10[$i];
                $obj->save();
            }
        }


        // Extrime uslugi
        $existing_extrimes_array = array();
        $arr_extrime = array();
        $result11 = array();
        $result12 = array();

        $listing_extrimes = ListingExtrime::where('listing_id',$id)->orderBy('id','asc')->get();
        foreach($listing_extrimes as $row) {
            $existing_extrimes_array[] = $row->extrime_id;
        }

        if($request->extrime != '') {
            foreach($request->extrime as $item) {
                $arr_extrime[] = $item;
            }
        }

        $result11 = array_values(array_diff($existing_extrimes_array, $arr_extrime));
        if(!empty($result11)) {
            for($i=0;$i<count($result1);$i++) {
                ListingExtrime::where('listing_id', $id)
                    ->where('extrime_id', $result11[$i])
                    ->delete();
            }
        }

        $result12 = array_values(array_diff($arr_extrime,$existing_extrimes_array));
        if(!empty($result12)) {
            for($i=0;$i<count($result12);$i++) {
                $obj = new ListingExtrime;
                $obj->listing_id = $id;
                $obj->extrime_id = $result12[$i];
                $obj->save();
            }
        }


        // Photo
        if($request->photo_list == '') {
            //echo 'No photo selected';
        } else {
            foreach($request->photo_list as $item) {
                $file_in_mb = $item->getSize()/1024/1024;
                $main_file_ext = $item->extension();
                $main_mime_type = $item->getMimeType();

                if( ($main_mime_type == 'image/jpeg' || $main_mime_type == 'image/png' || $main_mime_type == 'image/gif') && $file_in_mb <= 2 ) {
                    $rand_value = md5(mt_rand(11111111,99999999));
                    $final_photo_name = $rand_value.'.'.$main_file_ext;
                    $item->move(public_path('uploads/listing_photos'), $final_photo_name);

                    $obj = new ListingPhoto;
                    $obj->listing_id = $id;
                    $obj->photo = $final_photo_name;
                    $obj->save();
                }
            }
        }





        // Social Icons
        if($request->social_icon[0] != '')
        {
            $arr_social_icon = array();
            $arr_social_url = array();
            foreach($request->social_icon as $item) {
                $arr_social_icon[] = $item;
            }
            foreach($request->social_url as $item) {
                $arr_social_url[] = $item;
            }
            for($i=0;$i<count($arr_social_icon);$i++) {
                if( ($arr_social_icon[$i] != '') && ($arr_social_url[$i] != '') ) {
                    $obj = new ListingSocialItem;
                    $obj->listing_id = $id;
                    $obj->social_icon = $arr_social_icon[$i];
                    $obj->social_url = $arr_social_url[$i];
                    $obj->save();
                }
            }
        }


        return redirect()->route('admin_listing_view')->with('success', SUCCESS_ACTION);
    }

    public function destroy($id) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $listing = Listing::findOrFail($id);
        unlink(public_path('uploads/listing_featured_photos/'.$listing->listing_featured_photo));
        $listing->delete();

        ListingAmenity::where('listing_id', $id)->delete();
        ListingDop::where('listing_id', $id)->delete();
        ListingMassage::where('listing_id', $id)->delete();
        ListingStriptise::where('listing_id', $id)->delete();
        ListingBdsm::where('listing_id', $id)->delete();
        ListingExtrime::where('listing_id', $id)->delete();
        ListingSocialItem::where('listing_id', $id)->delete();



        $all_photos = ListingPhoto::where('listing_id',$id)->get();
        foreach($all_photos as $item) {
            unlink(public_path('uploads/listing_photos/'.$item->photo));
        }

        ListingPhoto::where('listing_id', $id)->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_ACTION);
    }


    public function delete_social_item($id) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $listing_social_item = ListingSocialItem::findOrFail($id);
        $listing_social_item->delete();
        return Redirect()->back()->with('success', SUCCESS_ACTION);
    }

    public function delete_photo($id) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $listing_photo = ListingPhoto::findOrFail($id);
        unlink(public_path('uploads/listing_photos/'.$listing_photo->photo));
        $listing_photo->delete();
        return Redirect()->back()->with('success', SUCCESS_ACTION);
    }

    public function delete_video($id) {
        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }
        $listing_video = ListingVideo::findOrFail($id);
        $listing_video->delete();
        return Redirect()->back()->with('success', SUCCESS_ACTION);
    }

    public function delete_additional_feature($id) {
        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }
        $listing_additional_feature = ListingAdditionalFeature::findOrFail($id);
        $listing_additional_feature->delete();
        return Redirect()->back()->with('success', SUCCESS_ACTION);
    }

    public function change_status($id) {
        $listing = Listing::find($id);
        if($listing->listing_status == 'Active') {
            if(env('PROJECT_MODE') == 0) {
                $message=env('PROJECT_NOTIFICATION');
            } else {
                $listing->listing_status = 'Pending';
                $message=SUCCESS_ACTION;
                $listing->save();
            }
        } else {
            if(env('PROJECT_MODE') == 0) {
                $message=env('PROJECT_NOTIFICATION');
            } else {
                $listing->listing_status = 'Active';
                $message=SUCCESS_ACTION;
                $listing->save();
            }
        }
        return response()->json($message);
    }

}
