
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Weather Test') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
            @if ($weather)
                <div class="mt-6 overflow-hidden rounded-2xl bg-grey text-white shadow-lg">
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-medium uppercase tracking-widest text-sky-100">Météo actuelle</p>
                                <h3 class="mt-2 text-2xl font-semibold capitalize">
                                    {{ $weather['weather'][0]['description'] }}
                                </h3>
                            </div>
                            <p class="text-6xl font-light tracking-tight">
                                {{ round($weather['main']['temp']) }}<span class="align-top text-3xl">°C</span>
                            </p>
                        </div>

                        <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-white/15 p-4">
                                <p class="text-sm text-sky-100">Humidité</p>
                                <p class="mt-1 text-xl font-semibold">{{ $weather['main']['humidity'] }}%</p>
                            </div>
                            <div class="rounded-xl bg-white/15 p-4">
                                <p class="text-sm text-sky-100">Vent</p>
                                <p class="mt-1 text-xl font-semibold">{{ $weather['wind']['speed'] }} m/s</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
