<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'title'     => 'Tentang Kami',
            'about'     => About::first(),
            'content'   => 'admin/about/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, string $id)
    {
        $item = About::find($id);
        $data = $request->validate([
            'address'           => 'nullable',
            'phone_number'     => 'nullable',
            'email'             => 'nullable',
            'description'       => 'nullable',
            'logo'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('logo')) {
            if ($item->logo != null) {
                $realLocation = "storage/" . $item->logo;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            $logo = $request->file('logo');
            $file_name = time() . '-' . $logo->getClientOriginalName();

            $data['logo'] = $request->file('logo')->store('assets/about', 'public');
        } else {
            $data['logo'] = $item->logo;
        }

        $item->update($data);
        // Alert
        return redirect()->back();
    }
}
