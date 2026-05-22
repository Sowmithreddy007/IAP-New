<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Review AI Suggestion for Roadmap: Year ') . $suggestion->roadmap->year }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">
                            {{ __('AI Reasoning') }}
                        </h2>
                    </header>
                    <div class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-md">
                        <p class="text-sm text-gray-700">{{ $suggestion->reason }}</p>
                    </div>
                </section>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Current Structure -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg overflow-auto max-h-[600px]">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 mb-4 text-red-600">
                            {{ __('Current Structure') }}
                        </h2>
                    </header>
                    <pre class="text-xs bg-gray-100 p-4 rounded">{{ json_encode($suggestion->roadmap->structure, JSON_PRETTY_PRINT) }}</pre>
                </div>

                <!-- Proposed Structure -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg overflow-auto max-h-[600px]">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 mb-4 text-green-600">
                            {{ __('Proposed Structure') }}
                        </h2>
                    </header>
                    <pre class="text-xs bg-gray-100 p-4 rounded border-2 border-green-200">{{ json_encode($suggestion->proposed_structure, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>

            @if($suggestion->status === 'pending')
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg flex justify-end gap-4">
                    <form method="POST" action="{{ route('admin.suggestions.discard', $suggestion) }}">
                        @csrf
                        @method('PATCH')
                        <x-danger-button>Discard Suggestion</x-danger-button>
                    </form>
                    
                    <form method="POST" action="{{ route('admin.suggestions.apply', $suggestion) }}">
                        @csrf
                        @method('PATCH')
                        <x-primary-button class="!bg-green-600 hover:!bg-green-700">Apply to Live Roadmap</x-primary-button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
