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
                    <h2 class="text-3xl font-bold text-black">
                        Create Account
                    </h2>

                    <p class="text-black-200 mt-2">
                        Register to access the admin dashboard
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Full Name" />
                        <x-text-input
                            id="name"
                            class="block mt-1 w-full rounded-xl"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            autofocus
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="email" value="Email Address" />
                        <x-text-input
                            id="email"
                            class="block mt-1 w-full rounded-xl"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password" value="Password" />
                        <x-text-input
                            id="password"
                            class="block mt-1 w-full rounded-xl"
                            type="password"
                            name="password"
                            required
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label
                            for="password_confirmation"
                            value="Confirm Password"
                        />
                        <x-text-input
                            id="password_confirmation"
                            class="block mt-1 w-full rounded-xl"
                            type="password"
                            name="password_confirmation"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-6 bg-yellow-400 hover:bg-yellow-500 text-white font-medium py-3 rounded-xl transition"
                    >
                        Create Account
                    </button>

                    <div class="text-center mt-6">
                        <a
                            href="{{ route('login') }}"
                            class="text-yellow-400 hover:text-yellow-500"
                        >
                            Already have an account?
                        </a>
                    </div>
                </form>

            </div>
        </div>

    </div>
</x-guest-layout>