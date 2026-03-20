<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

    // Show all posts
   public function index() {
      if (auth()->check()) {
        $posts = Post::latest()->paginate(6);
        $publishedCount = Post::where('status', 'published')->count();
        $draftCount = Post::where('status', 'draft')->count();
       } else {
        $posts = Post::latest()->where('status', 'published')->paginate(6);
        $publishedCount = 0;
        $draftCount = 0;
      }
      return view('posts.index', compact('posts', 'publishedCount', 'draftCount'));
    }
    // Store new post
    public function store(Request $request) {
        $data = $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
            'status'  => 'required|in:draft,published',
            'image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }
        Post::create($data);
        return back()->with('success', 'Post created successfully!');
    }

    //  Update existing post
    public function update(Request $request, $id) {
        $post = Post::findOrFail($id);

        $data = $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
            'status'  => 'required|in:draft,published',
            'image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($post->image) {
                \Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);
        return back()->with('success', 'Post updated successfully!');
    }

    //  Delete post
    public function destroy($id) {
        $post = Post::findOrFail($id);

        // delete image from storage too
        if ($post->image) {
            \Storage::disk('public')->delete($post->image);
        }

        $post->delete();
        return back()->with('success', 'Post deleted successfully!');
    }

    //  Show single post
    public function show($id) {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

}