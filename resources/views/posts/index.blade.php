<x-layout>
    <x-slot:title>
        Blog
    </x-slot>
    <div class="text-center">
        <a type="button" class="btn btn-success" href="{{ route('posts.create') }}">New Post</a>
    </div>

    <table class="table table-striped table-hove mt-4 text-center">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Posted By</th>
                <th scope="col">Created At</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($allPostes as $post)
                <tr>
                    <th scope="row">{{ $post->id }}</th>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->user->name }}</td>
                    <td>{{ $post->created_at->format("Y-m-d") }}</td>
                    <td>
                        <a type="button" class="btn btn-info" href="{{ route('posts.show', $post->id) }}">View</a>
                        <a type="button" class="btn btn-primary" href="{{ route('posts.edit', $post->id) }}">Edit</a>
                        <form method="POST" action="{{ route('posts.destroy', $post->id) }}" style="display: inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const deleteButtons = document.querySelectorAll(".delete-btn");

                    deleteButtons.forEach(function(btn) {
                        btn.addEventListener("click", function(event) {
                            const confirmed = confirm("Are you sure you want to delete this post?");
                            if (!confirmed) {
                                event.preventDefault(); // Cancel form submission
                            }
                        });
                    });
                });
            </script>
        </tbody>
    </table>
</x-layout>
