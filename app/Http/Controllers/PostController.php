<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::get();
        $posts = Post::orderBy('created_at', 'desc')->paginate(10);

        return view('dashboard', compact('categories', 'posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::get();

        return view('components.post.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string', 'max:10000'],
            'attachment' => ['required', 'image', 'mimes:jpg,png,jpeg,gif', 'max:2048'],
            'published_at' => ['nullable', 'datetime'],
        ]);
        $image = $validated['attachment'];
        unset($validated['attachment']);
        // store image in public disk
        $imagePath = Storage::disk('public')->putFile('post', $image);
        $validated['image'] = $imagePath;
        $validated['user_id'] = auth()->user()->id;
        $validated['slug'] = Str::slug($validated['title']);
        $validated['published_at'] = $validated['published_at'] ?? now();
        Post::create($validated);

        return redirect()->route('dashboard')->with('success', 'Post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
