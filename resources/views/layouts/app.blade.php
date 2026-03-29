<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillSwap - Apmainies ar prasmēm</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('listings.index') }}" class="text-2xl font-bold text-blue-600">SkillSwap</a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('listings.index') }}" class="text-gray-700 hover:text-blue-600">Pārlūkot</a>
                        <a href="{{ route('listings.create') }}" class="text-gray-700 hover:text-blue-600">Izveidot sludinājumu</a>
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">Panelis</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-red-600">Izrakstīties</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Ienākt</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Reģistrēties</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded border border-red-400">
                <strong>Lūdzu, labojiet šādas kļūdas:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded border border-green-400">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto py-8 px-4">
            <div class="grid grid-cols-3 gap-8">
                <div>
                    <h3 class="font-bold mb-4">SkillSwap</h3>
                    <p class="text-gray-400">Kopienas vadīta prasmju apmaiņas platforma.</p>
                </div>
                <div>
                    <h3 class="font-bold mb-4">Saites</h3>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="{{ route('listings.index') }}" class="hover:text-white">Pārlūkot sludinājumus</a></li>
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="hover:text-white">Panelis</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold mb-4">Konts</h3>
                    <ul class="text-gray-400 space-y-2">
                        @guest
                            <li><a href="{{ route('login') }}" class="hover:text-white">Ienākt</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white">Reģistrēties</a></li>
                        @endguest
                        @auth
                            <li><a href="{{ route('listings.index') }}" class="hover:text-white">Pārlūkot sludinājumus</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
