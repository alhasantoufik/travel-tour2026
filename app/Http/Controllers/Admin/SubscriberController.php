<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::all();
        return view('admin.layouts.pages.subscriber.index', compact('subscribers'));
    }
    public function subscribe(Request $request)
    {
        $request->validate([
            'phone' => 'required',
        ]);

        Subscriber::create([
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('message', 'Thank you for subscribing!');
    }

    public function destroy(string $id)
    {
        $subscriber = Subscriber::find($id);
        $subscriber->delete();

        Toastr::success('Subscriber deleted successfully.');
        return redirect()->route('subscriber.index');
    }
}
