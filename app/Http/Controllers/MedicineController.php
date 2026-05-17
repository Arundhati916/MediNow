<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::where('is_active', true)
            ->where('requires_prescription', false);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $medicines = $query->latest()->get();

        $categories = Medicine::where('is_active', true)
            ->distinct()
            ->pluck('category');

        return view('medicine-store', compact('medicines', 'categories'));
    }

    public function prescriptionMedicines()
    {
        $approvedPrescription = auth()->user()
            ->prescriptions()
            ->where('status', 'approved')
            ->exists();

        if (!$approvedPrescription) {
            return redirect()
                ->route('prescription.index')
                ->with('error', 'You need an approved prescription first.');
        }

        $medicines = Medicine::where('is_active', true)
            ->where('requires_prescription', true)
            ->latest()
            ->get();

        return view('prescription-medicines', compact('medicines'));
    }
}