<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ListingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Auth;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin:admin');
    }

    public function index()
    {
        $service = Service::all();
        return view('admin.service_view', compact('service'));
    }

    public function create()
    {
        return view('admin.service_create');
    }

    public function store(Request $request)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'service_name' => 'required|unique:services',
            'service_slug' => 'unique:services'
        ],[
            'service_name.required' => ERR_NAME_REQUIRED,
            'service_name.unique' => ERR_NAME_EXIST,
            'service_slug.unique' => ERR_SLUG_UNIQUE,
        ]);
        $service = new Service();
        $data = $request->only($service->getFillable());
        if(empty($data['service_slug']))
        {
            unset($data['service_slug']);
            $data['service_slug'] = Str::slug($request->service_name);
        }
        $service->fill($data)->save();
        return redirect()->route('admin_service_view')->with('success', SUCCESS_DATA_ADD);
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.service_edit', compact('service'));
    }

    public function update(Request $request, $id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        $request->validate([
            'service_name'   =>  [
                'required',
                Rule::unique('services')->ignore($id),
            ],
            'service_slug'   =>  [
                Rule::unique('services')->ignore($id),
            ]
        ],[
            'service_name.required' => ERR_NAME_REQUIRED,
            'service_name.unique' => ERR_NAME_EXIST,
            'service_slug.unique' => ERR_SLUG_UNIQUE,
        ]);

        $service = Service::findOrFail($id);
        $data = $request->only($service->getFillable());
        if(empty($data['service_slug']))
        {
            unset($data['service_slug']);
            $data['service_slug'] = Str::slug($request->service_name);
        }
        $service->fill($data)->save();
        return redirect()->route('admin_service_view')->with('success', SUCCESS_DATA_UPDATE);
    }

    public function destroy($id)
    {

        if(env('PROJECT_MODE') == 0) {
            return redirect()->back()->with('error', env('PROJECT_NOTIFICATION'));
        }

        // Check if this is in "listing_amenities" table
        $tot = ListingService::where('service_id',$id)->count();
        if($tot) {
            return Redirect()->back()->with('error', ERR_ITEM_DELETE);
        }

        // Deleting data from "amenities" table
        $service = Service::findOrFail($id);
        $service->delete();

        // Success Message and redirect
        return Redirect()->back()->with('success', SUCCESS_DATA_DELETE);
    }

}
