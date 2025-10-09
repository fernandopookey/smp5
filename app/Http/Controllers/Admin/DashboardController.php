<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Slider;
use App\Models\Teacher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title'             => 'Dashboard',
            'articleCount'      => Article::count(),
            'teacherCount'      => Teacher::count(),
            'sliderCount'       => Slider::count(),
            'content'           => 'admin/dashboard/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }
}
