<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::latest()->get();
        return view('admin.layouts.pages.branch.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.layouts.pages.branch.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_name' => 'required|string|max:255',
            'address'     => 'required|string|max:255',
            'mobile'      => 'required|string|max:20',
            'whatsapp'    => 'nullable|string|max:20',
            'telephone'   => 'nullable|string|max:20',
            'email'       => 'required|email|max:255',
        ]);

        Branch::create([
            'branch_name' => $request->branch_name,
            'address'     => $request->address,
            'mobile'      => $request->mobile,
            'whatsapp'    => $request->whatsapp,
            'telephone'   => $request->telephone,
            'email'       => $request->email,
            'is_active'   => $request->is_active,
        ]);

        Toastr::success('Branch created successfully.');
        return redirect()->back();
    }

    public function show(Branch $branch)
    {
        //
    }

    public function edit(Branch $branch)
    {
        return view('admin.layouts.pages.branch.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'branch_name' => 'required|string|max:255',
            'address'     => 'required|string|max:255',
            'mobile'      => 'required|string|max:20',
            'whatsapp'    => 'nullable|string|max:20',
            'telephone'   => 'nullable|string|max:20',
            'email'       => 'required|email|max:255',
        ]);

        $branch->update([
            'branch_name' => $request->branch_name,
            'address'     => $request->address,
            'mobile'      => $request->mobile,
            'whatsapp'    => $request->whatsapp,
            'telephone'   => $request->telephone,
            'email'       => $request->email,
            'is_active'   => $request->is_active,
        ]);

        Toastr::success('Branch info updated successfully.');
        return redirect()->route('branch.index');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();

        Toastr::success('Branch deleted successfully.');
        return redirect()->route('branch.index');
    }
}
