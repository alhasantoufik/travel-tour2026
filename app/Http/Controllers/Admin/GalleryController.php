<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::all();
        return view('admin.layouts.pages.image-gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.layouts.pages.image-gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $galleryImage = $this->galleryImage($image);

                Gallery::create([
                    'title' => $request->title,
                    'image' => $galleryImage,
                    'is_active' => $request->is_active,
                ]);
            }
        }

        Toastr::success('Gallery images added successfully.');
        return redirect()->back();
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $gallery = Gallery::find($id);
        return view('admin.layouts.pages.image-gallery.edit', compact('gallery'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $gallery = Gallery::find($id);
        $newImage = $this->galleryImage($request->file('image'));
//        dd($request->file('image'));
        if ($newImage) {
            $oldImagePath = public_path($gallery->image);
            if ($gallery->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $gallery->image = $newImage;
        }

        $gallery->update([
            'title' => $request->title,
            'image' => $gallery->image,
            'is_active' => $request->is_active,
        ]);

        Toastr::success('Gallery image updated successfully.');
        return redirect()->route('image-gallery.index');
    }

    public function destroy(string $id)
    {
        $gallery = Gallery::find($id);
        if ($gallery) {
            $oldImagePath = public_path($gallery->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $gallery->delete();
        }

        Toastr::success('Gallery image deleted successfully.');
        return redirect()->route('image-gallery.index');
    }

    private function galleryImage($image)
    {
        if ($image) {
            $img = Image::read($image);
            $imageName = time() . '-' . $image->getClientOriginalName();
            $destinationPath = public_path('uploads/image-gallery/');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $img->save($destinationPath . $imageName);
            return 'uploads/image-gallery/' . $imageName;
        }

        return null;
    }

}
