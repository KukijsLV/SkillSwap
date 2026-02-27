@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('messages.conversations') }}" class="text-blue-600 hover:text-blue-800">← Back to Conversations</a>
            <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $listing->title }}</h1>
            <p class="text-gray-600">Chat with {{ $listing->user->id === Auth::id() ? 'interested user' : 'listing creator' }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $listing->title }}</p>
                        <p class="text-sm text-gray-600 mt-1">
                            <span class="font-medium">Offers:</span> {{ $listing->offered_skill }}
                        </p>
                        <p class="text-sm text-gray-600">
                            <span class="font-medium">Wants:</span> {{ $listing->wanted_skill }}
                        </p>
                    </div>
                    <a href="{{ route('listings.show', $listing) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        View Listing →
                    </a>
                </div>
            </div>

            <!-- Messages -->
            <div class="space-y-4 mb-6 max-h-96 overflow-y-auto bg-gray-50 rounded-lg p-4">
                @forelse($messages as $message)
                    <div class="flex {{ $message->sender_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-xs {{ $message->sender_id === Auth::id() ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300' }} rounded-lg p-3">
                            <p class="text-sm mb-1 {{ $message->sender_id === Auth::id() ? 'opacity-90' : 'text-gray-500' }}">
                                {{ $message->sender->name }}
                            </p>
                            <p class="text-gray-900 {{ $message->sender_id === Auth::id() ? 'text-white' : '' }}">
                                {{ $message->body }}
                            </p>
                            <p class="text-xs mt-1 {{ $message->sender_id === Auth::id() ? 'text-blue-100' : 'text-gray-500' }}">
                                {{ $message->created_at->format('g:i A') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">No messages yet. Start the conversation!</p>
                @endforelse
            </div>

            <!-- Message Input -->
            <form action="{{ route('messages.store', $listing) }}" method="POST" class="flex gap-2">
                @csrf
                <input 
                    type="text" 
                    name="body" 
                    placeholder="Type your message..." 
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
