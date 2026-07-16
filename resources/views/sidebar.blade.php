<aside class="w-full lg:w-72 bg-black text-white flex flex-col">

    <div class="px-6 py-8 border-b border-slate-800">
        <h1 class="text-xl font-bold leading-tight">
            Trans Sahel Auto Connect Admin
        </h1>
    </div>

    <div class="flex-1 py-6">

        <p class="px-6 text-xs uppercase tracking-[0.3em] text-slate-500 mb-4">
            Main Menu
        </p>

        <nav class="space-y-2 px-4">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-yellow-400 text-black' : 'hover:bg-slate-800 text-white' }}">
                Dashboard
            </a>

            <a href="{{ route('inventory.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('inventory.*') ? 'bg-yellow-400 text-black' : 'hover:bg-slate-800 text-white' }}">
                Inventory
            </a>

            @if(Auth::user()->isSuperAdmin())
                <a href="{{ route('attendance.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('attendance.*') ? 'bg-yellow-400 text-black' : 'hover:bg-slate-800 text-white' }}">
                    Attendance
                </a>

                <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('users.*') ? 'bg-yellow-400 text-black' : 'hover:bg-slate-800 text-white' }}">
                    Users
                </a>

                <a href="{{ route('settings') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('settings') || request()->routeIs('profile.edit') ? 'bg-yellow-400 text-black' : 'hover:bg-slate-800 text-white' }}">
                    Settings
                </a>
            @endif
        </nav>

    </div>

    <div class="p-5 border-t border-slate-800">
        <div class="bg-slate-900 rounded-xl p-4">
            <div class="font-semibold">
                {{ Auth::user()->name }}
            </div>
            <div class="text-sm text-slate-400">
                {{ Auth::user()->email }}
            </div>
            <div class="mt-2 inline-flex rounded-full bg-slate-800 px-2.5 py-1 text-xs uppercase tracking-[0.2em] text-yellow-400">
                {{ Auth::user()->role === 'super_admin' ? 'Super Admin' : 'Staff' }}
            </div>
        </div>
    </div>

</aside>