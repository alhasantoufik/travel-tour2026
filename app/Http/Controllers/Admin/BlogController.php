<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('admin.layouts.pages.blog.index', compact('blogs'));
    }

    public function create()
    {
        $categories = ProjectCategory::all();
        return view('admin.layouts.pages.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'nullable|string|max:100',
            'title'        => 'required|string|max:255',
            'blog_content' => 'required|string|min:10',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'    => 'required|integer|in:0,1',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();
            $imagePath = 'uploads/blogs/' . $imageName;
            $image->move(public_path('uploads/blogs'), $imageName);
        }

        Blog::create([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'blog_content' => $request->blog_content,
            'image'        => $imagePath,
            'is_active'    => $request->is_active,
        ]);

        Toastr::success('Blog post created successfully.');
        return redirect()->back();
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = ProjectCategory::all();

        return view('admin.layouts.pages.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'  => 'nullable|string|max:100',
            'title'        => 'required|string|max:255',
            'blog_content' => 'required|string|min:10',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'    => 'required|integer|in:0,1',
        ]);

        $blog = Blog::findOrFail($id);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($blog->image && File::exists(public_path($blog->image))) {
                File::delete(public_path($blog->image));
            }

            $image = $request->file('image');
            $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();
            $imagePath = 'uploads/blogs/' . $imageName;
            $image->move(public_path('uploads/blogs'), $imageName);
        } else {
            $imagePath = $blog->image;
        }

        $blog->update([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'blog_content' => $request->blog_content,
            'image'        => $imagePath,
            'is_active'    => $request->is_active
        ]);

        Toastr::success('Blog post updated successfully.');
        return redirect()->route('blog.index');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image && File::exists(public_path($blog->image))) {
            File::delete(public_path($blog->image));
        }

        $blog->delete();

        Toastr::success('Blog post deleted successfully.');
        return redirect()->route('blog.index');
    }
}
