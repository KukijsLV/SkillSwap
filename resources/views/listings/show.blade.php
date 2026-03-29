@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $listing->title }}</h1>
                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ ucfirst($listing->category) }}</span>
                        <span class="bg-{{ $listing->status === 'active' ? 'green' : ($listing->status === 'completed' ? 'gray' : 'yellow') }}-100 text-{{ $listing->status === 'active' ? 'green' : ($listing->status === 'completed' ? 'gray' : 'yellow') }}-800 px-2 py-1 rounded">{{ ucfirst($listing->status) }}</span>
                    </div>
                </div>
                @can('update', $listing)
                    <div class="flex space-x-2">
                        <a href="{{ route('listings.edit', $listing) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Rediģēt</a>
                        <form action="{{ route('listings.destroy', $listing) }}" method="POST" onsubmit="return confirm('Vai tiešām vēlaties dzēst šo sludinājumu?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Dzēst</button>
                        </form>
                    </div>
                @endcan
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-semibold mb-4 text-gray-900">Apraksts</h3>
                    <p class="text-gray-700 mb-6">{{ $listing->description }}</p>

                    <div class="space-y-4">
                        <div>
                            <h4 class="font-semibold text-gray-900">Piedāvā</h4>
                            <p class="text-gray-700">{{ $listing->offered_skill }}</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Meklē</h4>
                            <p class="text-gray-700">{{ $listing->wanted_skill }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    @if($listing->user)
                        <h3 class="text-xl font-semibold mb-4 text-gray-900">Publicēja</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900">{{ $listing->user->name }}</h4>
                            <p class="text-gray-600">{{ $listing->user->email }}</p>
                            @if($listing->user->bio)
                                <p class="text-gray-700 mt-2">{{ $listing->user->bio }}</p>
                            @endif
                            <p class="text-sm text-gray-500 mt-2">Biedrs kopš {{ $listing->user->created_at->format('M d, Y') }}</p>
                        </div>
                    @else
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-700">Anonīms sludinājums</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500">Publicēts {{ $listing->created_at->format('M d, Y') }}</p>
            </div>

            <div class="mt-6">
                <a href="{{ route('listings.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">&larr; Atpakaļ uz sludinājumiem</a>
            </div>
        </div>
    </div>
</div>
@endsection
