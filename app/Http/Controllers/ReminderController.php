<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\Medicine;

class ReminderController extends Controller
{
    public function store($medicineId)
    {
        $medicine = Medicine::findOrFail($medicineId);

        Reminder::firstOrCreate([
            'user_id' => auth()->id(),
            'medicine_id' => $medicine->id,
        ]);

        return back()->with(
            'success',
            'Reminder saved. We will notify you when this medicine is back in stock.'
        );
    }
}