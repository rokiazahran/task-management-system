
<x-guest-layout>

<div style="width: 500px; max-width: 100%;"
class="max-w-sm bg-white rounded-xl shadow-lg p-4">

    <div class="text-center mb-7">
        
    <h1 style="color: #6c4ab6;" class="text-3xl font-bold">
    Task Manager
</h1>
        <p class="text-gray-500 mt-3 mb-4">
            Welcome back! Please login to your account.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-[#29243d] font-semibold" />

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-lg border-gray-300 focus:border-[#6c4ab6] focus:ring-[#6c4ab6]"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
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
                autocomplete="current-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-5">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-[#6c4ab6] focus:ring-[#6c4ab6]"
                >
                <span class="ms-2 text-sm text-gray-600">
                    Remember me
                </span>
            </label>
        </div>

        @if (Route::has('password.request'))
            <div class="mt-4 text-right">
                <a href="{{ route('password.request') }}"
                   class="text-sm text-[#6c4ab6] hover:underline">
                    Forgot your password?
                </a>
            </div>
        @endif

        <button type="submit"
    style="width: 100%; margin-top: 24px; padding: 12px; background-color: #6c4ab6; color: white; font-weight: bold; border: none; border-radius: 8px; cursor: pointer;">
    Log In
</button>

        <p class="text-center text-sm text-gray-600 mt-6">
            Don't have an account?
            <a href="{{ route('register') }}"
               class="text-[#6c4ab6] font-semibold hover:underline">
                Register
            </a>
        </p>

    </form>
</div>

</x-guest-layout>
