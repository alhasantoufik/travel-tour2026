<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricePlan;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class PricePlanController extends Controller
{
    public function index()
    {
        $pricePlans = PricePlan::latest()->get();
        return view('admin.layouts.pages.price-plan.index', compact('pricePlans'));
    }

    public function create()
    {
        return view('admin.layouts.pages.price-plan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'price'            => 'required|string|min:0',
            'billing_cycle'    => 'required|string|max:255',
            'feature_keys'     => 'required|array|min:1',
            'feature_keys.*'   => 'required|string|max:255',
            'feature_values'   => 'required|array|min:1',
            'feature_values.*' => 'required|string|max:255',
        ]);

        $features = [];
        foreach ($request->feature_keys as $index => $key) {
            if ($key && isset($request->feature_values[$index])) {
                $features[$key] = $request->feature_values[$index];
            }
        }

        PricePlan::create([
            'name' => $request->name,
            'price' => $request->price,
            'billing_cycle' => $request->billing_cycle,
            'is_active' => $request->is_active,
            'features' => json_encode($features),
        ]);


        Toastr::success('Pricing plan added successfully.');
        return redirect()->route('price-plan.index');
    }

    public function show(PricePlan $pricePlan)
    {
        //
    }

    public function edit(PricePlan $pricePlan)
    {
        $pricePlan->features = json_decode($pricePlan->features, true);
        return view('admin.layouts.pages.price-plan.edit', compact('pricePlan'));
    }

    public function update(Request $request, PricePlan $pricePlan)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'price'            => 'required|string|min:0',
            'billing_cycle'    => 'required|string|max:255',
            'feature_keys'     => 'required|array|min:1',
            'feature_keys.*'   => 'required|string|max:255',
            'feature_values'   => 'required|array|min:1',
            'feature_values.*' => 'required|string|max:255',
        ]);

        $features = [];
        foreach ($request->feature_keys as $index => $key) {
            if ($key && isset($request->feature_values[$index])) {
                $features[$key] = $request->feature_values[$index];
            }
        }

        \Log::info('Updating price plan:', [
            'features' => $features,
            'request_data' => $request->all()
        ]);

        $pricePlan->update([
            'name'          => $request->name,
            'price'         => $request->price,
            'billing_cycle' => $request->billing_cycle,
            'is_active'     => $request->is_active,
            'features'      => json_encode($features),
        ]);

        Toastr::success('Pricing plan updated successfully.');
        return redirect()->route('price-plan.index');
    }

    public function destroy(PricePlan $pricePlan)
    {
        $pricePlan->delete();

        Toastr::success('Pricing plan deleted successfully.');
        return back();
    }
}
