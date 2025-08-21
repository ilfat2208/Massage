<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Dop;
use App\Models\ListingDop;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Auth;

class DopController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin:admin');
    }

    public function index()
    {
        $dop = Dop::all();
        return view('admin.dop_view', compact('dop'));
    }

    public function create()
    {
        return view('admin.dop_create');
    }

    public function store(Request $request)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'dop_name' => 'required|unique:dops',
            'dop_slug' => 'unique:dops'
        ],[
            'dop_name.required' => ERR_NAME_REQUIRED,
            'dop_name.unique' => ERR_NAME_EXIST,
            'dop_slug.unique' => ERR_SLUG_UNIQUE,
        ]);
        $dop = new Dop();
        $data = $request->only($dop->getFillable());
        if(empty($data['dop_slug']))
        {
            unset($data['dop_slug']);
            $data['dop_slug'] = Str::slug($request->dop_name);
        }
        $dop->fill($data)->save();
        return redirect()->route('admin_dop_view')->with('success', SUCCESS_DATA_ADD);
    }

    public function edit($id)
    {
        $dop = Dop::findOrFail($id);
        return view('admin.dop_edit', compact('dop'));
    }

    public function update(Request $request, $id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'dop_name'   =>  [
                'required',
                Rule::unique('dops')->ignore($id),
            ],
            'dop_slug'   =>  [
                Rule::unique('dops')->ignore($id),
            ]
        ],[
            'dop_name.required' => ERR_NAME_REQUIRED,
            'dop_name.unique' => ERR_NAME_EXIST,
            'dop_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $dop = Dop::findOrFail($id);
        $data = $request->only($dop->getFillable());
        if(empty($data['dop_slug']))
        {
            unset($data['dop_slug']);
            $data['dop_slug'] = Str::slug($request->dop_name);
        }
        $dop->fill($data)->save();
        return redirect()->route('admin_dop_view')->with('success', SUCCESS_DATA_UPDATE);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        // Check if this is in "listing_amenities" table
        $tot = ListingDop::where('dop_id',$id)->count();
        if($tot) {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        // Deleting data from "amenities" table
        $dop = Dop::findOrFail($id);
        $dop->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_DATA_DELETE);
    }

}
