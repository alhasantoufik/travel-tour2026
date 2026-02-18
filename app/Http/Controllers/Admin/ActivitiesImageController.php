<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivitiesImage;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class ActivitiesImageController extends Controller
{
    public function index()
    {
        $activities_images = ActivitiesImage::all();
        return view('admin.layouts.pages.activity-image.index', compact('activities_images'));
    }

    public function create()
    {
        return view('admin.layouts.pages.activity-image.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $activityImage = $this->activityImage($image);

                ActivitiesImage::create([
                    'title' => $request->title,
                    'image' => $activityImage,
                    'is_active' => $request->is_active,
                ]);
            }
        }

        Toastr::success('Activity images added successfully.');
        return redirect()->back();
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $activities_image = ActivitiesImage::find($id);
        return view('admin.layouts.pages.activity-image.edit', compact('activities_image'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $activities_image = ActivitiesImage::find($id);
        $newImage = $this->activityImage($request->file('image'));
        if ($newImage) {
            $oldImagePath = public_path($activities_image->image);
            if ($activities_image->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $activities_image->image = $newImage;
        }

        $activities_image->update([
            'title' => $request->title,
            'image' => $activities_image->image,
            'is_active' => $request->is_active,
        ]);

        Toastr::success('Activity image updated successfully.');
        return redirect()->route('activity-image.index');
    }

    public function destroy(string $id)
    {
        $activities_image = ActivitiesImage::find($id);
        if ($activities_image) {
            $oldImagePath = public_path($activities_image->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $activities_image->delete();
        }

        Toastr::success('Activity image deleted successfully.');
        return redirect()->route('activity-image.index');
    }

    private function activityImage($image)
    {
        if ($image) {
            $img = Image::read($image);
            $imageName = time() . '-' . $image->getClientOriginalName();
            $destinationPath = public_path('uploads/activity-image/');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $img->save($destinationPath . $imageName);
            return 'uploads/activity-image/' . $imageName;
        }

        return null;
    }
}
