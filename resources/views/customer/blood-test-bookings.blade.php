<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            My Blood Test Reports
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-6">

        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 text-red-700 px-6 py-4 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if($bookings->count() > 0)

            <div class="space-y-8">

                @foreach($bookings as $booking)

                    <div class="bg-white rounded-2xl shadow-lg p-8">

                        <div class="flex justify-between items-start mb-6">

                            <div>
                                <h3 class="text-xl font-bold">
                                    {{ $booking->bloodTest->name }}
                                </h3>

                                <p class="text-gray-500">
                                    {{ $booking->booking_date->format('d M Y') }}
                                    •
                                    {{ $booking->time_slot }}
                                </p>
                            </div>

                            <div>
                                <span class="px-4 py-2 rounded-full text-sm
                                    @if($booking->status === 'booked') bg-yellow-100 text-yellow-700
                                    @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                                    @else bg-green-100 text-green-700
                                    @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                        </div>

                        @if($booking->report)

                            @if(!$booking->report->is_paid)

                                <div class="bg-gray-100 rounded-2xl p-6 text-center">

                                    <div class="text-5xl mb-4">🔒</div>

                                    <h4 class="text-xl font-bold mb-3">
                                        Report Ready
                                    </h4>

                                    <p class="text-gray-500 mb-6">
                                        Pay to unlock and download your report.
                                    </p>

                                    <form action="{{ route('report.unlock', $booking->report->id) }}"
                                          method="POST">
                                        @csrf

                                        <button class="bg-red-500 text-white px-8 py-4 rounded-xl hover:bg-red-600">
                                            Pay to Unlock Report
                                        </button>
                                    </form>

                                </div>

                            @else

                                <div class="bg-green-50 rounded-2xl p-6 text-center">

                                    <div class="text-5xl mb-4">📄</div>

                                    <h4 class="text-xl font-bold mb-3">
                                        Report Unlocked
                                    </h4>

                                    <a href="{{ route('report.download', $booking->report->id) }}"
                                       class="inline-block bg-green-500 text-white px-8 py-4 rounded-xl hover:bg-green-600">
                                        Download Report
                                    </a>

                                </div>

                            @endif

                        @else

                            <div class="bg-yellow-50 rounded-2xl p-6 text-center">
                                <div class="text-5xl mb-4">⏳</div>

                                <h4 class="text-xl font-bold mb-3">
                                    Report Not Uploaded Yet
                                </h4>

                                <p class="text-gray-500">
                                    The lab team will upload your report after processing.
                                </p>
                            </div>

                        @endif

                    </div>

                @endforeach

            </div>

        @else

            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">

                <div class="text-6xl mb-6">🩸</div>

                <h3 class="text-2xl font-bold mb-4">
                    No blood test bookings yet
                </h3>

                <p class="text-gray-500 mb-8">
                    Book your first blood test from home.
                </p>

                <a href="{{ route('blood.tests') }}"
                   class="inline-block bg-red-500 text-white px-8 py-4 rounded-xl hover:bg-red-600">
                    Book Blood Test
                </a>

            </div>

        @endif

    </div>
</x-app-layout>