<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::latest()->get();
        return view('admin.layouts.pages.appointment.index', compact('appointments'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'date'           => 'required|date_format:m/d/Y', // note this
            'serviceItem_id' => 'required|integer|exists:service_items,id',
            'description'    => 'nullable|string|max:1000',
        ]);

        $date = Carbon::createFromFormat('m/d/Y', $request->date)->format('Y-m-d');

        Appointment::create([
            'name'           => $request->name,
            'phone'          => $request->phone,
            'date'           => $date,
            'serviceItem_id' => $request->serviceItem_id,
            'description'    => $request->description,
        ]);

        return back()->with('message', 'Appointment submitted successfully.');
    }

    public function show(Appointment $appointment)
    {
        return view('admin.layouts.pages.appointment.detail', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        //
    }

    public function update(Request $request, Appointment $appointment)
    {
        //
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        Toastr::success('Appointment delete successfully.');
        return back();
    }
}
