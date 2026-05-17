<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\DeliveryPartner;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RegisteredUserController extends Controller
{
    /**
     * Show registration form
     */
    public function create(): View
    {
        $roles = Role::whereIn('name', [
            'customer',
            'delivery_partner',
        ])->get();

        return view('auth.register', compact('roles'));
    }

    /**
     * Handle registration
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],

            'role' => 'required|exists:roles,id',

            // customer
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'occupation' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric',
            'address' => 'nullable|string',

            // delivery
            'phone' => 'nullable|string|max:20',
            'vehicle_type' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',

            // profile pic
            'pfp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $selectedRole = Role::findOrFail($request->role);

        $pfpPath = null;

        if ($request->hasFile('pfp')) {
            $pfpPath = $request->file('pfp')->store('profiles', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $selectedRole->id,
        ]);

        if ($selectedRole->name === 'customer') {
            Customer::create([
                'user_id' => $user->id,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'occupation' => $request->occupation,
                'salary' => $request->salary,
                'address' => $request->address,
                'pfp' => $pfpPath,
            ]);
        }

        if ($selectedRole->name === 'delivery_partner') {
            DeliveryPartner::create([
                'user_id' => $user->id,
                'phone' => $request->phone,
                'vehicle_type' => $request->vehicle_type,
                'license_number' => $request->license_number,
                'pfp' => $pfpPath,
                'status' => 'pending',
            ]);
        }

        Auth::login($user);

        if ($user->isCustomer()) {
            return redirect()->route('customer.dashboard');
        }

        if ($user->isDeliveryPartner()) {
            return redirect()->route('delivery.dashboard');
        }

        return redirect()->route('dashboard');
    }
}