<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceItem;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;

class ServiceItemController extends Controller
{

    public function index()
    {
        $serviceItems = ServiceItem::with('service')->where('is_active', 1)->latest()->get();
        return view('admin.layouts.pages.service-item.index', compact('serviceItems'));
    }

    public function create()
    {
        $services = Service::where('is_active', 1)->latest()->get();
        return view('admin.layouts.pages.service-item.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id'  => 'required|exists:services,id',
            'title'       => 'required|string|max:255',
            'button_name' => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'duration' => 'required',
            'description' => 'required',
            'amount' => 'required'
        ]);

        $serviceItemImage = $this->serviceItemImage($request);

        ServiceItem::create([
            'service_id'  => $request->service_id,
            'title'       => $request->title,
            'button_name' => $request->button_name,
            'image'       => $serviceItemImage,
            'is_active'   => $request->is_active,
            'duration' => $request->duration,
            'description' => $request->description,
            'amount' => $request->amount
        ]);

        Toastr::success('Service item added successfully.');
        return redirect()->route('service-item.index');
    }

    public function show(ServiceItem $serviceItem)
    {
        //
    }

    public function edit(ServiceItem $serviceItem)
    {
        $services = Service::where('is_active', 1)->latest()->get();
        return view('admin.layouts.pages.service-item.edit', compact('services', 'serviceItem'));
    }

    public function update(Request $request, ServiceItem $serviceItem)
    {
        $request->validate([
            'service_id'  => 'required|exists:services,id',
            'title'       => 'required|string|max:255',
            'button_name' => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'duration' => 'required',
            'description' => 'required',
            'amount' => 'required'
        ]);

        $newImage = $this->serviceItemImage($request);
        if ($newImage) {
            $oldImagePath = public_path($serviceItem->image);
            if ($serviceItem->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $serviceItem->image = $newImage;
        }

        $serviceItem->update([
            'service_id'  => $request->service_id,
            'title'       => $request->title,
            'button_name' => $request->button_name,
            'image'       => $serviceItem->image,
            'is_active'   => $request->is_active,
            'duration' => $request->duration,
            'description' => $request->description,
            'amount' => $request->amount
        ]);

        Toastr::success('Service item updated successfully.');
        return redirect()->route('service-item.index');
    }

    public function destroy(ServiceItem $serviceItem)
    {
        if ($serviceItem) {
            $oldImagePath = public_path($serviceItem->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $serviceItem->delete();

        Toastr::success('Service Item deleted successfully.');
        return redirect()->route('service-item.index');
    }

    private function serviceItemImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $image           = Image::read($request->file('image'));
            $imageName       = time() . '-' . $request->file('image')->getClientOriginalName();
            $destinationPath = public_path('uploads/service_item_image/');

            if (! File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $image->resize(635, 751, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $image->save($destinationPath . $imageName);

            return 'uploads/service_item_image/' . $imageName;
        }

        return null;
    }
}
