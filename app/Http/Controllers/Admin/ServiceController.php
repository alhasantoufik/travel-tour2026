<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('admin.layouts.pages.service.index', compact('services'));
    }

    public function create()
    {
        return view('admin.layouts.pages.service.create');
    }

    public function store(Request $request)
    {
        $addServiceImage = $this->serviceImage($request);

        $request->validate([
            'service_title' => 'required|string|max:255',
            'description'   => 'required|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active'     => 'required|boolean',
            'icon_class'    => 'nullable|string|max:255',
            'counter_text'  => 'nullable|numeric',
        ]);

        Service::create([
            'service_title' => $request->service_title,
            'description'   => $request->description,
            'image'         => $addServiceImage,
            'is_active'     => $request->is_active,
            'icon_class'    => $request->icon_class,
            'counter_text'  => $request->counter_text,
        ]);

        Toastr::success('Service added successfully.');
        return redirect()->route('service.index');

    }

    public function edit(string $id)
    {
        $service = Service::find($id);
        return view('admin.layouts.pages.service.edit', compact('service'));
    }

    public function update(Request $request, string $id)
    {
        $service         = Service::find($id);
        $serviceNewImage = $this->serviceImage($request);
        if ($serviceNewImage) {
            if (! empty($service->image)) {
                $oldImagePath = public_path($service->image);
                if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $service->image = $serviceNewImage;
        }

        $request->validate([
            'service_title' => 'required|string|max:255',
            'description'   => 'required|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active'     => 'required|boolean',
            'icon_class'    => 'nullable|string|max:255',
            'counter_text'  => 'nullable|numeric',
        ]);

        $service->update([
            'service_title' => $request->service_title,
            'description'   => $request->description,
            'image'         => $service->image,
            'is_active'     => $request->is_active,
            'icon_class'    => $request->icon_class,
            'counter_text'  => $request->counter_text,
        ]);

        Toastr::success('Service info updated successfully.');
        return redirect()->route('service.index');
    }

    public function destroy(string $id)
    {
        $service = Service::find($id);

        if ($service) {
            $oldImagePath = public_path($service->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $service->delete();
        Toastr::success('Service deleted successfully.');
        return redirect()->route('service.index');
    }

    private function serviceImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $image           = Image::read($request->file('image'));
            $imageName       = time() . '-' . $request->file('image')->getClientOriginalName();
            $destinationPath = public_path('uploads/service_images/');
            $image->save($destinationPath . $imageName);
            return 'uploads/service_images/' . $imageName;
        }
        return null;
    }
}
