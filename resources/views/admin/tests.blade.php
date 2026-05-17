<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">
                        Test Bookings
                    </h1>

                    <p class="text-gray-500 mt-2 text-lg">
                        Monitor blood test operations.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-900 text-white px-6 py-3 rounded-2xl hover:bg-black transition">
                    Back to Dashboard
                </a>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Booking ID</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Customer</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Test</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($bookings as $booking)
                                <tr class="border-b border-gray-100">

                                    <!-- Booking ID -->
                                    <td class="px-6 py-5">
                                        <span class="font-semibold text-gray-900">
                                            #{{ $booking->id }}
                                        </span>
                                    </td>

                                    <!-- Customer -->
                                    <td class="px-6 py-5">
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $booking->user->name ?? 'Unknown' }}
                                            </p>

                                            <p class="text-sm text-gray-500">
                                                {{ $booking->user->email ?? '' }}
                                            </p>
                                        </div>
                                    </td>

                                    <!-- Test -->
                                    <td class="px-6 py-5">
                                        <span class="text-gray-900">
                                            {{ $booking->bloodTest->name ?? 'Unknown Test' }}
                                        </span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5">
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
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-10 text-gray-500">
                                        No test bookings found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $bookings->links() }}
            </div>

        </div>
    </div>
</x-app-layout>