<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Support\Facades\File;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::latest()->paginate(10);
        return view('admin.layouts.pages.comments.index', compact('comments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'comment_text' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/comments'), $imageName);
            $imagePath = 'uploads/comments/' . $imageName;
        }

        Comment::create([
            'name' => $request->name,
            'email' => $request->email,
            'comment_text' => $request->comment_text,
            'image' => $imagePath,
            'blog_id' => $request->blog_id,
        ]);

        return back()->with('message', 'Comment submitted successfully!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment->image && file_exists(public_path($comment->image))) {
            File::delete(public_path($comment->image));
        }
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }
}
