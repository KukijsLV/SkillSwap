@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-4xl font-bold text-gray-900">SkillSwap</h1>
                <a href="{{ route('listings.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                    Pievienot Ierakstu
                </a>
            </div>
            <p class="text-gray-600 text-lg">Iemaini vai iegūsti jaunas prasmes no citiem</p>
        </div>

        <!-- Search Bar -->
        <div class="bg-white shadow rounded-lg p-6 mb-8">
            <form action="{{ route('listings.search') }}" method="GET" class="flex gap-4 flex-wrap">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search by skill, category..." 
                    value="{{ $search ?? '' }}"
                    class="flex-1 min-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <select 
                    name="category" 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white"
                >
                    <option value="">Kategorijas</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>
                            {{ ucfirst($cat) }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                    Meklēt
                </button>
                @if($search || $category)
                    <a href="{{ route('listings.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-6 rounded-lg">
                        Notīrīt
                    </a>
                @endif
            </form>
        </div>

        <!-- Listings Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @forelse($listings as $listing)
                <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">{{ $listing->title }}</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1">{{ ucfirst($listing->category) }}</span>
                                </p>
                            </div>
                        </div>

                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($listing->description, 100) }}</p>

                        <div class="bg-gray-50 rounded p-3 mb-4 text-sm">
                            <div class="mb-2">
                                <span class="font-semibold text-gray-700">Piedāvā:</span>
                                <p class="text-green-600">{{ $listing->offered_skill }}</p>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Vēlas:</span>
                                <p class="text-blue-600">{{ $listing->wanted_skill }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mb-4">
                            <div class="text-sm text-gray-500">
                                <p class="font-medium text-gray-900">{{ $listing->user->name ?? 'Anonymous' }}</p>
                                <p class="text-xs">{{ $listing->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <a href="{{ route('listings.show', $listing) }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                            Parādīt Detalizēti
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Nav atrastu ierakstu. Esi pirmais kad publicē!</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $listings->links() }}
        </div>
    </div>
</div>
@endsection
