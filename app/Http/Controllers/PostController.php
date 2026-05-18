<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{

    // SHOW POSTS

    public function index()
    {

        if(auth()->check()){

            $posts = Post::latest()->paginate(6);

            $publishedCount = Post::where('status','published')->count();

            $draftCount = Post::where('status','draft')->count();

        }else{

            $posts = Post::where('status','published')
                        ->latest()
                        ->paginate(6);

            $publishedCount = 0;

            $draftCount = 0;
        }


        return view('posts.index', compact(

            'posts',
            'publishedCount',
            'draftCount'

        ));
    }



    // STORE POST

    public function store(Request $request)
    {

        $data = $request->validate([

            'title' => 'required',

            'content' => 'required',

            'status' => 'required',

            'image' => 'nullable|image|max:2048'

        ]);


        if($request->hasFile('image')){

            $data['image'] = $request
                ->file('image')
                ->store('posts','public');
        }


        Post::create($data);


        return [

            'message' => 'Post Created'

        ];
    }



    // UPDATE POST

    public function update(Request $request, $id)
    {

        $post = Post::findOrFail($id);


        $data = $request->validate([

            'title' => 'required',

            'content' => 'required',

            'status' => 'required',

            'image' => 'nullable|image|max:2048'

        ]);


        if($request->hasFile('image')){

            if($post->image){

                Storage::disk('public')
                    ->delete($post->image);
            }


            $data['image'] = $request
                ->file('image')
                ->store('posts','public');
        }


        $post->update($data);


        return [

            'message' => 'Post Updated'

        ];
    }



    // DELETE POST

    public function destroy($id)
    {

        $post = Post::findOrFail($id);


        if($post->image){

            Storage::disk('public')
                ->delete($post->image);
        }


        $post->delete();


        return response()->json([
        'message' => 'Post Deleted'
       ]);
    }



    // SINGLE POST

    public function show($id)
    {

        $post = Post::findOrFail($id);

        return view('posts.show', compact('post'));
    }

}