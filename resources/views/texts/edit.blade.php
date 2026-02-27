@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-6">Edit Text</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('texts.update', $text) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="title" class="block text-sm font-bold mb-2">Title</label>
                <input type="text" id="title" name="title" class="w-full px-3 py-2 border border-gray-300 rounded" placeholder="Text title" value="{{ old('title', $text->title) }}" required>
            </div>

            <div>
                <label for="content" class="block text-sm font-bold mb-2">Content</label>
                <textarea id="content" name="content" rows="10" class="w-full px-3 py-2 border border-gray-300 rounded" placeholder="Write your text here..." required>{{ old('content', $text->content) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                    Update Text
                </button>
                <a href="{{ route('texts.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-6 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
