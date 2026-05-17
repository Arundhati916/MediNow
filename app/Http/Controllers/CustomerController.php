<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function signup(Request $request)
    {
        $request->validate([
    'name' => 'required|string|max:255',

    'email' => [
        'required',
        'email',
        'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|in)$/',
        'unique:users,email'
    ],

    'password' => [
        'required',
        'min:8',
        'regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).+$/'
    ],

    'dob' => 'required|date',

    'gender' => 'required|in:Male,Female,Other',

    'occupation' => 'nullable|string|max:255',

    'salary' => 'nullable|numeric|min:0',

    'address' => 'required|string',

    'pfp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
], [
    'email.regex' => 'Email must be in valid format (example@domain.com or example@domain.in).',

    'password.regex' => 'Password must contain at least one letter, one number, and one special character.',

    'gender.in' => 'Please select a valid gender.',

    'pfp.image' => 'Profile picture must be an image.',

    'pfp.mimes' => 'Only JPG, JPEG, and PNG images are allowed.'
]);

        $pfpPath = null;

        if ($request->hasFile('pfp')) {
            $pfpPath = $request->file('pfp')->store('profiles', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Customer::create([
            'user_id' => $user->id,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'occupation' => $request->occupation,
            'salary' => $request->salary,
            'address' => $request->address,
            'pfp' => $pfpPath,
        ]);

        return redirect('/login')->with('success', 'Signup successful');
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'logged_in' => true,
                'user_id' => $user->id,
                'user_name' => $user->name
            ]);

            return redirect('/');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }

    public function index()
    {
        $customers = Customer::with('user')->get();

        return view('customer.index', compact('customers'));
    }
}