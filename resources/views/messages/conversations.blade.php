@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">My Conversations</h1>

        <div class="bg-white shadow rounded-lg">
            @if(count($conversations) > 0)
                <div class="divide-y">
                    @foreach($conversations as $senderId => $messages)
                        @php
                            $lastMessage = $messages->first();
                            $sender = $lastMessage->sender;
                            $listing = $lastMessage->listing;
                        @endphp
                        <a href="{{ route('messages.thread', [$listing, $senderId]) }}" class="block p-4 hover:bg-gray-50 transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $sender->name }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">Par: {{ $listing->title }}</p>
                                    <p class="text-gray-700 truncate">{{ $lastMessage->body }}</p>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="text-xs text-gray-500">{{ $lastMessage->created_at->diffForHumans() }}</p>
                                    @if($lastMessage->read_at === null && $lastMessage->recipient_id === Auth::id())
                                        <span class="inline-block mt-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full">
                                            New
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center">
                    <p class="text-gray-500 text-lg">No conversations yet.</p>
                    <a href="{{ route('listings.index') }}" class="text-blue-600 hover:text-blue-800">Browse listings</a> to start chatting!
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
