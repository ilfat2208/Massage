<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use DB;
use Auth;

class ListingLocationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin:admin');
    }

    public function index()
    {
        $listing_location = ListingLocation::orderBy('id', 'asc')->get();
        return view('admin.listing_location_view', compact('listing_location'));
    }

    public function create()
    {
        $listing_location = ListingLocation::get();
        return view('admin.listing_location_create', compact('listing_location'));
    }

    public function store(Request $request)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'listing_location_name' => 'required|unique:listing_locations',
            'listing_location_slug' => 'unique:listing_locations',
        ],[
            'listing_location_name.required' => ERR_NAME_REQUIRED,
            'listing_location_name.unique' => ERR_NAME_EXIST,
            'listing_location_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $statement = DB::select("SHOW TABLE STATUS LIKE 'listing_locations'");
        $ai_id = $statement[0]->Auto_increment;


        $listing_location = new ListingLocation();
        $data = $request->only($listing_location->getFillable());
        if(empty($data['listing_location_slug']))
        {
            unset($data['listing_location_slug']);
            $data['listing_location_slug'] = Str::slug($request->listing_location_name);
        }

        if(preg_match('/\s/',$data['listing_location_slug']))
        {
            return Redirect()->back()->with('error', ERR_SLUG_WHITESPACE);
        }



        $listing_location->fill($data)->save();

        return redirect()->route('admin_listing_location_view')->with('success', SUCCESS_ACTION);
    }

    public function edit($id)
    {
        $listing_location = ListingLocation::findOrFail($id);
        return view('admin.listing_location_edit', compact('listing_location'));
    }

    public function update(Request $request, $id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $listing_location = ListingLocation::findOrFail($id);
        $data = $request->only($listing_location->getFillable());


        $request->validate([
            'listing_location_name'   =>  [
                'required',
                Rule::unique('listing_locations')->ignore($id),
            ],
            'listing_location_slug'   =>  [
                Rule::unique('listing_locations')->ignore($id),
            ]
        ],[
            'listing_location_name.required' => ERR_NAME_REQUIRED,
            'listing_location_name.unique' => ERR_NAME_EXIST,
            'listing_location_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        if(empty($data['listing_location_slug']))
        {
            unset($data['listing_location_slug']);
            $data['listing_location_slug'] = Str::slug($request->listing_location_name);
        }

        if(preg_match('/\s/',$data['listing_location_slug']))
        {
            return Redirect()->back()->with('error', ERR_SLUG_WHITESPACE);
        }

        $listing_location->fill($data)->save();

        return redirect()->route('admin_listing_location_view')->with('success', SUCCESS_ACTION);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $tot = Listing::where('listing_location_id',$id)->count();
        if($tot)
        {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        $listing_location = ListingLocation::findOrFail($id);

        $listing_location->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_ACTION);
    }

}
