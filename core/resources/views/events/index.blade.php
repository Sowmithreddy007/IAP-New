<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-claude-900 leading-tight">
            {{ __('Upcoming Sessions & Events') }}
        </h2>
    </x-slot>

    <div class="py-12 animate-fade-in">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="p-4 bg-green-50 text-green-800 border border-green-200 rounded text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 text-red-800 border border-red-200 rounded text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($events as $event)
                    <div class="claude-card bg-white flex flex-col overflow-hidden">
                        <div class="p-6 flex-grow">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs font-semibold uppercase tracking-wider text-claude-900 bg-claude-100 px-2.5 py-1 rounded">
                                    {{ $event->date->format('M d, Y - h:i A') }}
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-claude-900 mb-2">{{ $event->title }}</h3>
                            @if($event->speaker_name)
                                <p class="text-xs font-semibold uppercase tracking-wider text-claude-800 mb-4">Speaker: <span class="text-claude-900 font-bold">{{ $event->speaker_name }}</span></p>
                            @endif
                            <p class="text-claude-800 font-serif text-sm mb-4 line-clamp-3 leading-relaxed">
                                {{ $event->description }}
                            </p>
                        </div>
                        <div class="bg-claude-50 px-6 py-4 border-t border-claude-200">
                            @if($event->registrations()->where('user_id', auth()->id())->exists())
                                <button disabled class="w-full bg-claude-100 text-claude-800 border border-claude-200 px-4 py-2 rounded font-bold text-sm text-center cursor-default">
                                    Registered
                                </button>
                                @if($event->link)
                                    <div class="mt-2 text-center text-xs">
                                        <a href="{{ $event->link }}" target="_blank" class="text-claude-900 hover:underline font-bold">Join Meeting</a>
                                    </div>
                                @endif
                            @else
                                <form method="POST" action="{{ route('events.register', $event) }}" x-data="{ loading: false }" @submit="loading = true">
                                    @csrf
                                    <button type="submit" class="w-full btn-primary" x-bind:class="{ 'opacity-75 cursor-not-allowed': loading }" x-bind:disabled="loading">
                                        <span x-show="!loading">Register</span>
                                        <span x-show="loading" x-cloak class="flex items-center gap-2">
                                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Registering...
                                        </span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center bg-white claude-card flex flex-col items-center">
                        <svg class="mx-auto h-12 w-12 text-claude-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-bold text-claude-900">No upcoming events</h3>
                        <p class="mt-1 text-sm text-claude-800 font-serif">Check back later for new sessions.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
