<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\PageHeaderImage;
use Illuminate\Http\Request;

class UserGalleryController extends Controller
{
    public function index()
    {
        $data = [
            'galleries'         => Gallery::with('firstImage')->get(),
            'about'             => About::first(),
            'pageHeaderImage'   => PageHeaderImage::first(),
            'content'           => 'user/gallery/index'
        ];

        return view('user.layouts.wrapper', $data);
    }

    public function show($slug)
    {
        $gallery = Gallery::where('slug', $slug)->firstOrFail();

        $data = [
            'gallery'   => Gallery::where('slug', $slug)->firstOrFail(),
            'galleryImages'   => GalleryImage::where('gallery_id', $gallery->id)
                ->where(function ($query) {
                    $query->where('image', 'like', '%.jpg')
                        ->orWhere('image', 'like', '%.jpeg')
                        ->orWhere('image', 'like', '%.png');
                })
                ->get(),
            'galleryVideos'  => GalleryImage::where('gallery_id', $gallery->id)
                ->where('image', 'like', '%.mp4')
                ->get(),
            'about'     => About::first(),
            'pageHeaderImage'   => PageHeaderImage::first(),
            'content'   => 'user/gallery/detail'
        ];

        return view('user.layouts.wrapper', $data);
    }
}