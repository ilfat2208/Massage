<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Massage;
use App\Models\ListingMassage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Auth;

class MassageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin:admin');
    }

    public function index()
    {
        $massage = Massage::all();
        return view('admin.massage_view', compact('massage'));
    }

    public function create()
    {
        return view('admin.massage_create');
    }

    public function store(Request $request)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'massage_name' => 'required|unique:massages',
            'massage_slug' => 'unique:massages'
        ],[
            'massage_name.required' => ERR_NAME_REQUIRED,
            'massage_name.unique' => ERR_NAME_EXIST,
            'massage_slug.unique' => ERR_SLUG_UNIQUE,
        ]);
        $massage = new Massage();
        $data = $request->only($massage->getFillable());
        if(empty($data['massage_slug']))
        {
            unset($data['massage_slug']);
            $data['massage_slug'] = Str::slug($request->massage_name);
        }
        $massage->fill($data)->save();
        return redirect()->route('admin_massage_view')->with('success', SUCCESS_DATA_ADD);
    }

    public function edit($id)
    {
        $massage = Massage::findOrFail($id);
        return view('admin.massage_edit', compact('massage'));
    }

    public function update(Request $request, $id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'massage_name'   =>  [
                'required',
                Rule::unique('massages')->ignore($id),
            ],
            'massage_slug'   =>  [
                Rule::unique('massages')->ignore($id),
            ]
        ],[
            'massage_name.required' => ERR_NAME_REQUIRED,
            'massage_name.unique' => ERR_NAME_EXIST,
            'massage_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $massage = Massage::findOrFail($id);
        $data = $request->only($massage->getFillable());
        if(empty($data['massage_slug']))
        {
            unset($data['massage_slug']);
            $data['massage_slug'] = Str::slug($request->massage_name);
        }
        $massage->fill($data)->save();
        return redirect()->route('admin_massage_view')->with('success', SUCCESS_DATA_UPDATE);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        // Check if this is in "listing_amenities" table
        $tot = ListingMassage::where('massage_id',$id)->count();
        if($tot) {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        // Deleting data from "amenities" table
        $massage = Massage::findOrFail($id);
        $massage->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_DATA_DELETE);
    }

}
