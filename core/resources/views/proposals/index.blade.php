<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-claude-900 leading-tight">
            {{ __('Session Proposals Voting Board') }}
        </h2>
    </x-slot>

    <div class="py-12 animate-fade-in">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="p-4 bg-green-50 text-green-800 border border-green-200 rounded text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="claude-card p-6 bg-white flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-claude-800 font-serif">Have an idea for a guest speaker or technical session?</p>
                <a href="{{ route('proposals.create') }}" class="btn-primary">
                    Suggest a Session
                </a>
            </div>

            <div class="space-y-4">
                @forelse($proposals as $proposal)
                    <div class="claude-card p-6 bg-white flex items-start gap-6">
                        <!-- Voting Column -->
                        <div class="flex flex-col items-center">
                            <form method="POST" action="{{ route('proposals.upvote', $proposal) }}">
                                @csrf
                                <button type="submit" class="p-2 rounded border transition {{ $proposal->user_has_voted ? 'text-claude-900 bg-claude-100 border-claude-200' : 'text-claude-800 border-transparent hover:text-claude-900 hover:bg-claude-100' }}">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path></svg>
                                </button>
                            </form>
                            <span class="text-lg font-bold mt-2 {{ $proposal->user_has_voted ? 'text-claude-900' : 'text-claude-800' }}">{{ $proposal->upvotes_count }}</span>
                        </div>
                        
                        <!-- Content Column -->
                        <div class="flex-grow">
                            <h3 class="text-lg font-bold text-claude-900 mb-1">{{ $proposal->title }}</h3>
                            <p class="text-xs font-semibold uppercase tracking-wider text-claude-800 mb-3">Proposed by {{ $proposal->user->name ?? 'A student' }} on {{ $proposal->created_at->format('M d, Y') }}</p>
                            <p class="text-claude-800 font-serif text-base leading-relaxed whitespace-pre-line">{{ $proposal->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="claude-card p-8 text-center bg-white">
                        <p class="text-claude-800 font-serif">No session proposals yet. Be the first to suggest one!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
