<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceFaq;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;


class ServiceFaqController extends Controller
{
    public function serviceFaqView($id)
    {

        $service = Service::findOrFail($id);
        $service_faq =ServiceFaq::where('service_id', $id)->latest()->get();


        return view('backend.service.feq.view', compact('service','service_faq'));
    } // End Method

    public function store(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'service_id' => $request->service_id,
            'question' => $request->question,
            'answer' => $request->answer,
        ];

        // Handle optional image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = uniqid() . '.' . $image->getClientOriginalExtension();

            // Resize image using Intervention Image
            $uploadPath = public_path('upload/faq/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            Image::read($image)
                ->resize(770, 550) // optional, adjust size
                ->save($uploadPath . $name);

            $data['image_path'] = 'upload/faq/' . $name;
        }

        ServiceFaq::create($data);

        $notification = [
            'message' => 'FAQ Added Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);
    }

    public function update(Request $request, $id)
    {
        $faq = ServiceFaq::findOrFail($id);

        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'question' => $request->question,
            'answer' => $request->answer,
        ];

        // Image Update
        if ($request->hasFile('image')) {

            // Delete old image
            if ($faq->image_path && file_exists(public_path($faq->image_path))) {
                unlink(public_path($faq->image_path));
            }

            $image = $request->file('image');
            $name = uniqid() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('upload/faq'), $name);

            $data['image_path'] = 'upload/faq/' . $name;
        }

        $faq->update($data);

        return redirect()->back()->with([
            'message' => 'FAQ Updated Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function destroy($id)
    {
        $faq = ServiceFaq::findOrFail($id);

        // Delete image if exists
        if ($faq->image_path && file_exists(public_path($faq->image_path))) {
            unlink(public_path($faq->image_path));
        }

        $faq->delete();

        return redirect()->back()->with([
            'message' => 'FAQ Deleted Successfully',
            'alert-type' => 'success'
        ]);
    }
}
