@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">My Texts</h1>
            <a href="{{ route('texts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add New Text
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($texts->count() > 0)
            <div class="space-y-4">
                @foreach($texts as $text)
                    <div class="border border-gray-300 rounded p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h2 class="text-xl font-bold">{{ $text->title }}</h2>
                            <div class="flex gap-2">
                                <a href="{{ route('texts.edit', $text) }}" class="text-blue-600 hover:text-blue-800 text-sm">Edit</a>
                                <form action="{{ route('texts.destroy', $text) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this text?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm">{{ Str::limit($text->content, 200) }}</p>
                        <p class="text-gray-500 text-xs mt-2">Created: {{ $text->created_at->format('M d, Y') }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-600">No texts yet. <a href="{{ route('texts.create') }}" class="text-blue-600 hover:text-blue-800">Create one</a></p>
        @endif
    </div>
</div>
@endsection
