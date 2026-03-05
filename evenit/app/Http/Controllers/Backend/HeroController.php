<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class HeroController extends Controller
{
    public function HeroView()
    {
        $sliders = Hero::latest()->get();
        return view('backend.hero.view_hero', compact('sliders'));
    }

    public function HeroStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $manager = new ImageManager(new Driver());

        $image = $request->file('image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        $save_path = public_path('upload/hero/' . $name_gen);

        // Resize & Save directly (no move needed)
        $manager->read($image)
            ->resize(1121, 900)
            ->save($save_path);

        $save_url = 'upload/hero/' . $name_gen;

        Hero::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $save_url,
        ]);

        return redirect()->back()->with([
            'message' => 'Hero Added Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function HeroEdit($id)
    {
        $hero = Hero::findOrFail($id);
        return view('backend.hero.edit_hero', compact('hero'));
    }

    public function HeroUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:heroes,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $hero = Hero::findOrFail($request->id);

        if ($request->hasFile('image')) {
            $manager = new ImageManager(new Driver());

            $image = $request->file('image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $save_path = public_path('upload/hero/' . $name_gen);

            // Resize & Save directly (no move needed)
            $manager->read($image)
                ->resize(1121, 900)
                ->save($save_path);

            $save_url = 'upload/hero/' . $name_gen;

            // Delete old image if exists
            if (file_exists(public_path($hero->image))) {
                unlink(public_path($hero->image));
            }

            $hero->update([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url,
            ]);
        } else {
            // Update without changing the image
            $hero->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);
        }

        return redirect()->route('hero.view')->with([
            'message' => 'Hero Updated Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function HeroDelete($id)
    {
        $hero = Hero::findOrFail($id);

        // Delete image file if exists
        if (file_exists(public_path($hero->image))) {
            unlink(public_path($hero->image));
        }

        $hero->delete();

        return redirect()->back()->with([
            'message' => 'Hero Deleted Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function HeroStatusInactive($id)
    {
        Hero::findOrFail($id)->update(['status' => 0]);

        $notification = array(
            'message' => 'Hero Inactive Successfully',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);
    } // end method


    public function HeroStatusActive($id)
    {
        Hero::findOrFail($id)->update(['status' => 1]);

        $notification = array(
            'message' => 'Hero Active Successfully',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);
    } // end method
}
