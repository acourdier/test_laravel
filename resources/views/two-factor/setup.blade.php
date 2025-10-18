<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Two-Factor Authentication') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('recovery_codes'))
                        <div class="mb-6 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded">
                            <h3 class="font-bold mb-2">Recovery Codes</h3>
                            <p class="mb-2">Save these recovery codes in a safe place. They can be used to access your account if you lose your 2FA device.</p>
                            <ul class="list-disc list-inside font-mono text-sm">
                                @foreach (session('recovery_codes') as $code)
                                    <li>{{ $code }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (!$enabled)
                        <h3 class="text-lg font-bold mb-4">Enable Two-Factor Authentication</h3>

                        <div class="mb-6">
                            <p class="mb-4">Two-factor authentication adds an additional layer of security to your account. Scan the QR code below with your authenticator app (Google Authenticator, Authy, etc.).</p>

                            <div class="mb-4">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrCodeUrl) }}" alt="QR Code">
                            </div>

                            <p class="mb-2 text-sm text-gray-600">Or enter this secret key manually:</p>
                            <p class="font-mono bg-gray-100 p-2 rounded mb-4">{{ $secret }}</p>
                        </div>

                        <form method="POST" action="{{ route('two-factor.enable') }}" class="mb-4">
                            @csrf
                            <div class="mb-4">
                                <label for="code" class="block text-sm font-medium text-gray-700">Enter verification code from your app:</label>
                                <input type="text" id="code" name="code" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                    placeholder="000000">
                                @error('code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Enable Two-Factor Authentication
                            </button>
                        </form>
                    @else
                        <h3 class="text-lg font-bold mb-4 text-green-600">Two-Factor Authentication is Enabled</h3>

                        <p class="mb-4">Your account is protected with two-factor authentication.</p>

                        <form method="POST" action="{{ route('two-factor.disable') }}" class="mb-4">
                            @csrf
                            <div class="mb-4">
                                <label for="password" class="block text-sm font-medium text-gray-700">Enter your password to disable:</label>
                                <input type="password" id="password" name="password" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Disable Two-Factor Authentication
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
