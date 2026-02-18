<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopDestination;
use Illuminate\Http\Request;

class TopDestinationController extends Controller
{
    public function index()
    {
        $destinations = TopDestination::latest()->get();
        return view('admin.top_destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.top_destinations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/top_destination'), $imageName);
            $data['image'] = 'uploads/top_destination/' . $imageName;
        }

        TopDestination::create($data);

        return redirect()->route('top-destinations.index')->with('success', 'Top destination added successfully!');
    }

    public function edit(TopDestination $topDestination)
    {
        return view('admin.top_destinations.edit', compact('topDestination'));
    }

    public function update(Request $request, TopDestination $topDestination)
    {
        $request->validate([
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // delete old image
            if ($topDestination->image && file_exists(public_path($topDestination->image))) {
                unlink(public_path($topDestination->image));
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/top_destination'), $imageName);
            $data['image'] = 'uploads/top_destination/' . $imageName;
        }

        $topDestination->update($data);

        return redirect()->route('top-destinations.index')->with('success', 'Top destination updated successfully!');
    }

    public function destroy(TopDestination $topDestination)
    {
        if ($topDestination->image && file_exists(public_path($topDestination->image))) {
            unlink(public_path($topDestination->image));
        }

        $topDestination->delete();

        return redirect()->route('top-destinations.index')->with('success', 'Top destination deleted successfully!');
    }
}
