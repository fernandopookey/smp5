<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CKEditorController extends Controller
{
    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            // Simpan file ke storage/app/public/uploads
            $path = $request->file('upload')->store('uploads', 'public');

            // Buat URL yang bisa diakses browser
            $url = asset('storage/' . $path);

            // CKEditor5 butuh JSON { url: "..." }
            return response()->json([
                'url' => $url
            ]);
        }

        return response()->json([
            'error' => 'No file uploaded'
        ], 400);
    }
}
