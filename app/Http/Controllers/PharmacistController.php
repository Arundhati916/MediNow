<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PharmacistController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $pendingPrescriptions = Prescription::where('status', 'pending')->count();

        $medicines = Medicine::latest()->get();

        return view('pharmacist.dashboard', compact(
            'pendingPrescriptions',
            'medicines'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Prescription review screen
    |--------------------------------------------------------------------------
    */
    public function prescriptions()
    {
        $prescriptions = Prescription::with('user')
            ->latest()
            ->get();

        return view('pharmacist.prescriptions', compact('prescriptions'));
    }

    /*
    |--------------------------------------------------------------------------
    | Approve prescription
    |--------------------------------------------------------------------------
    */
    public function approve(Request $request, $id)
    {
        $prescription = Prescription::findOrFail($id);

        $prescription->update([
            'status' => 'approved',
            'reviewed_by' => auth()->user()->pharmacist->id,
            'review_notes' => $request->review_notes,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Prescription approved successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Reject prescription
    |--------------------------------------------------------------------------
    */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'review_notes' => 'required|string',
        ]);

        $prescription = Prescription::findOrFail($id);

        $prescription->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->user()->pharmacist->id,
            'review_notes' => $request->review_notes,
        ]);

        return back()->with('success', 'Prescription rejected.');
    }

    /*
    |--------------------------------------------------------------------------
    | Inventory
    |--------------------------------------------------------------------------
    */
    public function inventory()
    {
        $medicines = Medicine::latest()->get();

        return view('pharmacist.inventory', compact('medicines'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update stock
    |--------------------------------------------------------------------------
    */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $medicine = Medicine::findOrFail($id);

        $medicine->update([
            'stock' => $request->stock,
        ]);

        return back()->with('success', 'Stock updated successfully.');
    }
}