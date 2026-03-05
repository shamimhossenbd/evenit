<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MultiImg;
use App\Models\Service;
use App\Models\ServiceFaq;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class ServiceController extends Controller
{
    public function serviceView()
    {
        $services = Service::latest()->get();
        return view('backend.service.view', compact('services'));
    }
    public function serviceCreate()
    {

        return view('backend.service.create');
    }



    public function serviceStore(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255|unique:services,title',
            'subtitle' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp',
            'service_image' => 'required|image|mimes:jpg,jpeg,png,webp',
            'service_manager_img' => 'required|image|mimes:jpg,jpeg,png,webp',
            'multi_img' => 'required|array|min:1',
            'multi_img.*' => 'image|mimes:jpg,jpeg,png,webp',
            'description' => 'nullable|string',
            'brochures_link' => 'nullable|url',
            'company_details_link' => 'nullable|url',
        ]);

        $uploadPath = public_path('upload/service');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $uploadedFiles = [];

        try {

            DB::beginTransaction();

            // Slug
            $baseSlug = Str::slug($request->title);
            $slug = $baseSlug;
            $counter = 1;

            while (Service::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            // Main image
            $image = $request->file('image');
            $mainName = Str::uuid() . '.' . $image->getClientOriginalExtension();

            Image::read($image)
                ->coverDown(770, 550)
                ->save($uploadPath . '/' . $mainName);

            $uploadedFiles[] = 'upload/service/' . $mainName;

            if ($request->file('service_image')) {
                $image = $request->file('service_image');
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                Image::read($image)->resize(1920, 400)->save('upload/service/' . $name_gen);
                $save_url = 'upload/service/' . $name_gen;

            }
            if ($request->file('service_manager_img')) {
                $image = $request->file('service_manager_img');
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                Image::read($image)->resize(150, 150)->save('upload/service/' . $name_gen);
                $save_url_manager = 'upload/service/' . $name_gen;

            }


            $service = Service::create([
                'title' => $request->title,
                'slug' => $slug,
                'subtitle' => $request->subtitle,
                'description' => $request->description,
                'brochures_link' => $request->brochures_link,
                'company_details_link' => $request->company_details_link,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'designation' => $request->designation,
                'faq_title' => $request->faq_title,
                'faq_description' => $request->faq_title,
                'team_title' => $request->team_title,
                'team_description' => $request->team_description,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords,
                'icon' => $request->icon,
                'image' => 'upload/service/' . $mainName,
                'service_image' =>  $save_url,
                'service_manager_img' =>  $save_url_manager,
                'status' => 1,
            ]);

            // Multi images
            foreach ($request->file('multi_img') as $img) {

                $multiName = Str::uuid() . '.' . $img->getClientOriginalExtension();

                Image::read($img)
                    ->coverDown(770, 550)
                    ->save($uploadPath . '/' . $multiName);

                $uploadedFiles[] = 'upload/service/' . $multiName;

                MultiImg::create([
                    'service_id' => $service->id,
                    'photo_name' => 'upload/service/' . $multiName,
                ]);
            }

            DB::commit();
            return redirect()->route('service.view')
                ->with('success', 'Service Created Successfully');

        } catch (\Exception $e) {

            DB::rollBack();

            foreach ($uploadedFiles as $file) {
                if (file_exists(public_path($file))) {
                    unlink(public_path($file));
                }
            }

            return back()->with('error', 'Something went wrong!');
        }


    }

    public function serviceEdit($id)
    {
        $service = Service::findOrFail($id);
        $multiImgs = MultiImg::where('service_id', $id)->get();
        return view('backend.service.edit', compact('service','multiImgs'));
    }

    public function ServiceDataUpdate(Request $request)
    {
        $service_id = $request->id;

        $request->validate([
            'title' => 'required|string|max:255|unique:services,title,' . $service_id,
            'subtitle' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_manager_img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $service = Service::findOrFail($service_id);

        /* ==============================
       UNIQUE SLUG
    ============================== */
        $baseSlug = Str::slug($request->title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Service::where('slug', $slug)
            ->where('id', '!=', $service_id)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        /* ==============================
       IMAGE UPDATE
    ============================== */

        // Default = Old Image
        $image_url = $service->image;
        $save_url = $service->service_image;
        $save_url_manager = $service->service_manager_img;

        // Main Image
        if ($request->hasFile('image')) {

            if (!empty($service->image) && file_exists(public_path($service->image))) {
                unlink(public_path($service->image));
            }

            $image = $request->file('image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::read($image)->resize(770, 550)->save(public_path('upload/service/' . $name_gen));

            $image_url = 'upload/service/' . $name_gen;
        }

        // Banner Image
        if ($request->hasFile('service_image')) {

            if (!empty($service->service_image) && file_exists(public_path($service->service_image))) {
                unlink(public_path($service->service_image));
            }

            $image = $request->file('service_image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::read($image)->resize(1920, 400)->save(public_path('upload/service/' . $name_gen));

            $save_url = 'upload/service/' . $name_gen;
        }

        // Manager Image
        if ($request->hasFile('service_manager_img')) {

            if (!empty($service->service_manager_img) && file_exists(public_path($service->service_manager_img))) {
                unlink(public_path($service->service_manager_img));
            }

            $image = $request->file('service_manager_img');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::read($image)->resize(150, 150)->save(public_path('upload/service/' . $name_gen));

            $save_url_manager = 'upload/service/' . $name_gen;
        }

        /* ==============================
       UPDATE DATA
    ============================== */

        $service->update([
            'title' => $request->title,
            'slug' => $slug,
            'subtitle' => $request->subtitle,
            'icon' => $request->icon,
            'meta_keywords' => $request->meta_keywords,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'description' => $request->description,
            'brochures_link' => $request->brochures_link,
            'company_details_link' => $request->company_details_link,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'designation' => $request->designation,
            'faq_title' => $request->faq_title,
            'faq_description' => $request->faq_description,
            'team_title' => $request->team_title,
            'team_description' => $request->team_description,
            'image' => $image_url,
            'service_image' => $save_url,
            'service_manager_img' => $save_url_manager,
        ]);

        return redirect()->back()->with([
            'message' => 'Service Updated Successfully',
            'alert-type' => 'success'
        ]);
    }

    public function MultiImageUpdate(Request $request)
    {
        $request->validate([
            'multi_img.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'new_multi_img.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {

            $service_id = $request->service_id;

            // Ensure folder exists
            $uploadPath = public_path('upload/service');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // ----------- Update Existing Images -----------
            if ($request->multi_img) {

                foreach ($request->multi_img as $id => $img) {

                    if ($img) {

                        $multiImage = MultiImg::findOrFail($id);

                        // Upload new image first
                        $imgName = hexdec(uniqid()) . '.' . $img->getClientOriginalExtension();
                        $img->move($uploadPath, $imgName);

                        $newPath = 'upload/service/' . $imgName;

                        // Delete old image AFTER successful upload
                        if ($multiImage->photo_name && file_exists(public_path($multiImage->photo_name))) {
                            unlink(public_path($multiImage->photo_name));
                        }

                        // Update DB
                        $multiImage->update([
                            'photo_name' => $newPath,
                        ]);
                    }
                }
            }

            // ----------- Insert New Images -----------
            if ($request->hasFile('new_multi_img')) {

                foreach ($request->file('new_multi_img') as $img) {

                    $imgName = hexdec(uniqid()) . '.' . $img->getClientOriginalExtension();
                    $img->move($uploadPath, $imgName);

                    MultiImg::create([
                        'service_id' => $service_id,
                        'photo_name' => 'upload/service/' . $imgName,
                    ]);
                }
            }

            return redirect()->back()->with([
                'message' => 'Images Updated Successfully',
                'alert-type' => 'success'
            ]);


        } catch (\Exception $e) {

            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    // public function ThumbnailImageUpdate(Request $request)
    // {
    //     //  dd($request->all());
    //     $request->validate([
    //         'image' => 'required|image|mimes:jpg,jpeg,png,webp',
    //     ]);

    //     try {

    //         $service = Service::findOrFail($request->id);

    //         // -------- New Image Upload --------
    //         if ($request->image) {

    //             $image = $request->file('image');
    //             // -------- Delete Old Image (After Successful Upload) --------
    //             if ($service->image && file_exists(public_path($service->image))) {
    //                 unlink(public_path($service->image));
    //             }
    //             $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();

    //             $save_path = 'upload/service/' . $name_gen;

    //             Image::read($image)
    //                 ->coverDown(770, 550)
    //                 ->save(public_path($save_path));



    //             // -------- Update Database --------
    //             $service->update([
    //                 'image' => $save_path,
    //             ]);

    //             return redirect()->back()->with([
    //                 'message' => 'Service Image Thumbnail Updated Successfully',
    //                 'alert-type' => 'success'
    //             ]);
    //         }else{
    //             return redirect()->back()->with([
    //                 'message' => 'Something went wrong! ',
    //                 'alert-type' => 'error'
    //             ]);


    //         }
    //     } catch (\Exception $e) {

    //         return redirect()->back()->with([
    //             'message' => 'Something went wrong!',
    //             'alert-type' => 'error'
    //         ]);
    //     }
    // }


    public function MultiImageDelete($id)
    {
        try {

            $img = MultiImg::findOrFail($id);

            if ($img->photo_name && file_exists(public_path($img->photo_name))) {
                unlink(public_path($img->photo_name));
            }

            $img->delete();

            return redirect()->back()->with('success', 'Image Deleted Successfully');
        } catch (\Exception $e) {

            return redirect()->back()->with('error', 'Something went wrong');
        }
    }


    public function serviceDelete($id)
    {
        $service = Service::findOrFail($id);

        $branchAssigned = ServiceFaq::where('service_id', $id)->exists();
        if ($branchAssigned) {
            $notification = [
                'message' => 'Faq has assigned students and cannot be deleted',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }

        // -------- Delete Main Image --------
        if ($service->image && file_exists(public_path($service->image))) {
            unlink(public_path($service->image));
        }
        // -------- Delete Main Image --------
        if ($service->service_image && file_exists(public_path($service->service_image))) {
            unlink(public_path($service->service_image));
        }
        // -------- Delete Main Image --------
        if ($service->service_manager_img && file_exists(public_path($service->service_manager_img))) {
            unlink(public_path($service->service_manager_img));
        }

        // -------- Delete Multiple Images --------
        $images = MultiImg::where('service_id', $id)->get();

        foreach ($images as $img) {
            if ($img->photo_name && file_exists(public_path($img->photo_name))) {
                unlink(public_path($img->photo_name));
            }
        }

        // DB থেকে সব multi image delete
        MultiImg::where('service_id', $id)->delete();

        // শেষে service delete
        $service->delete();

        $notification = array(
            'message' => 'Service Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function serviceStatusInactive($id)
    {
        Service::findOrFail($id)->update(['status' => 0]);
        $notification = array(
            'message' => 'Service is Inactive',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function serviceStatusActive($id)
    {
        Service::findOrFail($id)->update(['status' => 1]);
        $notification = array(
            'message' => 'Service is Active',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
