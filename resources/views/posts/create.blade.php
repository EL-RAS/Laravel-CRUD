<x-layout>
    <x-slot:title>
        New Post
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

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="postTitle" class="form-label">Title</label>
            <input type="text" maxlength="20" class="form-control" id="postTitle" name="postTitle"
                value="{{ old('postTitle') }}" required>
        </div>

        <div class="mb-3">
            <label for="postDescription">Description</label>
            <textarea class="form-control" id="postDescription" name="postDescription" required>{{ old('postTitle') }}</textarea>
        </div>

        <div class="mb-3">
            <select class="form-select" name="creator" required>
                <option selected disabled>Post Creator</option>
                @foreach ($allUsers as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
    </form>
</x-layout>
