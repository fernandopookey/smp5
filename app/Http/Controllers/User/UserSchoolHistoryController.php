<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\SchoolHistory;
use Illuminate\Http\Request;

class UserSchoolHistoryController extends Controller
{
    public function index()
    {
        $data = [
            'schoolHistories'       => SchoolHistory::first(),
            'about'                 => About::first(),
            'content'               => 'user/school-history/index'
        ];

        return view('user.layouts.wrapper', $data);
    }
}
