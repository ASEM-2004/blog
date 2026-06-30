<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::when($request->category_id, function ($query) use ($request) {
            $query->where('category_id', $request->category_id);
        })->latest()->get();
        $categories = Category::all();
            return view('posts.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
            return view('posts.create', compact('categories'));    
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'body'  => 'required|min:10',
        ]);
        auth()->user()->posts()->create($request->only('title', 'body', 'category_id'));
            return redirect()->route('posts.index');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }
        $categories = Category::all();
            return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|min:3',
            'body'  => 'required|min:10',
        ]);
        $post->update($request->only('title', 'body', 'category_id'));
            return redirect()->route('posts.index');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }
        $post->delete();
            return redirect()->route('posts.index');
    }

}