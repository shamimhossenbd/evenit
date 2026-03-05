<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function bannerView()
    {
        $sliders = Banner::latest()->get();
        return view('backend.banner.view', compact('sliders'));
    }


    public function bannerStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:255',

        ]);

        Banner::create([
            'title' => $request->title,
            'icon' => $request->icon,

        ]);

        return redirect(route('banner.view'))->with([
            'message' => 'Banner Added Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function bannerEdit($id){
        $slider = Banner::findOrFail($id);
        return view('backend.banner.edit', compact('slider'));

    }
    public function bannerUpdate(Request $request, $id)
    {
        // Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'icon'  => 'required|string|max:255',
        ]);

        // Find the banner
        $banner = Banner::findOrFail($id);

        // Update the banner
        $banner->update([
            'title' => $request->title,
            'icon'  => $request->icon,
        ]);

        // Redirect with success message
        return redirect()->route('banner.view')->with([
            'message' => 'Banner Updated Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function bannerDelete($id)
    {
        // Find the banner or fail
        $banner = Banner::findOrFail($id);

        // Delete the banner
        $banner->delete();

        // Redirect with success message
        return redirect()->route('banner.view')->with([
            'message' => 'Banner Deleted Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function bannerStatusInactive($id)
    {
        Banner::findOrFail($id)->update(['status' => 0]);

        $notification = array(
            'message' => 'Hero Inactive Successfully',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);
    } // end method


    public function bannerStatusActive($id)
    {
        Banner::findOrFail($id)->update(['status' => 1]);

        $notification = array(
            'message' => 'Hero Active Successfully',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);
    } // end method
}
