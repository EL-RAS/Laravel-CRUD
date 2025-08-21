<x-layout>
    <x-slot:title>
        Welcome
    </x-slot>

    <div class="text-center mt-5">
        <h1 class="display-4 fw-bold">Welcome to My Blog</h1>
        <p class="lead mt-3">
            A simple Laravel CRUD application where you can create, read, update, and delete posts.
        </p>

        <img src="/images/add.png" alt="Blog Icon" class="my-4" style="max-width: 120px;">

        <a href="{{ route('posts.index') }}" class="btn btn-primary btn-lg px-5 py-3 shadow">
            Go to Dashboard
        </a>
    </div>

    <div class="mt-5 text-center text-muted">
        <small>Powered by EL-Ras</small>
    </div>
</x-layout>
