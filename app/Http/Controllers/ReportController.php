<?php

namespace App\Http\Controllers;

use App\Models\BloodTestBooking;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Upload report
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, $bookingId)
    {
        $request->validate([
            'report_file' => 'required|file|mimes:pdf|max:5120',
        ]);

        $booking = BloodTestBooking::findOrFail($bookingId);

        $filePath = $request->file('report_file')
            ->store('reports', 'public');

        Report::updateOrCreate(
            [
                'blood_test_booking_id' => $booking->id,
            ],
            [
                'uploaded_by' => auth()->user()->labStaff->id,
                'report_file' => $filePath,
                'status' => 'uploaded',
                'is_paid' => false,
                'uploaded_at' => now(),
            ]
        );

        return back()->with('success', 'Report uploaded successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Dummy payment unlock
    |--------------------------------------------------------------------------
    */
    public function unlock($reportId)
    {
        $report = Report::findOrFail($reportId);

        $report->update([
            'is_paid' => true,
            'status' => 'unlocked',
        ]);

        return back()->with('success', 'Payment successful. Report unlocked.');
    }

    /*
    |--------------------------------------------------------------------------
    | Download report
    |--------------------------------------------------------------------------
    */
    public function download($reportId)
    {
        $report = Report::findOrFail($reportId);

        if (!$report->is_paid) {
            return back()->with('error', 'Please pay first to access the report.');
        }

        return Storage::disk('public')->download($report->report_file);
    }
}