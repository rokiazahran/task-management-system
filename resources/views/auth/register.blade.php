
<x-guest-layout>

<div style="width: 500px; max-width: 100%;"
class="max-w-sm bg-white rounded-xl shadow-lg p-4">

    <div class="text-center mb-7">
        
    <h1 style="color: #6c4ab6;" class="text-3xl font-bold">
    Task Manager
</h1>
        <p class="text-gray-500 mt-2">
            Create your account to get started.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" class="text-[#29243d] font-semibold" />

            <x-text-input
                id="name"
                class="block mt-2 w-full rounded-lg border-gray-300 focus:border-[#6c4ab6] focus:ring-[#6c4ab6]"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-input-label for="email" :value="__('Email Address')" class="text-[#29243d] font-semibold" />

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-lg border-gray-300 focus:border-[#6c4ab6] focus:ring-[#6c4ab6]"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" class="text-[#29243d] font-semibold" />

            <x-text-input
                id="password"
                class="block mt-2 w-full rounded-lg border-gray-300 focus:border-[#6c4ab6] focus:ring-[#6c4ab6]"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-[#29243d] font-semibold" />

            <x-text-input
                id="password_confirmation"
                class="block mt-2 w-full rounded-lg border-gray-300 focus:border-[#6c4ab6] focus:ring-[#6c4ab6]"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit"
    style="width: 100%; margin-top: 28px; padding: 12px; background-color: #6c4ab6; color: white; font-weight: bold; border: none; border-radius: 8px; cursor: pointer;">
    Register
</button>

        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?
            <a href="{{ route('login') }}"
               class="text-[#6c4ab6] font-semibold hover:underline">
                Log In
            </a>
        </p>

    </form>
</div>

</x-guest-layout>
