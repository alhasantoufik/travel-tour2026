<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use File;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::latest()->paginate(10);
        return view('admin.payment_methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('admin.payment_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'swift' => 'required|string|max:255',
            'routing_number' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = $request->except('logo');

        // Logo Upload
        if ($request->hasFile('logo')) {

            $uploadPath = public_path('uploads/payment_logo');

            // Folder না থাকলে create করবে
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0777, true, true);
            }

            $file = $request->file('logo');
            $fileName = time() . '_' . Str::slug($request->bank_name) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);

            $data['logo'] = 'uploads/payment_logo/' . $fileName;
        }

        PaymentMethod::create($data);

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment Method Created Successfully');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('admin.payment_methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'swift' => 'required|string|max:255',
            'routing_number' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {

            // পুরানো logo delete
            if ($paymentMethod->logo && file_exists(public_path($paymentMethod->logo))) {
                unlink(public_path($paymentMethod->logo));
            }

            $uploadPath = public_path('uploads/payment_logo');

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0777, true, true);
            }

            $file = $request->file('logo');
            $fileName = time() . '_' . Str::slug($request->bank_name) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);

            $data['logo'] = 'uploads/payment_logo/' . $fileName;
        }

        $paymentMethod->update($data);

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment Method Updated Successfully');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->logo && file_exists(public_path($paymentMethod->logo))) {
            unlink(public_path($paymentMethod->logo));
        }

        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment Method Deleted Successfully');
    }
}
