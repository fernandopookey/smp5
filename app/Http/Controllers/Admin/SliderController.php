<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Slider List',
            'sliders'   => Slider::all(),
            'content'   => 'admin/slider/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'title'         => 'Add Slider',
            'content'       => 'admin/slider/create'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required',
            'description'   => 'required'
        ]);

        if ($request->hasFile('images')) {
            if ($request->images != null) {
                $realLocation = "storage/" . $request->images;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }
            $images = $request->file('images');
            $file_name = time() . '-' . $images->getClientOriginalName();

            $data['images'] = $request->file('images')->store('assets/sliders', 'public');
        } else {
            $data['images'] = $request->images;
        }

        Slider::create($data);
        Alert::success('Success!', 'Image Upload Successfully');
        return redirect()->route('admin.slider.index');
    }

    public function edit(Request $request, $id)
    {
        $data = [
            'title'         => 'Edit Slider',
            'slider'        => Slider::find($id),
            'content'       => 'admin/slider/edit'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::find($id);
        $data = $request->validate([
            'title'         => 'nullable',
            'description'   => 'nullable',
            'images'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('images')) {
            if ($slider->images != null) {
                $realLocation = "storage/" . $slider->images;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            $images = $request->file('images');
            $file_name = time() . '-' . $images->getClientOriginalName();

            $data['images'] = $request->file('images')->store('assets/sliders', 'public');
        } else {
            $data['images'] = $slider->images;
        }

        $slider->update($data);
        Alert::success('Success!', 'Image Upload Successfully');
        return redirect()->route('admin.slider.index');
    }

    public function destroy($id)
    {
        $slider = Slider::find($id);
        // dd($slider);
        try {
            if ($slider->images != null) {
                $realLocation = "storage/" . $slider->images;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            Storage::delete($slider->images);
            $slider->delete();
            Alert::success('Success!', 'Slider Deleted Successfully');
            return redirect()->back();
        } catch (\Throwable $e) {
            Alert::error('Gagal', 'Slider Social Deleted Failed');
            return redirect()->back();
        }
    }
}
