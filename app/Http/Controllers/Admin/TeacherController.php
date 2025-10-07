<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Teacher List',
            'teachers'  => Teacher::all(),
            'content'   => 'admin/teacher/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'title'         => 'Add Teacher',
            'content'       => 'admin/teacher/create'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required',
            'status'        => 'required',
            'description'   => 'required'
        ]);

        if ($request->hasFile('image')) {
            if ($request->image != null) {
                $realLocation = "storage/" . $request->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }
            $image = $request->file('image');
            $file_name = time() . '-' . $image->getClientOriginalName();

            $data['image'] = $request->file('image')->store('assets/teacher', 'public');
        } else {
            $data['image'] = $request->image;
        }

        Teacher::create($data);
        Alert::success('Success!', 'Image Upload Successfully');
        return redirect()->route('admin.teacher.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data = [
            'title'         => 'Edit Teacher',
            'teacher'       => Teacher::find($id),
            'content'       => 'admin/teacher/edit'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, string $id)
    {
        $teacher = Teacher::find($id);
        $data = $request->validate([
            'title'         => 'nullable',
            'status'        => 'nullable',
            'description'   => 'nullable',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($teacher->image != null) {
                $realLocation = "storage/" . $teacher->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            $image = $request->file('image');
            $file_name = time() . '-' . $image->getClientOriginalName();

            $data['image'] = $request->file('image')->store('assets/teacher', 'public');
        } else {
            $data['image'] = $teacher->image;
        }

        $teacher->update($data);
        Alert::success('Success!', 'Image Upload Successfully');
        return redirect()->route('admin.teacher.index');
    }

    public function destroy(string $id)
    {
        $teacher = Teacher::find($id);

        try {
            if ($teacher->image != null) {
                $realLocation = "storage/" . $teacher->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            Storage::delete($teacher->image);
            $teacher->delete();
            Alert::success('Success!', 'Teacher Deleted Successfully');
            return redirect()->back();
        } catch (\Throwable $e) {
            Alert::error('Gagal', 'Teacher Deleted Failed');
            return redirect()->back();
        }
    }
}
