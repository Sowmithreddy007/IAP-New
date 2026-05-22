<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-claude-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 animate-fade-in">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="claude-card overflow-hidden bg-white p-8">
                <h3 class="text-xl font-bold text-claude-900 mb-2">Welcome Back</h3>
                <p class="text-claude-800 text-base font-serif">
                    {{ __("You're successfully logged in to the SPECANCIENS Industry Awareness Portal.") }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
