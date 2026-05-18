<x-guest-layout>

    {{-- Title --}}
    <div class="text-center mb-6">
        <h2
            class="text-2xl font-bold"
            style="color:#f97316;"
        >
            Laravel Blog
        </h2>

        <p
            class="text-sm mt-1"
            style="color:#6b7280;"
        >
            Admin Login
        </p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />


    {{-- Login Form --}}
    <form
        method="POST"
        action="{{ route('login') }}"
    >
        @csrf


        {{-- Email --}}
        <div>
            <x-input-label
                for="email"
                :value="__('Email')"
                class="font-bold text-gray-700"
            />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="block mt-1 w-full"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>


        {{-- Password --}}
        <div class="mt-4">
            <x-input-label
                for="password"
                :value="__('Password')"
            />

            <x-text-input
                id="password"
                name="password"
                type="password"
                class="block mt-1 w-full"
                required
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>


        {{-- Remember Me --}}
        <div class="block mt-4">
            <label
                for="remember_me"
                class="inline-flex items-center"
            >
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                >

                <span class="ms-2 text-sm text-gray-600">
                    {{ __('Remember me') }}
                </span>
            </label>
        </div>


        {{-- Login Button --}}
        <div class="flex justify-end mt-4">
            <button
                type="submit"
                class="px-6 py-2 rounded text-white font-semibold hover:opacity-90 transition"
                style="background:linear-gradient(to right,#f97316,#ef4444); border:none;"
            >
                Log in
            </button>
        </div>

    </form>

</x-guest-layout>