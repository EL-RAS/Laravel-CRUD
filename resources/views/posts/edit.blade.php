<x-layout>
    <x-slot:title>
        Edit Post
    </x-slot>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="postTitle" class="form-label">Title</label>
            <input type="text" maxlength="20" class="form-control" id="postTitle" name="postTitle"
                value="{{ $post->title }}">
        </div>

        <div class="mb-3">
            <label for="postDescription">Description</label>
            <textarea class="form-control" id="postDescription" name="postDescription" required>{{ $post->description }}</textarea>
        </div>

        <div class="mb-3">
            <select class="form-select" name="creator" required>
                @foreach ($allUsers as $user)
                    <option value="{{ $user->id }}" {{ $user->id == $post->user_id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</x-layout>
