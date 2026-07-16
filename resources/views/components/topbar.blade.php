<div
    x-data="{ dropdown:false }"
    class="bg-white border-b px-4 py-4 sm:px-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

    <div>

        <h1 class="text-2xl font-bold text-slate-900">
            Inventory
        </h1>

        <p class="text-slate-500">
            Trans Sahel Auto Connect Admin / Inventory
        </p>

    </div>

    <div class="flex items-center gap-6">

        <input
            type="text"
            placeholder="Search..."
            class="w-full md:w-72 rounded-xl border border-yellow-200 px-4 py-3">

        <button class="relative">

            🔔

            <span class="absolute -top-2 -right-2 bg-indigo-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                3
            </span>

        </button>

        <div class="relative">

            <button
                @click="dropdown=!dropdown"
                class="flex items-center gap-3 bg-slate-50 px-4 py-2 rounded-xl">

                <img
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
                    class="w-10 h-10 rounded-full">

                <div class="text-left">

                    <div class="font-semibold">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="text-xs text-slate-500">
                        {{ Auth::user()->role === 'super_admin' ? 'Super Admin' : 'Staff' }}
                    </div>

                </div>

                <svg class="w-4 h-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 9l-7 7-7-7"/>
                </svg>

            </button>

            <div
                x-show="dropdown"
                @click.away="dropdown=false"
                x-transition
                class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-lg border z-50">

                <a href="{{ route('profile.edit') }}"
                   class="block px-5 py-3 hover:bg-slate-50">
                    Profile
                </a>

                <a href="#"
                   class="block px-5 py-3 hover:bg-slate-50">
                    Settings
                </a>

                <hr>

                <form method="POST"
                      action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="w-full text-left px-5 py-3 text-red-600 hover:bg-red-50">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>