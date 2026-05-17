<?php

namespace App\Http\Controllers;

use App\Models\BloodTest;
use App\Models\BloodTestBooking;
use Illuminate\Http\Request;

class BloodTestController extends Controller
{
    private array $slots = [
        '9–11 AM',
        '11–1 PM',
        '2–4 PM',
        '4–6 PM',
    ];

    /*
    |--------------------------------------------------------------------------
    | Show blood tests
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $tests = BloodTest::where('is_active', true)->latest()->get();

        return view('blood-tests', [
            'tests' => $tests,
            'slots' => $this->slots,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Book test
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'blood_test_id' => 'required|exists:blood_tests,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|in:' . implode(',', $this->slots),
        ]);

        BloodTestBooking::create([
            'user_id' => auth()->id(),
            'blood_test_id' => $request->blood_test_id,
            'booking_date' => $request->booking_date,
            'time_slot' => $request->time_slot,
            'status' => 'booked',
        ]);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Blood test booked successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Customer bookings
    |--------------------------------------------------------------------------
    */
    public function bookings()
    {
        $bookings = BloodTestBooking::where('user_id', auth()->id())
            ->with(['bloodTest', 'report'])
            ->latest()
            ->get();

        return view('customer.blood-test-bookings', compact('bookings'));
    }
}