<nav class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('listings.index') }}" class="text-2xl font-bold text-blue-600">
                        SkillSwap
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('listings.index')" :active="request()->routeIs('listings.*')">
                        {{ __('Skatīt Ierakstus') }}
                    </x-nav-link>
                    <x-nav-link :href="route('listings.create')" :active="request()->routeIs('listings.create')">
                        {{ __('Pievienot Ierakstu') }}
                    </x-nav-link>
                    <x-nav-link :href="route('texts.index')" :active="request()->routeIs('texts.*')">
                        {{ __('Piezīmes') }}
                    </x-nav-link>
                </div>
            </div>
        </div>
    </div>
</nav>
