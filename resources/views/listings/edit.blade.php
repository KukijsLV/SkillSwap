@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-3xl font-bold mb-6 text-gray-900">Rediģēt sludinājumu</h1>

        <form action="{{ route('listings.update', $listing) }}" method="POST">
            @csrf
            @method('PATCH')

            <!-- Category -->
            <div class="mb-4">
                <label for="category" class="block text-gray-700 font-semibold mb-2">Kategorija</label>
                <select id="category" name="category" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category') border-red-500 @enderror" 
                    required>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ old('category', $listing->category) === $category ? 'selected' : '' }}>{{ ucfirst($category) }}</option>
                    @endforeach
                </select>
                @error('category')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Title -->
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Virsraksts</label>
                <input type="text" id="title" name="title" value="{{ old('title', $listing->title) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror" 
                    placeholder="Ievadiet sludinājuma virsrakstu" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Apraksts</label>
                <textarea id="description" name="description" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror" 
                    rows="4" placeholder="Aprakstiet savu sludinājumu" required>{{ old('description', $listing->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Offered Skill -->
            <div class="mb-4">
                <label for="offered_skill" class="block text-gray-700 font-semibold mb-2">Piedāvātā prasme</label>
                <input type="text" id="offered_skill" name="offered_skill" value="{{ old('offered_skill', $listing->offered_skill) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('offered_skill') border-red-500 @enderror" 
                    placeholder="Kādu prasmju piedāvājat?" required>
                @error('offered_skill')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Wanted Skill -->
            <div class="mb-4">
                <label for="wanted_skill" class="block text-gray-700 font-semibold mb-2">Vēlamā prasme</label>
                <input type="text" id="wanted_skill" name="wanted_skill" value="{{ old('wanted_skill', $listing->wanted_skill) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('wanted_skill') border-red-500 @enderror" 
                    placeholder="Kādu prasmju meklējat?" required>
                @error('wanted_skill')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label for="status" class="block text-gray-700 font-semibold mb-2">Statuss</label>
                <select id="status" name="status" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror" 
                    required>
                    <option value="active" {{ old('status', $listing->status) === 'active' ? 'selected' : '' }}>Aktīvs</option>
                    <option value="completed" {{ old('status', $listing->status) === 'completed' ? 'selected' : '' }}>Pabeigts</option>
                    <option value="inactive" {{ old('status', $listing->status) === 'inactive' ? 'selected' : '' }}>Neaktīvs</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-between items-center">
                <a href="{{ route('listings.show', $listing) }}" class="text-gray-600 hover:text-gray-800">Atcelt</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                    Atjaunināt sludinājumu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
