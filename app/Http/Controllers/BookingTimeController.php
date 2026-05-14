<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookingTime;

class BookingTimeController extends Controller
{
    public function index()
    {
        $bookingTimes = BookingTime::orderBy('time')->get();
        return view('admin.booking_times', compact('bookingTimes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'time' => 'required|string|max:10',
            'active' => 'boolean',
        ]);
        BookingTime::create($validated);
        return redirect()->route('admin.booking-times.index')->with('success', 'Booking time added!');
    }

    public function update(Request $request, $id)
    {
        $bookingTime = BookingTime::findOrFail($id);
        $validated = $request->validate([
            'time' => 'required|string|max:10',
            'active' => 'boolean',
        ]);
        $bookingTime->update($validated);
        return redirect()->route('admin.booking-times.index')->with('success', 'Booking time updated!');
    }

    public function destroy($id)
    {
        $bookingTime = BookingTime::findOrFail($id);
        $bookingTime->delete();
        return redirect()->route('admin.booking-times.index')->with('success', 'Booking time deleted!');
    }
}
