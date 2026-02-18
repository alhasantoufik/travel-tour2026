<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\ChairMessage;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class ChairMessageController extends Controller
{
    public function index()
    {
        $mdMessages = ChairMessage::all();
        return view('admin.layouts.pages.chair-message.index', compact('mdMessages'));
    }

    public function create()
    {
        return view('admin.layouts.pages.chair-message.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'designation'       => 'required|string|max:100',
            'msg_title'         => 'required|string|max:100',
            'msg_description'   => 'required|string|min:10',
            'image'             => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'signature'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $this->uploadImage($request, 'image', 'md_images');
        $signaturePath = $this->uploadImage($request, 'signature', 'md_signatures');

        $mdMessage = ChairMessage::create([
            'name'              => $request->name,
            'designation'       => $request->designation,
            'msg_title'         => $request->msg_title,
            'msg_description'   => $request->msg_description,
            'is_active'         => $request->is_active,
            'image'             => $imagePath,
            'signature'         => $signaturePath,
        ]);

        Toastr::success('Message Create successful, Thank you for your Message!');
        return redirect()->route('chair-message.index');
    }

    public function edit($id)
    {
        $message = ChairMessage::findOrFail($id);
        return view('admin.layouts.pages.chair-message.edit', compact('message'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'designation'       => 'required|string|max:100',
            'msg_title'         => 'required|string|max:100',
            'msg_description'   => 'required|string|min:10',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $mdMessage = ChairMessage::findOrFail($id);

        // Replace image if new one uploaded
        if ($request->hasFile('image')) {
            if (!empty($mdMessage->image) && file_exists(public_path($mdMessage->image))) {
                unlink(public_path($mdMessage->image));
            }
            $mdMessage->image = $this->uploadImage($request, 'image', 'md_images');
        }

        // Replace signature if new one uploaded
        if ($request->hasFile('signature')) {
            if (!empty($mdMessage->signature) && file_exists(public_path($mdMessage->signature))) {
                unlink(public_path($mdMessage->signature));
            }
            $mdMessage->signature = $this->uploadImage($request, 'signature', 'md_signatures');
        }

        // Update other fields
        $mdMessage->update([
            'name'              => $request->name,
            'designation'       => $request->designation,
            'msg_title'         => $request->msg_title,
            'msg_description'   => $request->msg_description,
            'is_active'         => $request->is_active,
            'image'             => $mdMessage->image,
            'signature'         => $mdMessage->signature,
        ]);

        Toastr::success('Message updated successfully.');
        return redirect()->route('chair-message.index');
    }

    public function destroy(string $id)
    {
        $mdMessage = ChairMessage::findOrFail($id);

        // Delete image if exists
        if (!empty($mdMessage->image)) {
            $imagePath = public_path($mdMessage->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete signature if exists
        if (!empty($mdMessage->signature)) {
            $signaturePath = public_path($mdMessage->signature);
            if (file_exists($signaturePath)) {
                unlink($signaturePath);
            }
        }

        $mdMessage->delete();

        Toastr::success('Message deleted successfully.');
        return redirect()->route('chair-message.index');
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
}
