<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Striptise;
use App\Models\ListingStriptise;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Auth;

class StriptiseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin:admin');
    }

    public function index()
    {
        $striptise = Striptise::all();
        return view('admin.striptise_view', compact('striptise'));
    }

    public function create()
    {
        return view('admin.striptise_create');
    }

    public function store(Request $request)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'striptise_name' => 'required|unique:striptises',
            'striptise_slug' => 'unique:striptises'
        ],[
            'striptise_name.required' => ERR_NAME_REQUIRED,
            'striptise_name.unique' => ERR_NAME_EXIST,
            'striptise_slug.unique' => ERR_SLUG_UNIQUE,
        ]);
        $striptise = new Striptise();
        $data = $request->only($striptise->getFillable());
        if(empty($data['striptise_slug']))
        {
            unset($data['striptise_slug']);
            $data['striptise_slug'] = Str::slug($request->striptise_name);
        }
        $striptise->fill($data)->save();
        return redirect()->route('admin_striptise_view')->with('success', SUCCESS_DATA_ADD);
    }

    public function edit($id)
    {
        $striptise = Striptise::findOrFail($id);
        return view('admin.striptise_edit', compact('striptise'));
    }

    public function update(Request $request, $id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'striptise_name'   =>  [
                'required',
                Rule::unique('striptises')->ignore($id),
            ],
            'striptise_slug'   =>  [
                Rule::unique('striptises')->ignore($id),
            ]
        ],[
            'striptise_name.required' => ERR_NAME_REQUIRED,
            'striptise_name.unique' => ERR_NAME_EXIST,
            'striptise_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $striptise = Striptise::findOrFail($id);
        $data = $request->only($striptise->getFillable());
        if(empty($data['striptise_slug']))
        {
            unset($data['striptise_slug']);
            $data['striptise_slug'] = Str::slug($request->striptise_name);
        }
        $striptise->fill($data)->save();
        return redirect()->route('admin_striptise_view')->with('success', SUCCESS_DATA_UPDATE);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        // Check if this is in "listing_amenities" table
        $tot = ListingStriptise::where('striptise_id',$id)->count();
        if($tot) {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        // Deleting data from "amenities" table
        $striptise = Striptise::findOrFail($id);
        $striptise->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_DATA_DELETE);
    }

}
