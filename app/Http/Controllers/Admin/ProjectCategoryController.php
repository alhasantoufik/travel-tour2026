<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateCategoryRequest;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;

class ProjectCategoryController extends Controller
{
    public function index(){
        $categories = ProjectCategory::latest()->get();
        return view('admin.layouts.pages.project-category.index', compact('categories'));
    }

    public function store(Request $request){

        $request->validate([
            'category_name' => 'required|string|max:255|unique:project_categories,category_name',
            'slug'          => 'nullable|string|max:255|unique:project_categories,slug',
        ]);

        ProjectCategory::create([
            'category_name' => $request->category_name,
            'slug' => Str::slug($request->category_name)
        ]);

        Toastr::success('Project category added successfully.');
        return redirect()->back();
    }

    public function update(UpdateCategoryRequest $request, $id){

        $request->validate([
            'category_name' => 'required|string|max:255|unique:project_categories,category_name',
            'slug'          => 'nullable|string|max:255|unique:project_categories,slug',
        ]);

        $category = ProjectCategory::find($id);
        $category->update([
            'category_name' => $request->category_name,
            'slug' => Str::slug($request->category_name)
        ]);

        Toastr::success('Project category updated successfully.');
        return redirect()->back();
    }

    public function destroy($id){
        $category = ProjectCategory::find($id);
        $category->delete();

        Toastr::success('Project category deleted successfully.');
        return redirect()->back();
    }
}
