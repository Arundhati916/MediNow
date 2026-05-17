<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Customer prescription list
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $prescriptions = Prescription::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('prescription', compact('prescriptions'));
    }

    /*
    |--------------------------------------------------------------------------
    | Upload prescription
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'prescription_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        $filePath = $request->file('prescription_file')
            ->store('prescriptions', 'public');

        Prescription::create([
            'user_id' => auth()->id(),
            'prescription_file' => $filePath,
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Prescription uploaded successfully. Await pharmacist approval.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Approved prescription medicines
    |--------------------------------------------------------------------------
    */
    public function approvedMedicines()
    {
        $approved = Prescription::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->exists();

        if (!$approved) {
            return redirect()
                ->route('prescription.index')
                ->with('error', 'No approved prescription found.');
        }

        return redirect()->route('medicine.prescription');
    }
}