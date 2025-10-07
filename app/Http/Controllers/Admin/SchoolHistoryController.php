<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolHistory;
use Illuminate\Http\Request;

class SchoolHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'title'     => 'Sejarah Sekolah',
            'histories' => SchoolHistory::first(),
            'content'   => 'admin/school-history/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $histories = SchoolHistory::find($id);

        $data = $request->validate([
            'description'       => 'nullable'
        ]);

        $histories->update($data);
        return redirect()->route('admin.school-history.index');
    }
}
