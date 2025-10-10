<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Article List',
            'articles'  => Article::all(),
            'content'   => 'admin/article/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'title'         => 'Add Article',
            'content'       => 'admin/article/create'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required',
            'description'   => 'required',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            if ($request->image != null) {
                $realLocation = "storage/" . $request->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }
            $image = $request->file('image');
            $file_name = time() . '-' . $image->getClientOriginalName();

            $data['image'] = $request->file('image')->store('assets/article', 'public');
        } else {
            $data['image'] = $request->image;
        }

        Article::create($data);
        Alert::success('Success!', 'Article Created Successfully');
        return redirect()->route('admin.article.index');
    }

    public function edit(Request $request, $id)
    {
        $data = [
            'title'         => 'Edit Article',
            'article'       => Article::find($id),
            'content'       => 'admin/article/edit'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, $id)
    {
        $article = Article::find($id);
        // dd($article);
        $data = $request->validate([
            'title'         => 'nullable',
            'description'   => 'nullable',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            if ($article->image != null) {
                $realLocation = "storage/" . $article->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            $image = $request->file('image');
            $file_name = time() . '-' . $image->getClientOriginalName();

            $data['image'] = $request->file('image')->store('assets/article', 'public');
        } else {
            $data['image'] = $article->image;
        }

        $article->update($data);
        Alert::success('Success!', 'Article Updated Successfully');
        return redirect()->route('admin.article.index');
    }

    public function destroy($id)
    {
        $article = Article::find($id);
        try {
            if ($article->image != null) {
                $realLocation = "storage/" . $article->image;
                if (file_exists($realLocation) && !is_dir($realLocation)) {
                    unlink($realLocation);
                }
            }

            Storage::delete($article->image);
            $article->delete();
            Alert::success('Success!', 'Article Deleted Successfully');
            return redirect()->back();
        } catch (\Throwable $e) {
            Alert::error('Gagal', 'Article Deleted Failed');
            return redirect()->back();
        }
    }
}