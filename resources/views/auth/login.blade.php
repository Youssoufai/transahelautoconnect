<x-guest-layout>
    <div class="min-h-screen flex bg-slate-100">

        <!-- Left Panel -->
        <div class="hidden lg:flex lg:w-1/2 bg-black text-white p-12 flex-col justify-center">
            <h1 class="text-5xl font-bold mb-4">
              Trans Sahel Auto Connect Inventory & Attendance System
            </h1>

            <p class="text-lg text-indigo-100 max-w-md">
                Manage inventory, track attendance, monitor users and view
                real-time analytics from a single dashboard.
            </p>
        </div>

        <!-- Right Panel -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

                <div class="mb-8 text-center">
                    <h2 class="text-3xl font-bold text-slate-900">
                        Welcome Back
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Login to access your dashboard
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div>
                        <x-input-label
                            for="email"
                            value="Email Address"
                        />

                        <x-text-input
                            id="email"
                            class="block mt-1 w-full rounded-xl"
                            type="email"
                            name="email"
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

                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label
                            for="password"
                            value="Password"
                        />

                        <x-text-input
                            id="password"
                            class="block mt-1 w-full rounded-xl"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                        />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mt-4">

                        <label
                            for="remember_me"
                            class="inline-flex items-center"
                        >
                            <input
                                id="remember_me"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                name="remember"
                            >

                            <span class="ms-2 text-sm text-slate-600">
                                Remember me
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-sm text-yellow-400 hover:text-yellow-500"
                            >
                                Forgot Password?
                            </a>
                        @endif

                    </div>

                    <button
                        type="submit"
                        class="w-full mt-6 bg-yellow-400 hover:bg-yellow-500 text-white font-medium py-3 rounded-xl transition"
                    >
                        Log In
                    </button>

                    <div class="text-center mt-6">
                        <a
                            href="{{ route('register') }}"
                            class="text-yellow-400 hover:text-yellow-500"
                        >
                            Don't have an account? Register
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</x-guest-layout>