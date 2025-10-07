<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Article;
use App\Models\SchoolHistory;
use App\Models\Slider;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'sliders'       => Slider::all(),
            'teachers'      => Teacher::all(),
            'articles'      => Article::orderBy('created_at', 'desc')->take(3)->get(),
            'histories'     => SchoolHistory::first(),
            'about'         => About::first(),
            'content'       => 'user/home/index',
        ];

        return view('user.layouts.wrapper', $data);
    }
}
