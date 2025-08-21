<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Extrime;
use App\Models\ListingExtrime;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Auth;

class ExtrimeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin:admin');
    }

    public function index()
    {
        $extrime = Extrime::all();
        return view('admin.extrime_view', compact('extrime'));
    }

    public function create()
    {
        return view('admin.extrime_create');
    }

    public function store(Request $request)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'extrime_name' => 'required|unique:extrimes',
            'extrime_slug' => 'unique:extrimes'
        ],[
            'extrime_name.required' => ERR_NAME_REQUIRED,
            'extrime_name.unique' => ERR_NAME_EXIST,
            'extrime_slug.unique' => ERR_SLUG_UNIQUE,
        ]);
        $extrime = new extrime();
        $data = $request->only($extrime->getFillable());
        if(empty($data['extrime_slug']))
        {
            unset($data['extrime_slug']);
            $data['extrime_slug'] = Str::slug($request->extrime_name);
        }
        $extrime->fill($data)->save();
        return redirect()->route('admin_extrime_view')->with('success', SUCCESS_DATA_ADD);
    }

    public function edit($id)
    {
        $extrime = Extrime::findOrFail($id);
        return view('admin.extrime_edit', compact('extrime'));
    }

    public function update(Request $request, $id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'extrime_name'   =>  [
                'required',
                Rule::unique('extrimes')->ignore($id),
            ],
            'extrime_slug'   =>  [
                Rule::unique('extrimes')->ignore($id),
            ]
        ],[
            'extrime_name.required' => ERR_NAME_REQUIRED,
            'extrime_name.unique' => ERR_NAME_EXIST,
            'extrime_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $extrime = Extrime::findOrFail($id);
        $data = $request->only($extrime->getFillable());
        if(empty($data['extrime_slug']))
        {
            unset($data['extrime_slug']);
            $data['extrime_slug'] = Str::slug($request->extrime_name);
        }
        $extrime->fill($data)->save();
        return redirect()->route('admin_extrime_view')->with('success', SUCCESS_DATA_UPDATE);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        // Check if this is in "listing_amenities" table
        $tot = ListingExtrime::where('extrime_id',$id)->count();
        if($tot) {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        // Deleting data from "amenities" table
        $extrime = Extrime::findOrFail($id);
        $extrime->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_DATA_DELETE);
    }

}
