<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\File;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        return view('admin.layouts.pages.brand.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.layouts.pages.brand.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_name' => 'nullable|string|max:255',
            'image'      => 'required|image|mimes:jpeg,png,jpg,gif|max:40',
        ]);

        $brandImage = $this->brandImage($request);

        Brand::create([
            'brand_name' => $request->brand_name,
            'image'      => $brandImage,
            'is_active'  => $request->is_active,
        ]);

        Toastr::success('Brand added successfully.');
        return redirect()->back();

    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $brand = Brand::find($id);
        return view('admin.layouts.pages.brand.edit', compact('brand'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:60',
        ]);

        $brand = Brand::find($id);
        $newImage = $this->brandImage($request);
        if ($newImage) {
            $oldImagePath = public_path($brand->image);
            if ($brand->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $brand->image = $newImage;
        }

        $brand->update([
            'brand_name' => $request->brand_name,
            'image'      => $brand->image,
            'is_active'  => $request->is_active,
        ]);

        Toastr::success('Brand updated successfully.');
        return redirect()->route('brand.index');
    }

    public function destroy(string $id)
    {
        $brand = Brand::find($id);
        if ($brand) {
            $oldImagePath = public_path($brand->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $brand->delete();
        Toastr::success('Brand deleted successfully.');
        return redirect()->route('brand.index');
    }

    private function brandImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $image = Image::read($request->file('image'));
            $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            $destinationPath = public_path('uploads/brand_image/');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // recursive = true
            }

            $image->save($destinationPath . $imageName);

            return 'uploads/brand_image/' . $imageName;
        }

        return null;
    }

}
