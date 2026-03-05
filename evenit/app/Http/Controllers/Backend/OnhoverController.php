<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Onhover;
use Illuminate\Http\Request;

class OnhoverController extends Controller
{
    public function OnhoverView()
    {
        $onhovers = Onhover::latest()->get();
        return view('backend.onhover.view_onhover', compact('onhovers'));
    }
    public function OnhoverStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:png,svg|max:2048',
        ]);

        $image = $request->file('image');

        // Generate Unique Name
        $img_name = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();

        // Define Upload Path
        $upload_path = public_path('upload/onhover/');

        // Create folder if not exists
        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        // Move Image
        $image->move($upload_path, $img_name);

        // Save Path in DB
        $full_path = 'upload/onhover/' . $img_name;

        Onhover::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $full_path,
            'status' => 1,
        ]);

        return redirect()->back()->with([
            'message' => 'Onhover Added Successfully',
            'alert-type' => 'success'
        ]);
    }
    public function OnhoverEdit($id)
    {
        $onhover = Onhover::findOrFail($id);
        return view('backend.onhover.edit_onhover', compact('onhover'));
    }
    public function OnhoverUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:png,svg|max:2048',
        ]);
        $onhover = Onhover::findOrFail($request->id);
        if ($request->file('image')) {
            $image = $request->file('image');
            // Delete Old Image
            if (file_exists(public_path($onhover->image))) {
                unlink(public_path($onhover->image));
            }
            // Generate Unique Name
            $img_name = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            // Define Upload Path
            $upload_path = public_path('upload/onhover/');
            // Create folder if not exists
            if (!file_exists($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            // Move Image
            $image->move($upload_path, $img_name);
            // Save Path in DB
            $full_path = 'upload/onhover/' . $img_name;
        } else {
            $full_path = $onhover->image;
        }
        Onhover::findOrFail($request->id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $full_path,
        ]);

        return redirect()->route('onhover.view')->with([
            'message' => 'Onhover Updated Successfully',
            'alert-type' => 'success'
        ]);

    }
    public function OnhoverDelete($id)
    {
        $onhover = Onhover::findOrFail($id);
        if (file_exists(public_path($onhover->image))) {
            unlink(public_path($onhover->image));
        }
        $onhover->delete();
        return redirect()->back()->with([
            'message' => 'Onhover Deleted Successfully',
            'alert-type' => 'success'
        ]);
    }
    public function OnhoverStatusInactive($id)
    {
        Onhover::findOrFail($id)->update(['status' => 0]);
        return redirect()->back()->with([
            'message' => 'Onhover Inactive Successfully',
            'alert-type' => 'success'
        ]);
    }
    public function OnhoverStatusActive($id)
    {
        Onhover::findOrFail($id)->update(['status' => 1]);
        return redirect()->back()->with([
            'message' => 'Onhover Active Successfully',
            'alert-type' => 'success'
        ]);
    }
}
