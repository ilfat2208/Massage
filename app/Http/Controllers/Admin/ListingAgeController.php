<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingAge;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use DB;
use Auth;

class ListingAgeController extends Controller
{
    public function __construct() {
        $this->middleware('auth.admin:admin');
    }

    public function index() {
        $listing_age = ListingAge::orderBy('id', 'asc')->get();
        return view('admin.listing_age_view', compact('listing_age'));
    }

    public function create() {
        $listing_age = ListingAge::get();
        return view('admin.listing_age_create', compact('listing_age'));
    }

    public function store(Request $request) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'listing_age_name' => 'required|unique:listing_ages',
            'listing_age_slug' => 'unique:listing_ages',
        ],[
            'listing_age_name.required' => ERR_NAME_REQUIRED,
            'listing_age_name.unique' => ERR_NAME_EXIST,
            'listing_age_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $statement = DB::select("SHOW TABLE STATUS LIKE 'listing_ages'");
        $ai_id = $statement[0]->Auto_increment;


        $listing_age = new ListingAge();
        $data = $request->only($listing_age->getFillable());
        if(empty($data['listing_age_slug'])) {
            unset($data['listing_age_slug']);
            $data['listing_age_slug'] = Str::slug($request->listing_age_name);
        }

        if(preg_match('/\s/',$data['listing_age_slug'])) {
            return Redirect()->back()->with('error', ERR_SLUG_WHITESPACE);
        }

        // unset($data['listing_age_photo']);
        // $data['listing_age_photo'] = $final_name;

        $listing_age->fill($data)->save();

        return redirect()->route('admin_listing_age_view')->with('success', SUCCESS_ACTION);
    }

    public function edit($id) {
        $listing_age = ListingAge::findOrFail($id);
        return view('admin.listing_age_edit', compact('listing_age'));
    }

    public function update(Request $request, $id) {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $listing_age = ListingAge::findOrFail($id);
        $data = $request->only($listing_age->getFillable());

        $request->validate([
            'listing_age_name'   =>  [
                'required',
                Rule::unique('listing_ages')->ignore($id),
            ],
            'listing_age_slug'   =>  [
                Rule::unique('listing_ages')->ignore($id),
            ]
        ],[
            'listing_age_name.required' => ERR_NAME_REQUIRED,
            'listing_age_name.unique' => ERR_NAME_EXIST,
            'listing_age_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        if(empty($data['listing_age_slug']))
        {
            unset($data['listing_age_slug']);
            $data['listing_age_slug'] = Str::slug($request->listing_age_name);
        }

        if(preg_match('/\s/',$data['listing_age_slug']))
        {
            return Redirect()->back()->with('error', ERR_SLUG_WHITESPACE);
        }

        $listing_age->fill($data)->save();

        return redirect()->route('admin_listing_age_view')->with('success', SUCCESS_ACTION);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $tot = Listing::where('listing_age_id',$id)->count();
        if($tot) {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        $listing_age = ListingAge::findOrFail($id);
        $listing_age->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_ACTION);
    }

}
