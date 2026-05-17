@extends('layouts.app')

@section('content')

<section class="max-w-xl mx-auto py-20">

    <div class="bg-white rounded-2xl shadow-xl p-10">

        <h2 class="text-4xl font-bold text-center text-gray-800 mb-10">
            Login
        </h2>

        @if(session('error'))
            <p class="text-red-500 text-center mb-6">
                {{ session('error') }}
            </p>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-6">
                <label class="block text-lg font-semibold mb-3">Email</label>
                <input type="email"
                       name="email"
                       class="w-full border border-gray-300 rounded-xl p-4"
                       placeholder="Enter email">
            </div>

            <div class="mb-8">
                <label class="block text-lg font-semibold mb-3">Password</label>
                <input type="password"
                       name="password"
                       class="w-full border border-gray-300 rounded-xl p-4"
                       placeholder="Enter password">
            </div>

            <button
                class="w-full bg-red-500 text-white py-4 rounded-xl text-lg font-semibold hover:bg-red-600">
                Login
            </button>
        </form>

        <p class="text-center text-gray-500 mt-6">
            Demo Login: user@medinow.com / 123456
        </p>

    </div>

</section>

@endsection