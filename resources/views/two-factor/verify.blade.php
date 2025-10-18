<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Please enter your two-factor authentication code to continue.') }}
    </div>

    <form method="POST" action="{{ route('two-factor.validate') }}">
        @csrf

        <!-- Code -->
        <div>
            <x-input-label for="code" :value="__('Authentication Code')" />
            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" required autofocus autocomplete="off" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
            <p class="mt-2 text-xs text-gray-500">Enter the 6-digit code from your authenticator app, or use a recovery code.</p>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Verify') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
