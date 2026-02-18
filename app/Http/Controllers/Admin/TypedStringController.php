<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Models\TypedText;

class TypedStringController extends Controller
{
    public function index()
    {
        $strings = TypedText::latest()->get();
        return view('admin.layouts.pages.typed-strings.index', compact('strings'));
    }
    public function create()
    {
        return view('admin.layouts.pages.typed-strings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        TypedText::create([
            'text' => $request->text,
            'is_active' => $request->is_active,
        ]);

        Toastr::success('Typed string added successfully.');
        return redirect()->route('typed-text.create');
    }

    public function edit($id)
    {
        $string = TypedText::findOrFail($id);
        return view('admin.layouts.pages.typed-strings.edit', compact('string'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'text' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $typedString = TypedText::findOrFail($id);

        $typedString->update([
            'text' => $request->text,
            'is_active' => $request->is_active,
        ]);

        Toastr::success('Typed string updated successfully.');
        return redirect()->route('typed-text.index');
    }

    public function destroy($id)
    {
        $typedString = TypedText::findOrFail($id);
        $typedString->delete();

        Toastr::success('Typed string deleted successfully.');
        return redirect()->route('typed-text.index');
    }
}
