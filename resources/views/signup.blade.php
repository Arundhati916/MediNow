@extends('layouts.app')

@section('content')

<section class="max-w-2xl mx-auto py-20">

    <div class="bg-white rounded-2xl shadow-xl p-10">

        <h2 class="text-4xl font-bold text-center text-gray-800 mb-10">
            Create Account
        </h2>

        <form method="POST" action="{{ route('customer.signup') }}" enctype="multipart/form-data">
    @csrf

    <!-- Profile Picture -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Profile Picture</label>

        <input type="file"
               name="pfp"
               class="w-full border border-gray-300 rounded-xl p-4">

        @error('pfp')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Name -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Full Name</label>

        <input type="text"
               name="name"
               value="{{ old('name') }}"
               class="w-full border border-gray-300 rounded-xl p-4"
               placeholder="Enter full name">

        @error('name')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Email</label>

        <input type="email"
               name="email"
               value="{{ old('email') }}"
               class="w-full border border-gray-300 rounded-xl p-4"
               placeholder="example@gmail.com">

        @error('email')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Password</label>

        <input type="password"
               name="password"
               class="w-full border border-gray-300 rounded-xl p-4"
               placeholder="Min 8 chars, number, special character">

        @error('password')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- DOB -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Date of Birth</label>

        <input type="date"
               name="dob"
               value="{{ old('dob') }}"
               class="w-full border border-gray-300 rounded-xl p-4">

        @error('dob')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Gender -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Gender</label>

        <select name="gender"
                class="w-full border border-gray-300 rounded-xl p-4">

            <option value="">Select Gender</option>
            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
        </select>

        @error('gender')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Occupation -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Occupation</label>

        <input type="text"
               name="occupation"
               value="{{ old('occupation') }}"
               class="w-full border border-gray-300 rounded-xl p-4"
               placeholder="Enter occupation">

        @error('occupation')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Salary -->
    <div class="mb-6">
        <label class="block text-lg font-semibold mb-3">Salary</label>

        <input type="number"
               name="salary"
               value="{{ old('salary') }}"
               class="w-full border border-gray-300 rounded-xl p-4"
               placeholder="Enter salary">

        @error('salary')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Address -->
    <div class="mb-8">
        <label class="block text-lg font-semibold mb-3">Address</label>

        <textarea name="address"
                  rows="4"
                  class="w-full border border-gray-300 rounded-xl p-4"
                  placeholder="Enter address">{{ old('address') }}</textarea>

        @error('address')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <button
        class="w-full bg-red-500 text-white py-4 rounded-xl text-lg font-semibold hover:bg-red-600">
        Sign Up
    </button>
</form>

    </div>

</section>

@endsection