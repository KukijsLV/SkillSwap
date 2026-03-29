@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Prasmju sludinājumi</h1>
                <p class="text-gray-600">Apmainies prasmēm ar citiem kopienā.</p>
            </div>
            @auth
                <a href="{{ route('listings.create') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold">+ Izveidot sludinājumu</a>
            @endauth
        </div>

        <!-- Search Form -->
        <form action="{{ route('listings.search') }}" method="GET" class="bg-white p-6 rounded-lg shadow mb-8">
            <div class="flex gap-4 flex-wrap items-end">
                <div class="flex-1 min-w-64">
                    <label class="block text-gray-700 font-semibold mb-2">Meklēt prasmju</label>
                    <input type="text" name="search" placeholder="Meklēt prasmju..." value="{{ $search ?? '' }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex-1 min-w-48">
                    <label class="block text-gray-700 font-semibold mb-2">Kategorija</label>
                    <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Visas kategorijas</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ (isset($category) && $category === $cat) ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">Meklēt</button>
                @if(isset($search) || isset($category))
                    <a href="{{ route('listings.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Notīrīt</a>
                @endif
            </div>
        </form>

        <!-- Listings Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($listings as $listing)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
                    <h2 class="text-xl font-bold text-blue-600 mb-2">
                        <a href="{{ route('listings.show', $listing) }}" class="hover:underline">{{ $listing->title }}</a>
                    </h2>
                    <p class="text-gray-700 mb-4 line-clamp-3">{{ $listing->description }}</p>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center justify-between">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-sm font-semibold">
                                📝 Piedāvā: {{ $listing->offered_skill }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded text-sm font-semibold">
                                ⭐ Meklē: {{ $listing->wanted_skill }}
                            </span>
                        </div>
                    </div>
                    
                    <p class="text-sm text-gray-500 mb-2">Kategorija: <strong>{{ ucfirst($listing->category) }}</strong></p>
                    
                    @if($listing->user)
                        <p class="text-sm font-semibold text-gray-800 mb-4">No: {{ $listing->user->name }}</p>
                    @endif

                    <div class="flex gap-2">
                        <a href="{{ route('listings.show', $listing) }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded text-center hover:bg-blue-700">Skatīt</a>
                        @can('update', $listing)
                            <a href="{{ route('listings.edit', $listing) }}" class="flex-1 bg-yellow-600 text-white px-4 py-2 rounded text-center hover:bg-yellow-700">Rediģēt</a>
                        @endcan
                        @can('delete', $listing)
                            <form action="{{ route('listings.destroy', $listing) }}" method="POST" class="flex-1" onsubmit="return confirm('Dzēst šo sludinājumu?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Dzēst</button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-600 text-lg">No listings found. @auth <a href="{{ route('listings.create') }}" class="text-blue-600 hover:underline">Be the first to create one!</a> @endauth</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $listings->links() }}
        </div>
    </div>
</div>
@endsection
</html>