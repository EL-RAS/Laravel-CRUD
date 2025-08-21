<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {
        // SELECT * FROM posts;
        $allPostes = Post::all();

        return view("posts.index", ["allPostes" => $allPostes]);
    }

    public function show($postId)
    {
        // SELECT * FROM psots WHERE id = $postId
        $post = Post::where("id", $postId)->first();
        // or you cane use $post = Post::where("id", $postId)->get();
        // or you cane use ==> $post = Post::find($postId);

        return view("posts.show", ["post" => $post]);
    }

    public function create()
    {
        // SELECT * FROM users;
        $allUsers = User::all();
        return view("posts.create", ["allUsers" => $allUsers]);
    }

    public function store()
    {
        // check validation
        request()->validate([
            "postTitle" => ["required", "min:2"],
            "postDescription" => ["required", "min:5"],
            "creator" => ["required", "exists:users,id"],
        ]);

        // Get data from the form
        $data = request()->all();

        // INSERT data INTO database
        Post::create([
            "title" => $data["postTitle"],
            "description" => $data["postDescription"],
            "user_id" => $data["creator"]
        ]);
        // Or use this syntx
        // $post = new Post();
        // $post->title = $data["postTitle"];
        // $post->description = $data["postDescription"];
        // $post->save();

        // Redirect to home page
        return to_route("posts.index");
    }

    public function edit($postId)
    {
        // SELECT * FROM psots WHERE id = $postId
        $post = Post::find($postId);

        // SELECT * FROM users;
        $allUsers = User::all();


        return view("posts.edit", ["post" => $post, "allUsers" => $allUsers]);
    }

    public function update($postId)
    {
        // check validation
        request()->validate([
            "postTitle" => ["required", "min:2"],
            "postDescription" => ["required", "min:5"],
            "creator" => ["required", "exists:users,id"],
        ]);

        // Get data from the form
        $data = request()->all();

        // INSERT data INTO database
            Post::where("id", $postId)->update([
                "title" => $data["postTitle"],
                "description" => $data["postDescription"],
                "user_id" => $data["creator"]
            ]);

        // Redirect to show page
        return to_route("posts.show", $postId);
    }

    public function destroy($postId)
    {
        // Delete Post Data From Database
        $post = Post::find($postId);
        if ($post) {
            $post->delete();
        }

        // Redirect to home page
        return to_route("posts.index");
    }
}
