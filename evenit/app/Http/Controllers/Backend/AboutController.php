<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\AboutSlider;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use App\Services\ImageUploadService;

class AboutController extends Controller
{
    public function AboutIndex()
    {
        $about = About::first();
        return view('backend.about.index', compact('about'));
    }

    public function AboutUpdate(Request $request)
    {
        // dd($request->all());
        $about = About::findOrFail($request->id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle1' => 'nullable|string|max:255',
            'subtitle2' => 'nullable|string|max:255',
            'subtitle3' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:255',
            'description1' => 'nullable|string|max:255',
            'description2' => 'nullable|string|max:255',
            'description3' => 'nullable|string|max:255',
            'quality' => 'nullable|numeric|min:0',
            'professional' => 'nullable|numeric|min:0',
            'button_link' => 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'breadcrumb_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'about_title' => 'nullable|string|max:255',
            'project_completed' => 'nullable|string|max:255',
            'project_completed_number' => 'nullable|numeric|min:0',
            'team_member' => 'nullable|string|max:255',
            'team_member_number' => 'nullable|numeric|min:0',
            'clients_worldwide' => 'nullable|string|max:255',
            'clients_worldwide_number' => 'nullable|numeric|min:0',
            'winning_universal' => 'nullable|string|max:255',
            'winning_universal_number' => 'nullable|numeric|min:0',
        ]);

        // Image Upload
        if ($request->hasFile('image')) {

            // Delete Old Image
            if ($about->image && file_exists(public_path($about->image))) {
                unlink(public_path($about->image));
            }

            $file = $request->file('image');
            $name = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            Image::read($file)
                ->resize(500, 640)
                ->save(public_path('upload/about/' . $name));

            $imagePath = 'upload/about/' . $name;



            $about->image = $imagePath;
        }
        if ($request->hasFile('breadcrumb_image')) {

            // Delete Old Image
            if ($about->breadcrumb_image && file_exists(public_path($about->breadcrumb_image))) {
                unlink(public_path($about->breadcrumb_image));
            }


            $file = $request->file('breadcrumb_image');
            $name = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            Image::read($file)
                ->resize(1920, 400)
                ->save(public_path('upload/about/' . $name));

            $imagePath = 'upload/about/' . $name;


            $about->breadcrumb_image = $imagePath;
        }

        // Update Other Fields
        $about->update([
            'title' => $request->title,
            'subtitle1' => $request->subtitle1,
            'subtitle2' => $request->subtitle2,
            'subtitle3' => $request->subtitle3,
            'description' => $request->description,
            'description1' => $request->description1,
            'description2' => $request->description2,
            'description3' => $request->description3,
            'quality' => $request->quality,
            'professional' => $request->professional,
            'button_link' => $request->button_link,
            'about_title' => $request->about_title,
            'project_completed' => $request->project_completed,
            'project_completed_number' => $request->project_completed_number,
            'team_member' => $request->team_member,
            'team_member_number' => $request->team_member_number,
            'clients_worldwide' => $request->clients_worldwide,
            'clients_worldwide_number' => $request->clients_worldwide_number,
            'winning_universal' => $request->winning_universal,
            'winning_universal_number' => $request->winning_universal_number,
            'image' => $about->image ?? $about->getOriginal('image'),
            'breadcrumb_image' => $about->breadcrumb_image ?? $about->getOriginal('breadcrumb_image'),
        ]);

        return redirect()->back()->with([
            'message' => 'About Updated Successfully',
            'alert-type' => 'success'
        ]);
    }
    public function AboutSlider()
    {
        $aboutSlider = AboutSlider::latest()->get();
        return view('backend.about.slider_index', compact('aboutSlider'));
    }
    public function AboutSliderCreate()
    {

        return view('backend.about.create');
    }

    public function AboutSliderStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'slider_title' => 'required|string|max:255',
            'description' => 'required|string',
            'slider_img' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'subtitle1' => 'nullable|string',
            'subtitle2' => 'nullable|string',
            'subtitle3' => 'nullable|string',
            'subtitle4' => 'nullable|string',

        ]);

        if ($request->hasFile('slider_img')) {


            $file = $request->file('slider_img');
            $name = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            Image::read($file)
                ->resize(1170, 440)
                ->save(public_path('upload/about_slider/' . $name));

            $imagePath = 'upload/about_slider/' . $name;

        }

        AboutSlider::create([
            'slider_img' => $imagePath,
            'slider_title' => $request->slider_title,
            'description' => $request->description,
            'subtitle1' => $request->subtitle1,
            'subtitle2' => $request->subtitle2,
            'subtitle3' => $request->subtitle3,
            'subtitle4' => $request->subtitle4,
            'status' => 1,

        ]);

        return redirect(route('about.slider'))->with([
            'message' => 'About Slider Added Successfully',
            'alert-type' => 'success'
        ]);
    }


    public function AboutSliderEdit($id)
    {
        $aboutSlider = AboutSlider::findOrFail($id);
        return view('backend.about.edit', compact('aboutSlider'));
    }

    public function AboutSliderUpdate(Request $request)
    {
        $slider = AboutSlider::findOrFail($request->id);

        $request->validate([
            'slider_title' => 'required|string|max:255',
            'description' => 'required|string',
            'slider_img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'subtitle1' => 'nullable|string|max:255',
            'subtitle2' => 'nullable|string|max:255',
            'subtitle3' => 'nullable|string|max:255',
            'subtitle4' => 'nullable|string|max:255',
        ]);

        $imagePath = $slider->slider_img;

        // If new image uploaded
        if ($request->hasFile('slider_img')) {

            // Delete old image
            if (file_exists(public_path($slider->slider_img))) {
                unlink(public_path($slider->slider_img));
            }

            $file = $request->file('slider_img');
            $name = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            Image::read($file)
                ->resize(1170, 440)
                ->save(public_path('upload/about_slider/' . $name));

            $imagePath = 'upload/about_slider/' . $name;
        }

        $slider->update([
            'slider_img' => $imagePath,
            'slider_title' => $request->slider_title,
            'description' => $request->description,
            'subtitle1' => $request->subtitle1,
            'subtitle2' => $request->subtitle2,
            'subtitle3' => $request->subtitle3,
            'subtitle4' => $request->subtitle4,
        ]);

        return redirect()->route('about.slider')->with([
            'message' => 'About Slider Updated Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function AboutSliderDelete($id)
    {
        $slider = AboutSlider::findOrFail($id);

        // Delete image file if exists
        if ($slider->slider_img && file_exists(public_path($slider->slider_img))) {
            unlink(public_path($slider->slider_img));
        }

        $slider->delete();

        return redirect()->route('about.slider')->with([
            'message' => 'About Slider Deleted Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function AboutSliderStatusInactive($id)
    {
        AboutSlider::findOrFail($id)->update(['status' => 0]);
        $notification = array(
            'message' => 'About Slider is Inactive',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function AboutSliderStatusActive($id)
    {
        AboutSlider::findOrFail($id)->update(['status' => 1]);
        $notification = array(
            'message' => 'About Slider is Active',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }


}
