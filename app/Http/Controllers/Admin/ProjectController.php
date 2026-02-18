<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use Intervention\Image\Laravel\Facades\Image;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('category')->get();
        return view('admin.layouts.pages.project.index', compact('projects'));
    }

    public function create()
    {
        $categories = ProjectCategory::get(['id', 'category_name']);
        return view('admin.layouts.pages.project.create', compact('categories'));
    }

    public function store(StoreProjectRequest $request)
    {
        $images = $this->uploadProjectImages($request);

        Project::create([
            'category_id'      => $request->category_id,
            'project_code'     => $request->project_code,
            'project_title'    => $request->project_title,
            'project_slug'     => Str::slug($request->project_title),
            'client_name'      => $request->client_name,
            'contact_number'   => $request->contact_number,
            'location'         => $request->location,
            'progress_percent' => $request->progress_percent,
            'status'           => $request->status,
            'start_date'       => $request->start_date,
            'completed_at'     => $request->completed_at,
            'description'      => $request->description,
            'image_one'        => $images['image_one'],
            'image_two'        => $images['image_two'],
            'image_three'      => $images['image_three'],
            'image_four'       => $images['image_four'],
            'is_active'        => $request->is_active,
        ]);

        Toastr::success('Project added successfully.');
        return redirect()->back();
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $project_slug)
    {
        $categories = ProjectCategory::get(['id', 'category_name']);
        $project = Project::where('project_slug', $project_slug)->firstOrFail();
        return view('admin.layouts.pages.project.edit', compact('categories', 'project'));
    }

    public function update(UpdateProjectRequest $request, string $project_slug)
    {
        $project = Project::withTrashed()->where('project_slug', $project_slug)->firstOrFail();
        $images = $this->uploadProjectImages($request, $project);

        $project->update([
            'category_id'      => $request->category_id,
            'project_code'     => $request->project_code,
            'project_title'    => $request->project_title,
            'project_slug'     => Str::slug($request->project_title),
            'client_name'      => $request->client_name,
            'contact_number'   => $request->contact_number,
            'location'         => $request->location,
            'progress_percent' => $request->progress_percent,
            'status'           => $request->status,
            'start_date'       => $request->start_date,
            'completed_at'     => $request->completed_at,
            'description'      => $request->description,
            'image_one'        => $images['image_one'] ?? $project->image_one,
            'image_two'        => $images['image_two'] ?? $project->image_two,
            'image_three'      => $images['image_three'] ?? $project->image_three,
            'image_four'       => $images['image_four'] ?? $project->image_four,
            'is_active'        => $request->is_active,
        ]);

        Toastr::success('Project updated successfully.');
        return redirect()->route('project.index');
    }

    private function uploadProjectImages(Request $request, $existingProject = null)
    {
        $fields = [
            'image_one',
            'image_two',
            'image_three',
            'image_four',
        ];

        $imagePaths = [];

        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if exists
                if ($existingProject && !empty($existingProject->$field)) {
                    $oldPath = public_path($existingProject->$field);
                    if (file_exists($oldPath) && is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $image = Image::read($request->file($field));
                $imageName = time() . '-' . $request->file($field)->getClientOriginalName();
                $destinationPath = public_path('uploads/project_image/');

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                $image->save($destinationPath . $imageName);
                $imagePaths[$field] = 'uploads/project_image/' . $imageName;
            } else {
                $imagePaths[$field] = $existingProject->$field ?? null;
            }
        }

        return $imagePaths;
    }

    public function destroy(string $project_slug)
    {
        $project = Project::where('project_slug', $project_slug)->firstOrFail();

        $imageFields = [
            'image_one',
            'image_two',
            'image_three',
            'image_four',
        ];

        foreach ($imageFields as $field) {
            $imagePath = public_path($project->$field);
            if (!empty($project->$field) && file_exists($imagePath) && is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        $project->delete();

        Toastr::success('Project deleted successfully.');
        return redirect()->route('project.index');
    }

}
