<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Post</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <label>Title:</label>
            <input type="text" name="title" class="border w-full p-2" required>
            <br><br>

            <label>Content:</label>
            <textarea name="content" class="border w-full p-2"></textarea>
            <br><br>

            <button type="submit" class="bg-blue-500 text-black px-3 py-2 rounded">Save</button>
        </form>
    </div>
</x-app-layout>
