<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Models\IndustryProduction;

class IndustryProductionController extends Controller
{
    public function index()
    {
        $industry_productions = IndustryProduction::all();
        return view('admin.layouts.pages.industry-production.index', compact('industry_productions'));
    }

    public function create()
    {
        return view('admin.layouts.pages.industry-production.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'icon_class'  => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        IndustryProduction::create($request->only('icon_class', 'title', 'description'));

        Toastr::success('Created successfully.');
        return redirect()->back();
    }

    public function edit($id)
    {
        $industry_production = IndustryProduction::findOrFail($id);
        return view('admin.layouts.pages.industry-production.edit', compact('industry_production'));
    }

    public function update(Request $request, $id)
    {
        $industry_production = IndustryProduction::findOrFail($id);

        $request->validate([
            'icon_class'  => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $industry_production->update($request->only('icon_class', 'title', 'description'));

        Toastr::success('Updated successfully.');
        return redirect()->back();
    }

    public function destroy($id)
    {
        IndustryProduction::findOrFail($id)->delete();

        Toastr::success('Deleted successfully.');
        return redirect()->back();
    }
}
