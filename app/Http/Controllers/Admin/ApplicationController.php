<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Models\Application;
use Intervention\Image\Laravel\Facades\Image;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::latest()->get();
        return view('admin.layouts.pages.application.index', compact('applications'));
    }

    public function create()
    {
        return view('admin.layouts.pages.application.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'father_name'       => 'required|string|max:100',
            'mother_name'       => 'required|string|max:100',
            'date_of_birth'     => 'required|date',
            'gender'            => 'required|string|in:Male,Female,Other',
            'blood_group'       => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'marital_status'    => 'required|string|max:20',
            'national_id_no'    => 'required|string|max:20',
            'occupation'        => 'required|string|max:100',
            'monthly_income'    => 'required|numeric|min:0',
            'present_address'   => 'required|string|max:255',
            'permanent_address' => 'required|string|max:255',
            'phone'             => ['required', 'regex:/^(01)[3-9]\d{8}$/'],
            'email'             => 'required|email|max:255|unique:applications,email',
            'educational_qualification' => 'required|in:None,PSC,JSC,SSC,HSC,Diploma,BSc,MSc,MBA,PhD',
            'image'             => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'signature'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'phone.regex' => 'Please enter a valid Bangladeshi mobile number.',
            'email.required' => 'Email address is required.',
        ]);

        $imagePath = $this->uploadImage($request, 'image', 'application_images');
        $signaturePath = $this->uploadImage($request, 'signature', 'application_signatures');

        $application = Application::create([
            'name'              => $request->name,
            'father_name'       => $request->father_name,
            'mother_name'       => $request->mother_name,
            'date_of_birth'     => $request->date_of_birth,
            'gender'            => $request->gender,
            'blood_group'       => $request->blood_group,
            'marital_status'    => $request->marital_status,
            'national_id_no'    => $request->national_id_no,
            'occupation'        => $request->occupation,
            'monthly_income'    => $request->monthly_income,
            'present_address'   => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'phone'             => $request->phone,
            'email'             => $request->email,
            'educational_qualification' => $request->educational_qualification,
            'image'             => $imagePath,
            'signature'         => $signaturePath,
        ]);

        Toastr::success('Application successful, Thank you for your Application!');
        return redirect()->route('application.index');
//        return redirect()->route('application.complete', ['application' => $application->id]);
    }

    public function edit($id)
    {
        $application = Application::findOrFail($id);
        return view('admin.layouts.pages.application.edit', compact('application'));
    }

    public function detail($id)
    {
        $application = Application::findOrFail($id);
        return view('admin.layouts.pages.application.detail', compact('application'));
    }

    public function update(Request $request, string $id)
    {
        $application = Application::findOrFail($id); // Moved here first

        $request->validate([
            'name'              => 'required|string|max:255',
            'father_name'       => 'required|string|max:100',
            'mother_name'       => 'required|string|max:100',
            'date_of_birth'     => 'required|date',
            'gender'            => 'required|string|max:10',
            'blood_group'       => 'required|string|max:3',
            'marital_status'    => 'required|string|max:20',
            'national_id_no'    => 'required|string|max:20',
            'occupation'        => 'required|string|max:100',
            'monthly_income'    => 'required|numeric|min:0',
            'present_address'   => 'required|string|max:255',
            'permanent_address' => 'required|string|max:255',
            'phone'             => ['required', 'regex:/^(01)[3-9]\d{8}$/'],
            'email'             => 'required|email|max:255|unique:applications,email,' . $application->id,
            'educational_qualification' => 'required|in:None,PSC,JSC,SSC,HSC,Diploma,BSc,MSc,MBA,PhD',
            'status'            => 'nullable|string|in:Pending,Processing,Approved,Rejected',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'phone.regex' => 'Please enter a valid Bangladeshi mobile number.',
            'email.required' => 'Email address is required.',
        ]);

        $application = Application::findOrFail($id);

        // Replace image if new one uploaded
        if ($request->hasFile('image')) {
            if (!empty($application->image) && file_exists(public_path($application->image))) {
                unlink(public_path($application->image));
            }
            $application->image = $this->uploadImage($request, 'image', 'application_images');
        }

        // Replace signature if new one uploaded
        if ($request->hasFile('signature')) {
            if (!empty($application->signature) && file_exists(public_path($application->signature))) {
                unlink(public_path($application->signature));
            }
            $application->signature = $this->uploadImage($request, 'signature', 'application_signatures');
        }

        // Update other fields
        $application->update([
            'name'              => $request->name,
            'father_name'       => $request->father_name,
            'mother_name'       => $request->mother_name,
            'date_of_birth'     => $request->date_of_birth,
            'gender'            => $request->gender,
            'blood_group'       => $request->blood_group,
            'marital_status'    => $request->marital_status,
            'national_id_no'    => $request->national_id_no,
            'occupation'        => $request->occupation,
            'monthly_income'    => $request->monthly_income,
            'present_address'   => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'phone'             => $request->phone,
            'email'             => $request->email,
            'educational_qualification' => $request->educational_qualification,
            'status'            => $request->status,
            'image'             => $application->image,
            'signature'         => $application->signature,
        ]);

        Toastr::success('Application updated successfully.');
        return redirect()->route('application.index');
    }

    public function destroy(string $id)
    {
        $application = Application::findOrFail($id);

        // Delete image if exists
        if (!empty($application->image)) {
            $imagePath = public_path($application->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete signature if exists
        if (!empty($application->signature)) {
            $signaturePath = public_path($application->signature);
            if (file_exists($signaturePath)) {
                unlink($signaturePath);
            }
        }

        $application->delete();

        Toastr::success('Application deleted successfully.');
        return redirect()->route('application.index');
    }

    private function uploadImage(Request $request, $fieldName, $folder)
    {
        if ($request->hasFile($fieldName)) {
            $image = Image::read($request->file($fieldName));
            $imageName = time() . '-' . $request->file($fieldName)->getClientOriginalName();
            $destinationPath = public_path("uploads/$folder/");

            // ✅ Create the directory if it doesn't exist
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->save($destinationPath . $imageName);
            return "uploads/$folder/" . $imageName;
        }
        return null;
    }

    public function printAplication($id)
    {
        $application = Application::findOrFail($id);
        return view('admin.layouts.pages.application.print', compact('application'));
    }

}
