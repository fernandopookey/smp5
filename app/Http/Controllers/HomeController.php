<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\SchoolHistory;
use App\Models\Slider;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 galeri terbaru
        $galleries = Gallery::latest()->take(3)->get();

        // Untuk setiap galeri, ambil 1 gambar pertamanya
        foreach ($galleries as $gallery) {
            $gallery->first_image = GalleryImage::where('gallery_id', $gallery->id)
                ->where(function ($query) {
                    $query->where('image', 'like', '%.jpg')
                        ->orWhere('image', 'like', '%.jpeg')
                        ->orWhere('image', 'like', '%.png');
                })
                ->first(); // hanya ambil 1 gambar
        }

        $data = [
            'sliders'   => Slider::all(),
            'teachers'  => Teacher::all(),
            'articles'  => Article::orderBy('created_at', 'desc')->take(3)->get(),
            'histories' => SchoolHistory::first(),
            'galleries' => $galleries,
            'about'     => About::first(),
            'content'   => 'user/home/index',
        ];

        return view('user.layouts.wrapper', $data);
    }
}