<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\PageHeaderImage;
use App\Models\Teacher;
use Illuminate\Http\Request;

class UserTeacherController extends Controller
{
    public function index()
    {
        $data = [
            'teachers'          => Teacher::all(),
            'about'             => About::first(),
            'pageHeaderImage'   => PageHeaderImage::first(),
            'content'           => 'user/teacher/index'
        ];

        return view('user.layouts.wrapper', $data);
    }
}