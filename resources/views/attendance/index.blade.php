<x-app-layout>
    <div class="flex flex-col gap-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Attendance</h1>
                <p class="text-slate-500 mt-1">Staff can check in and Super Admin can review attendance logs.</p>
            </div>

            <form method="POST" action="{{ route('attendance.check-in') }}" class="flex gap-3">
                @csrf
                <input
                    type="text"
                    name="name"
                    placeholder="Your name"
                    class="rounded-xl border border-slate-300 px-4 py-3 w-72"
                    required>
                <button type="submit" class="rounded-xl bg-yellow-400 px-5 py-3 text-slate-900 font-semibold hover:bg-yellow-500">Check in</button>
            </form>
        </div>

        @if(session('success'))
            <div class="rounded-3xl bg-green-50 border border-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Logged by</th>
                        <th class="p-4">Checked in at</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $attendance)
                        <tr class="border-t hover:bg-slate-50">
                            <td class="p-4 font-semibold text-slate-900">{{ $attendance->name }}</td>
                            <td class="p-4 text-slate-600">{{ $attendance->user?->name ?? 'Unknown' }}</td>
                            <td class="p-4 text-slate-600">{{ $attendance->checked_in_at->format('M j, Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
