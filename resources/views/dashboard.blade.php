@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-6">Panelis</h1>
        
        <div class="space-y-6">
            <!-- Custom Texts -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-xl font-bold">Teksti</h2>
                    <a href="{{ route('texts.create') }}" class="text-blue-600 hover:text-blue-800 text-sm">Pievienot jaunu</a>
                </div>
                <p class="text-gray-600">Pārvaldīt kopienas tekstus. <a href="{{ route('texts.index') }}" class="text-blue-600 hover:text-blue-800">Skatīt visus tekstus</a></p>
            </div>

            <!-- Listings -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-xl font-bold">Prasmju apmaiņas</h2>
                    <a href="{{ route('listings.create') }}" class="text-blue-600 hover:text-blue-800 text-sm">Izveidot jaunu</a>
                </div>
                <p class="text-gray-600">Meklēt iesniegumus <a href="{{ route('listings.index') }}" class="text-blue-600 hover:text-blue-800">Pārlūkot sludinājumus</a></p>
            </div>

            <!-- Messages -->
            <div>
                <h2 class="text-xl font-bold mb-3">Ziņojumi</h2>
                <p class="text-gray-600">Skatīt kopienas diskusijas. <a href="{{ route('messages.conversations') }}" class="text-blue-600 hover:text-blue-800">Skatīt ziņojumus</a></p>
            </div>

            <!-- Quick Actions -->
            <div class="space-y-2 pt-4 border-t border-gray-300">
                <h3 class="text-lg font-bold mb-3">Ātrās darbības</h3>
                <ul class="space-y-1">
                    <li><a href="{{ route('listings.index') }}" class="text-blue-600 hover:text-blue-800">Pārlūkot visus sludinājumus</a></li>
                    <li><a href="{{ route('listings.create') }}" class="text-blue-600 hover:text-blue-800">Izveidot jaunu sludinājumu</a></li>
                    <li><a href="{{ route('texts.index') }}" class="text-blue-600 hover:text-blue-800">Skatīt visus tekstus</a></li>
                    <li><a href="{{ route('texts.create') }}" class="text-blue-600 hover:text-blue-800">Pievienot jaunu tekstu</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

