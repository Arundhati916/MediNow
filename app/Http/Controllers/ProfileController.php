<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Edit Profile
    |--------------------------------------------------------------------------
    */
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Profile
    |--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'pfp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Update common user data
        |--------------------------------------------------------------------------
        */
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        /*
        |--------------------------------------------------------------------------
        | Customer Profile
        |--------------------------------------------------------------------------
        */
        if ($user->isCustomer() && $user->customer) {

            $request->validate([
                'dob' => 'nullable|date',
                'gender' => 'nullable|in:Male,Female,Other',
                'occupation' => 'nullable|string|max:255',
                'salary' => 'nullable|numeric',
                'address' => 'nullable|string',
            ]);

            if ($request->hasFile('pfp')) {
                $pfpPath = $request->file('pfp')->store('profiles', 'public');
                $user->customer->pfp = $pfpPath;
            }

            $user->customer->dob = $request->dob;
            $user->customer->gender = $request->gender;
            $user->customer->occupation = $request->occupation;
            $user->customer->salary = $request->salary;
            $user->customer->address = $request->address;
            $user->customer->save();
        }

        /*
        |--------------------------------------------------------------------------
        | Delivery Partner Profile
        |--------------------------------------------------------------------------
        */
        if ($user->isDeliveryPartner() && $user->deliveryPartner) {

            $request->validate([
                'phone' => 'nullable|string|max:20',
                'vehicle_type' => 'nullable|string|max:255',
            ]);

            if ($request->hasFile('pfp')) {
                $pfpPath = $request->file('pfp')->store('profiles', 'public');
                $user->deliveryPartner->pfp = $pfpPath;
            }

            $user->deliveryPartner->phone = $request->phone;
            $user->deliveryPartner->vehicle_type = $request->vehicle_type;

            /*
            |--------------------------------------------------------------------------
            | License editable only if pending
            |--------------------------------------------------------------------------
            */
            if ($user->deliveryPartner->status === 'pending') {
                $user->deliveryPartner->license_number = $request->license_number;
            }

            $user->deliveryPartner->save();
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}