<?php

namespace App\Http\Controllers;

use App\Models\BloodTestBooking;

class LabStaffController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $bookings = BloodTestBooking::with([
                'user',
                'bloodTest',
                'report'
            ])
            ->latest()
            ->get();

        return view('lab.dashboard', compact('bookings'));
    }

    /*
    |--------------------------------------------------------------------------
    | Mark sample collection completed
    |--------------------------------------------------------------------------
    */
    public function markCompleted($id)
    {
        $booking = BloodTestBooking::findOrFail($id);

        $booking->update([
            'status' => 'completed',
            'lab_staff_id' => auth()->user()->labStaff->id,
        ]);

        return back()->with('success', 'Sample collection marked completed.');
    }
}