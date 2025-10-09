<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Article;
use App\Models\PageHeaderImage;
use Illuminate\Http\Request;

class UserArticleController extends Controller
{
    public function index()
    {
        $data = [
            'articles'          => Article::all(),
            'about'             => About::first(),
            'pageHeaderImage'   => PageHeaderImage::first(),
            'content'           => 'user/article/index'
        ];

        return view('user.layouts.wrapper', $data);
    }

    public function show($slug)
    {
        $data = [
            'article'   => Article::where('slug', $slug)->firstOrFail(),
            'about'     => About::first(),
            'content'   => 'user/article/detail'
        ];

        return view('user.layouts.wrapper', $data);
    }
}