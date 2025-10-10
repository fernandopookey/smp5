<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageHeaderImage;
use Illuminate\Http\Request;

class PageHeaderImageController extends Controller
{
    public function index()
    {
        $data = [
            'title'             => 'Page Header Image',
            'pageHeaderImage'   => PageHeaderImage::first(),
            'content'           => 'admin/page-header-image/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, string $id)
    {
        // dd("Update");
        $item = PageHeaderImage::find($id);
        // dd($item);
        $data = $request->validate([
            'image'              => 'nullable'
        ]);

        if ($request->hasFile('image')) {
            if ($item->image != null) {
                $realLocation = "storage/" . $item->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            $image = $request->file('image');
            $file_name = time() . '-' . $image->getClientOriginalName();

            $data['image'] = $request->file('image')->store('assets/page-header-image', 'public');
        } else {
            $data['image'] = $item->image;
        }

        $item->update($data);
        // Alert
        return redirect()->back();
    }
}