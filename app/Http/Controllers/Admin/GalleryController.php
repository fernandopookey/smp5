<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class GalleryController extends Controller
{
    public function index()
    {
        // $imageTotal = Gallery::withCount('images')->get();
        // dd($imageTotal);

        $data = [
            'title'     => 'Gallery List',
            // 'imageTotal'
            // 'galleries' => Gallery::all(),
            'galleries' => Gallery::withCount('images')->get(),
            'content'   => 'admin/gallery/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'title'         => 'Add gallery',
            'content'       => 'admin/gallery/create'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'     => 'required',
            'note'      => 'required'
        ]);

        Gallery::create($data);
        Alert::success('Success!', 'Gallery Created Successfully');
        return redirect()->route('admin.gallery.index');
    }

    public function edit(Request $request, $id)
    {
        $data = [
            'title'         => 'Edit Gallery',
            'gallery'       => Gallery::find($id),
            'content'       => 'admin/Gallery/edit'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::find($id);
        $data = $request->validate([
            'title'     => 'nullable',
            'note'      => 'nullable',
        ]);

        $gallery->update($data);
        Alert::success('Success!', 'Gallery Updated Successfully');
        return redirect()->route('admin.gallery.index');
    }

    public function destroy($id)
    {
        $Gallery = Gallery::find($id);
        // dd($slider);
        try {
            $Gallery->delete();
            Alert::success('Success!', 'Gallery Delete Successfully');
            return redirect()->back();
        } catch (\Throwable $th) {
            Alert::error('Error!', 'Gallery Deleted Failed');
            return redirect()->back();
        }
    }
}