
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Météo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <form action="{{ route('weather.show') }}" method="GET" class="mt-6 flex flex-col gap-4 rounded-lg bg-white p-6 shadow-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="city" class="block text-sm font-medium text-gray-700">Ville</label>
                    <input
                        id="city"
                        name="city"
                        type="search"
                        value="{{ old('city', $city ?? '') }}"
                        placeholder="Ex. Dijon, Paris..."
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                    @error('city')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <x-primary-button>Search</x-primary-button>
            </form>

            @if ($weather)
                <div class="mt-6 overflow-hidden rounded-2xl shadow-lg">
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-medium uppercase tracking-widest text-sky-100">Weather</p>
                                <h3 class="mt-2 text-2xl font-semibold">
                                    {{ $weather['name'] }} , <span class="text-sky-100">{{ $weather['sys']['country'] }}</span>
                                </h3>
                                <p class="mt-1 text-lg capitalize">
                                    {{ $weather['weather'][0]['description'] }}
                                </p>
                            </div>
                            <p class="text-6xl font-light tracking-tight">
                                {{ round($weather['main']['temp']) }}<span class="align-top text-3xl">°C</span>
                            </p>
                        </div>

                        <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-white/15 p-4">
                                <p class="text-sm text-sky-100">Humidity</p>
                                <p class="mt-1 text-xl font-semibold">{{ $weather['main']['humidity'] }}%</p>
                            </div>
                            <div class="rounded-xl bg-white/15 p-4">
                                <p class="text-sm text-sky-100">Wind</p>
                                <p class="mt-1 text-xl font-semibold">{{ $weather['wind']['speed'] }} m/s</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
