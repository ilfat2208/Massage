<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Bdsm;
use App\Models\ListingBdsm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Auth;

class BdsmController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin:admin');
    }

    public function index()
    {
        $bdsm = Bdsm::all();
        return view('admin.bdsm_view', compact('bdsm'));
    }

    public function create()
    {
        return view('admin.bdsm_create');
    }

    public function store(Request $request)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'bdsm_name' => 'required|unique:bdsms',
            'bdsm_slug' => 'unique:bdsms'
        ],[
            'bdsm_name.required' => ERR_NAME_REQUIRED,
            'bdsm_name.unique' => ERR_NAME_EXIST,
            'bdsm_slug.unique' => ERR_SLUG_UNIQUE,
        ]);
        $bdsm = new bdsm();
        $data = $request->only($bdsm->getFillable());
        if(empty($data['bdsm_slug']))
        {
            unset($data['bdsm_slug']);
            $data['bdsm_slug'] = Str::slug($request->bdsm_name);
        }
        $bdsm->fill($data)->save();
        return redirect()->route('admin_bdsm_view')->with('success', SUCCESS_DATA_ADD);
    }

    public function edit($id)
    {
        $bdsm = Bdsm::findOrFail($id);
        return view('admin.bdsm_edit', compact('bdsm'));
    }

    public function update(Request $request, $id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'bdsm_name'   =>  [
                'required',
                Rule::unique('bdsms')->ignore($id),
            ],
            'bdsm_slug'   =>  [
                Rule::unique('bdsms')->ignore($id),
            ]
        ],[
            'bdsm_name.required' => ERR_NAME_REQUIRED,
            'bdsm_name.unique' => ERR_NAME_EXIST,
            'bdsm_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $bdsm = Bdsm::findOrFail($id);
        $data = $request->only($bdsm->getFillable());
        if(empty($data['bdsm_slug']))
        {
            unset($data['bdsm_slug']);
            $data['bdsm_slug'] = Str::slug($request->bdsm_name);
        }
        $bdsm->fill($data)->save();
        return redirect()->route('admin_bdsm_view')->with('success', SUCCESS_DATA_UPDATE);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        // Check if this is in "listing_amenities" table
        $tot = ListingBdsm::where('bdsm_id',$id)->count();
        if($tot) {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        // Deleting data from "amenities" table
        $bdsm = Bdsm::findOrFail($id);
        $bdsm->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_DATA_DELETE);
    }

}
