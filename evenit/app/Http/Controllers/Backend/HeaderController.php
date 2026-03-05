<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Header;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class HeaderController extends Controller
{
    public function HeaderIndex()
    {
        $data = Header::first();
        return view('backend.header.index', compact('data'));
    }

    public function HeaderUpdate(Request $request)
    {
        // dd($request->all());
        $header_id = $request->id;

        $request->validate([
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'header_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $header = Header::find($header_id);
        $header->phone = $request->phone;
        $header->email = $request->email;
        $header->address = $request->address;

        if ($request->hasFile('header_logo')) {

            // Delete old image safely
            if ($header->header_logo && file_exists(public_path($header->header_logo))) {
                unlink(public_path($header->header_logo));
            }

            $file = $request->file('header_logo');

            // Create unique filename
            $name = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Resize and save
            Image::read($file)
                ->resize(179, 61)
                ->save(public_path('upload/header/' . $name));

            // Save path in database
            $header->header_logo = 'upload/header/' . $name;
        }
        if ($request->hasFile('logo')) {

            // Delete old image safely
            if ($header->logo && file_exists(public_path($header->logo))) {
                unlink(public_path($header->logo));
            }

            $file = $request->file('logo');

            // Create unique filename
            $filename = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Resize and save
            Image::read($file)
                ->resize(82, 82)
                ->save(public_path('upload/header/' . $filename));

            // Save path in database
            $header->logo = 'upload/header/' . $filename;
        }
        $header->save();

        $notification = array(
            'message' => 'Header Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('header.index')->with($notification);

    }
}
