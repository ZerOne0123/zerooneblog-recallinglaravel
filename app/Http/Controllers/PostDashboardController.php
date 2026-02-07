<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PostDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post = Post::latest()->where('id_author', Auth::user()->id);
        if (request('keyword')) {
            $post->where('title', 'like', '%' . request('keyword') . '%');
        }

        return view('dashboard.index', ['post' => $post->paginate(7)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        // $request->validate([
        //     'title' => 'required|unique:post|min:4|max:255',
        //     'id_category' => 'required',
        //     'body' => 'required'
        // ]);
        Validator::make($request->all(), [
            'title' => 'required|unique:post|min:4|max:255',
            'id_category' => 'required',
            'body' => 'required|min:20'
        ], [
            'title.required' => ':attribute harus diisi',
            'id_category.required' => 'Pilih :attribute ini',
            'body.required' => ':attribute ini harus diisi',
            'body.min' => ':attribute harus berisi :min karakter'
        ], [
            'title' => 'Judul',
            'id_category' => 'Kategori',
            'body' => 'Tulisan'
        ])->validate();
        // Create
        Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'id_author' => Auth::user()->id,
            'id_category' => $request->id_category,
            'body' => $request->body
        ]);
        return redirect('/dashboard')->with(['success' => 'Your post has been saved!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('dashboard.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('dashboard.update', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Validasi
        Validator::make($request->all(), [
            'title' => 'required|min:4|max:255|unique:post,title' . $post->id,
            'id_category' => 'required',
            'body' => 'required'
        ], [
            'title.required' => ':attribute harus diisi',
            'title.unique' => ':attribute sudah ada',
            'id_category.required' => 'Pilih :attribute ini',
            'body.required' => ':attribute ini harus diisi'
        ], [
            'title' => 'Judul',
            'id_category' => 'Kategori',
            'body' => 'Tulisan'
        ])->validate();
        // Update
        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'id_author' => Auth::user()->id,
            'id_category' => $request->id_category,
            'body' => $request->body
        ]);
        // Redirect
        return redirect('/dashboard')->with(['success' => 'Your post has been updated!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect('/dashboard')->with(['success' => 'Your post has been removed!']);
    }
}
