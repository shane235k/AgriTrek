<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Enter your phone number to receive a login OTP via SMS.') }}
    </div>

    <form method="POST" action="{{ route('otp.send') }}">
        @csrf

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" required autofocus />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Login with Email') }}
            </a>
            <x-primary-button class="ms-3">
                {{ __('Send OTP') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
