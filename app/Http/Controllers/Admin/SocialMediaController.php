<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialMedia;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Storage;

class SocialMediaController extends Controller
{
    public function index()
    {
        $data = [
            'title'         => 'Social Media List',
            'socialMedias'  => SocialMedia::all(),
            'content'       => 'admin/social-media/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'title'         => 'Add Social Media',
            'content'       => 'admin/social-media/create'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required',
            'link'      => 'required',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($request->image != null) {
                $realLocation = "storage/" . $request->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }
            $image = $request->file('image');
            $file_name = time() . '-' . $image->getClientOriginalName();

            $data['image'] = $request->file('image')->store('assets/social-media', 'public');
        } else {
            $data['image'] = $request->image;
        }

        SocialMedia::create($data);
        Alert::success('Success!', 'Social Media Upload Successfully');
        return redirect()->route('admin.social-media.index');
    }

    public function edit(Request $request, $id)
    {
        $data = [
            'title'         => 'Edit Social Media',
            'socialMedia'   => SocialMedia::find($id),
            'content'       => 'admin/social-media/edit'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, $id)
    {
        $socialMedia = SocialMedia::find($id);
        $data = $request->validate([
            'name'      => 'nullable',
            'link'      => 'nullable',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($socialMedia->image != null) {
                $realLocation = "storage/" . $socialMedia->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            $image = $request->file('image');
            $file_name = time() . '-' . $image->getClientOriginalName();

            $data['image'] = $request->file('image')->store('assets/social-media', 'public');
        } else {
            $data['image'] = $socialMedia->image;
        }

        $socialMedia->update($data);
        Alert::success('Success!', 'SOcial Media Updated Successfully');
        return redirect()->route('admin.social-media.index');
    }

    public function destroy($id)
    {
        $socialMedia = SocialMedia::find($id);
        // dd($slider);
        try {
            if ($socialMedia->image != null) {
                $realLocation = "storage/" . $socialMedia->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            Storage::delete($socialMedia->image);
            $socialMedia->delete();
            Alert::success('Success!', 'Social Media Deleted Successfully');
            return redirect()->back();
        } catch (\Throwable $e) {
            Alert::error('Gagal', 'Social Media Deleted Failed');
            return redirect()->back();
        }
    }
}
