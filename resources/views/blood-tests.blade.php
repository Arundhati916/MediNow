<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-gray-900">
                    Blood Tests
                </h1>

                <p class="text-gray-500 mt-2 text-lg">
                    Book home blood sample collection quickly and securely.
                </p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-6 bg-red-100 text-red-700 px-6 py-4 rounded-2xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Booking Form -->
            <div class="bg-white rounded-3xl shadow-sm p-10 mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">
                    Schedule Home Blood Test
                </h2>

                <form action="{{ route('blood.tests.book') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Test Selection -->
                        <div>
                            <label class="block font-semibold text-gray-700 mb-3">
                                Select Blood Test
                            </label>

                            <select name="blood_test_id"
                                    required
                                    class="w-full rounded-xl border-gray-300 shadow-sm">
                                <option value="">Choose Test</option>

                                @foreach($tests as $test)
                                    <option value="{{ $test->id }}">
                                        {{ $test->name }} — ₹{{ $test->price }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div>
                            <label class="block font-semibold text-gray-700 mb-3">
                                Preferred Date
                            </label>

                            <input type="date"
                                   name="booking_date"
                                   required
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full rounded-xl border-gray-300 shadow-sm">
                        </div>

                        <!-- Time -->
                        <div>
                            <label class="block font-semibold text-gray-700 mb-3">
                                Preferred Time
                            </label>

                            <input type="time"
                                   name="booking_time"
                                   required
                                   class="w-full rounded-xl border-gray-300 shadow-sm">
                        </div>

                        <!-- Address -->
                        <div class="md:col-span-2">
                            <label class="block font-semibold text-gray-700 mb-3">
                                Sample Collection Address
                            </label>

                            <textarea name="address"
                                      rows="4"
                                      required
                                      class="w-full rounded-xl border-gray-300 shadow-sm"></textarea>
                        </div>

                    </div>

                    <div class="mt-8">
                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-2xl font-semibold transition">
                            Book Blood Test
                        </button>
                    </div>
                </form>
            </div>

            <!-- Previous Bookings -->
            @if(isset($bookings) && $bookings->count())
                <div class="bg-white rounded-3xl shadow-sm p-10">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">
                        Your Test Bookings
                    </h2>

                    <div class="space-y-6">
                        @foreach($bookings as $booking)
                            <div class="border rounded-2xl p-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">
                                        {{ $booking->bloodTest->name ?? 'Test' }}
                                    </h3>

                                    <p class="text-gray-500 mt-1">
                                        {{ $booking->booking_date ?? '-' }}
                                        at
                                        {{ $booking->booking_time ?? '-' }}
                                    </p>

                                    <p class="text-gray-500 mt-1">
                                        {{ $booking->address }}
                                    </p>
                                </div>

                                <div>
                                    @php
                                        $statusClasses = [
                                            'booked' => 'bg-yellow-100 text-yellow-700',
                                            'sample_collected' => 'bg-blue-100 text-blue-700',
                                            'testing' => 'bg-purple-100 text-purple-700',
                                            'report_uploaded' => 'bg-green-100 text-green-700',
                                            'completed' => 'bg-gray-100 text-gray-700',
                                        ];
                                    @endphp

                                    <span class="px-4 py-2 rounded-2xl text-sm font-medium {{ $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucwords(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>