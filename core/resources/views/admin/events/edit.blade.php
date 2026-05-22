<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Event') }}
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
                <form method="POST" action="{{ route('admin.events.update', $event) }}">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" :value="__('Event Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $event->title)" required autofocus />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="date" :value="__('Event Date & Time')" />
                        <x-text-input id="date" name="date" type="datetime-local" class="mt-1 block w-full" :value="old('date', $event->date->format('Y-m-d\TH:i'))" required />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="speaker_name" :value="__('Speaker Name (Optional)')" />
                        <x-text-input id="speaker_name" name="speaker_name" type="text" class="mt-1 block w-full" :value="old('speaker_name', $event->speaker_name)" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="link" :value="__('Meeting Link / Location (Optional)')" />
                        <x-text-input id="link" name="link" type="text" class="mt-1 block w-full" :value="old('link', $event->link)" />
                    </div>

                    <div class="mt-6">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="5" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('description', $event->description) }}</textarea>
                    </div>

                    <div class="flex items-center gap-4 mt-6">
                        <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                        <a href="{{ route('admin.events.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
