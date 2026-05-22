<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Check your registration status below.') }}
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    @if (session('status_message'))
        <div class="mb-4 p-4 border rounded font-medium text-sm text-blue-600 bg-blue-50">
            {{ session('status_message') }}
        </div>
    @endif

    <form method="POST" action="{{ route('status.check.post') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Check Status') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
