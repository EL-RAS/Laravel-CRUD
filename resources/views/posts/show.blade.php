<x-layout>
    <x-slot:title>
        Post Info
    </x-slot>
    @if ($post)
        <div class="card mt-4">
            <p class="card-header">Post Info</p>
            <div class="card-body">
                <h5 class="card-title">Title: {{ $post->title }}</h5>
                <p class="card-text">Description: {{ $post->description }}</p>
            </div>
        </div>

        <div class="card mt-4">
            <p class="card-header">Post Creator Info</p>
            <div class="card-body">
                <h5 class="card-title">Creator Name: {{$post->user ? $post->user->name : "Unknown User"}}</h5>
                <p class="card-text">Email: {{$post->user ? $post->user->email : "Unknown User"}}</p>
                <p class="card-text">Created At: {{$post->user ? $post->user->created_at : "Unknown User" }}</p>
            </div>
        </div>
    @else
        <div class="card border-danger text-center">
            <div class="card-header bg-danger text-white">
                <strong>Error</strong>
            </div>
            <div class="card-body">
                <h5 class="card-title text-danger">Ther Is No Such ID!</h5>
                <p class="card-text">We not found this post id.</p>
                <a href="{{ route("posts.index") }}" class="btn btn-outline-danger">Back To Home Page</a>
            </div>
        </div>
    @endif
</x-layout>
