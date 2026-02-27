@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
        
        <div class="space-y-6">
            <!-- Custom Texts -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-xl font-bold">Texts</h2>
                    <a href="{{ route('texts.create') }}" class="text-blue-600 hover:text-blue-800 text-sm">Add New</a>
                </div>
                <p class="text-gray-600">Manage community texts. <a href="{{ route('texts.index') }}" class="text-blue-600 hover:text-blue-800">View all texts</a></p>
            </div>

            <!-- Listings -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-xl font-bold">Skill Swaps</h2>
                    <a href="{{ route('listings.create') }}" class="text-blue-600 hover:text-blue-800 text-sm">Post New</a>
                </div>
                <p class="text-gray-600">Browse and manage skill listings. <a href="{{ route('listings.index') }}" class="text-blue-600 hover:text-blue-800">Browse listings</a></p>
            </div>

            <!-- Messages -->
            <div>
                <h2 class="text-xl font-bold mb-3">Messages</h2>
                <p class="text-gray-600">View community discussions. <a href="{{ route('messages.conversations') }}" class="text-blue-600 hover:text-blue-800">View messages</a></p>
            </div>

            <!-- Quick Actions -->
            <div class="space-y-2 pt-4 border-t border-gray-300">
                <h3 class="text-lg font-bold mb-3">Quick Actions</h3>
                <ul class="space-y-1">
                    <li><a href="{{ route('listings.index') }}" class="text-blue-600 hover:text-blue-800">Browse all listings</a></li>
                    <li><a href="{{ route('listings.create') }}" class="text-blue-600 hover:text-blue-800">Post a new listing</a></li>
                    <li><a href="{{ route('texts.index') }}" class="text-blue-600 hover:text-blue-800">View all texts</a></li>
                    <li><a href="{{ route('texts.create') }}" class="text-blue-600 hover:text-blue-800">Add new text</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

