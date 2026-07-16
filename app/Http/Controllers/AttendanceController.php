<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        return view('attendance.index', [
            'attendances' => Attendance::latest()->get(),
        ]);
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Attendance::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'checked_in_at' => now(),
        ]);

        return redirect()->route('attendance.index')->with('success', 'Checked in successfully.');
    }
}
