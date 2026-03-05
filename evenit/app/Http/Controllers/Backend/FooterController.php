<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FooterBottom;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class FooterController extends Controller
{
    public function FooterBottomIndex()
    {
        $footer_bottom = FooterBottom::find(1);
        return view('backend.footer_bottom.footer_bottom_index', compact('footer_bottom'));
    }
    public function FooterBottomUpdate(Request $request)
    {
        $footer_bottom_id = $request->id;

        $request->validate([
            'facebook_link' => 'nullable|url',
            'twitter_link' => 'nullable|url',
            'instagram_link' => 'nullable|url',
            'youtube_link' => 'nullable|url',
            'footer_logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $footer_bottom = FooterBottom::find($footer_bottom_id);
        $footer_bottom->facebook_link = $request->facebook_link;
        $footer_bottom->twitter_link = $request->twitter_link;
        $footer_bottom->instagram_link = $request->instagram_link;
        $footer_bottom->youtube_link = $request->youtube_link;

        if ($request->hasFile('footer_logo')) {

            // Delete old image if exists
            if ($footer_bottom->footer_logo && file_exists(public_path($footer_bottom->footer_logo))) {
                unlink(public_path($footer_bottom->footer_logo));
            }

            $file = $request->file('footer_logo');
            $filename = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            Image::read($file)
                ->resize(82, 82)
                ->save(public_path('upload/footer/' . $filename));

            $footer_bottom->footer_logo = 'upload/footer/' . $filename;
        }

        $footer_bottom->save();

        $notification = array(
            'message' => 'Footer Bottom Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('footer.bottom.index')->with($notification);
    }
}
