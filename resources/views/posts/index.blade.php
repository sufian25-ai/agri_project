<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Posts</h2>
         {{ __('posts') }}
    </x-slot>

    <div class="p-6">
        <a href="{{ route('posts.create') }}" class="bg-blue-500 text-white px-3 py-2 rounded">+ New Post</a>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-2 mt-2">{{ session('success') }}</div>
        @endif

        <table class="table-auto w-full mt-4 border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Title</th>
                    <th class="px-4 py-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                <tr>
                    <td class="border px-4 py-2">{{ $post->id }}</td>
                    <td class="border px-4 py-2">{{ $post->title }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('posts.show',$post) }}" class="text-blue-500">View</a> |
                        <a href="{{ route('posts.edit',$post) }}" class="text-green-500">Edit</a> |
                        <form action="{{ route('posts.destroy',$post) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $posts->links() }}
    </div>
</x-app-layout>
