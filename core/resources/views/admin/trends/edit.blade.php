<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Trend Update') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if($errors->any())
                <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <form method="POST" action="{{ route('admin.trends.update', $trend) }}">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $trend->title)" required autofocus />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="pending" {{ old('status', $trend->status) === 'pending' ? 'selected' : '' }}>Pending (Draft)</option>
                            <option value="published" {{ old('status', $trend->status) === 'published' ? 'selected' : '' }}>Published (Live on Dashboard)</option>
                        </select>
                    </div>

                    <div class="mt-6">
                        <x-input-label for="summary" :value="__('Summary')" />
                        <textarea id="summary" name="summary" rows="5" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('summary', $trend->summary) }}</textarea>
                    </div>

                    <div class="mt-6">
                        <x-input-label for="bullet_points" :value="__('Bullet Points (JSON format by year)')" />
                        <p class="text-sm text-gray-500 mb-2">Example: {"1":["Learn HTML", "Learn CSS"], "2":["Learn React"]}</p>
                        <textarea id="bullet_points" name="bullet_points" rows="8" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm font-mono text-sm">{{ old('bullet_points', json_encode($trend->bullet_points, JSON_PRETTY_PRINT)) }}</textarea>
                    </div>

                    <div class="flex items-center gap-4 mt-6">
                        <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                        <a href="{{ route('admin.trends.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
