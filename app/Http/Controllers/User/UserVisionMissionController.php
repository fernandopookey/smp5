<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\PageHeaderImage;
use App\Models\VisionMission;
use Illuminate\Http\Request;

class UserVisionMissionController extends Controller
{
    public function index()
    {
        $data = [
            'visionMission'     => VisionMission::first(),
            'about'             => About::first(),
            'pageHeaderImage'   => PageHeaderImage::first(),
            'content'           => 'user/vision-mission/index'
        ];

        return view('user.layouts.wrapper', $data);
    }
}