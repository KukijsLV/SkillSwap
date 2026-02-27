@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Listing Details -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ $listing->title }}</h1>
                            <p class="text-gray-600 mt-2">
                                <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm">{{ ucfirst($listing->category) }}</span>
                                <span class="inline-block ml-2 px-3 py-1 text-sm font-semibold"
                                    @if($listing->status === 'active')
                                        class="bg-green-100 text-green-800 rounded-full"
                                    @elseif($listing->status === 'completed')
                                        class="bg-blue-100 text-blue-800 rounded-full"
                                    @else
                                        class="bg-gray-100 text-gray-800 rounded-full"
                                    @endif
                                >
                                    {{ ucfirst($listing->status) }}
                                </span>
                            </p>
                        </div>
                        @can('update', $listing)
                            <div class="flex gap-2">
                                <a href="{{ route('listings.edit', $listing) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                    Edit
                                </a>
                                <form action="{{ route('listings.destroy', $listing) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endcan
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $listing->description }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-green-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">Offering</h4>
                            <p class="text-green-600 font-medium">{{ $listing->offered_skill }}</p>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">Looking For</h4>
                            <p class="text-blue-600 font-medium">{{ $listing->wanted_skill }}</p>
                        </div>
                    </div>
                </div>

                <!-- Messages Section -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Messages</h2>

                    @if(count($messages) > 0)
                        <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
                            @foreach($messages as $message)
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <p class="font-semibold text-gray-900">{{ $message->sender->name ?? 'Anonymous' }}</p>
                                        <div class="flex gap-2 items-start">
                                            <p class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</p>
                                            <form action="{{ route('messages.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('Delete this message?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <p class="text-gray-700">{{ $message->body }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 mb-6">No messages yet.</p>
                    @endif

                    <form action="{{ route('messages.store', $listing) }}" method="POST">
                        @csrf
                        <div class="flex gap-2">
                            <input type="text" name="body" placeholder="Send a message..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                                Send
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- User Info Sidebar -->
            <div>
                <div class="bg-white shadow rounded-lg p-6 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Posted by</h3>
                    
                    @if($listing->user)
                        <div class="text-center mb-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">
                                {{ substr($listing->user->name, 0, 1) }}
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900">{{ $listing->user->name }}</h4>
                            <p class="text-gray-600 text-sm">{{ $listing->user->email }}</p>
                        </div>

                        @if($listing->user->bio)
                            <div class="mb-4 pb-4 border-b border-gray-200">
                                <p class="text-gray-700 text-sm">{{ $listing->user->bio }}</p>
                            </div>
                        @endif

                        <div class="mb-4 pb-4 border-b border-gray-200">
                            <p class="text-xs text-gray-500 mb-2">Member since</p>
                            <p class="text-gray-900 font-medium">{{ $listing->user->created_at->format('M d, Y') }}</p>
                        </div>
                    @else
                        <p class="text-gray-600 text-center">Anonymous Listing</p>
                    @endif

                    <p class="text-xs text-gray-500 mb-2">Posted</p>
                    <p class="text-gray-900 font-medium">{{ $listing->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
