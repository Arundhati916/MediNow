@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-10">
    <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">
        Registered Customers
    </h1>

    @if($customers->count() > 0)
        <div class="overflow-x-auto bg-white shadow-lg rounded-2xl">
            <table class="min-w-full text-left border-collapse">
                <thead class="bg-red-500 text-white">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Profile</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">DOB</th>
                        <th class="px-6 py-4">Gender</th>
                        <th class="px-6 py-4">Occupation</th>
                        <th class="px-6 py-4">Salary</th>
                        <th class="px-6 py-4">Address</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($customers as $customer)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $customer->id }}</td>

                            <td class="px-6 py-4">
                                @if($customer->pfp)
                                    <img src="{{ asset('storage/' . $customer->pfp) }}"
                                         class="w-14 h-14 rounded-full object-cover">
                                @else
                                    <div class="w-14 h-14 rounded-full bg-gray-300 flex items-center justify-center text-xl">
                                        👤
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-4 font-semibold">{{ $customer->user->name }}</td>
                            <td class="px-6 py-4">{{ $customer->user->email }}</td>
                            <td class="px-6 py-4">{{ $customer->dob }}</td>
                            <td class="px-6 py-4">{{ $customer->gender }}</td>
                            <td class="px-6 py-4">{{ $customer->occupation }}</td>
                            <td class="px-6 py-4">₹{{ $customer->salary }}</td>
                            <td class="px-6 py-4">{{ $customer->address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center text-gray-500 text-xl">
            No customers registered yet.
        </div>
    @endif
</div>

@endsection