<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $data = [
            // 'title'     => 'Sejarah Sekolah',
            'content'   => 'user/about/index'
        ];

        return view('user.layouts.wrapper', $data);
    }
}