<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SendUsAMessage;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class SendUsAMessageController extends Controller
{
    public function index()
    {
        $messages = SendUsAMessage::latest()->get();
        return view('admin.layouts.pages.send-us-a-message.index', compact('messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        SendUsAMessage::create($request->only('name', 'phone', 'address', 'message'));

        // This queues a Toastr notification
        Toastr::success('Thanks for your message!');
        return redirect()->back();
    }


    public function destroy($id)
    {
        $message = SendUsAMessage::find($id);
        $message->delete();
        return redirect()->route('sendus.index')->with('success', 'Message deleted.');
    }
}
