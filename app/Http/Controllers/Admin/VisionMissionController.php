<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisionMission;
use Illuminate\Http\Request;

class VisionMissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'title'             => 'Vision & Mission',
            'visionMissions'    => VisionMission::first(),
            'content'           => 'admin/vision-mission/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, string $id)
    {
        $visionMission = VisionMission::find($id);
        $data = $request->validate([
            'description'   => 'nullable'
        ]);

        $visionMission->update($data);
        return redirect()->route('vision-mission.index');
    }
}
