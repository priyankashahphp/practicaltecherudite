<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <h2>Email Verification</h2>
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            Please enter the 6-digit verification code that was sent to your email.
        </div>

        <form method="POST" action="{{ route('verification.code.submit') }}">
            @csrf

            <!-- Email (readonly or hidden) -->
            <input type="hidden" name="email" value="{{ old('email', $email ?? '') }}">

            <!-- Code -->
            <div>
                <x-input-label for="code" :value="__('Verification Code')" />
                <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code')" required autofocus />
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Verify Email') }}
                </x-primary-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
