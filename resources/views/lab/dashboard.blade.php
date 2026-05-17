<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Lab Staff Dashboard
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
                                    Customer: {{ $booking->user->name }}
                                </p>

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

                        @if($booking->status === 'booked')

                            <form action="{{ route('lab.complete', $booking->id) }}"
                                  method="POST"
                                  class="mb-6">
                                @csrf
                                @method('PATCH')

                                <button class="bg-blue-500 text-white px-6 py-3 rounded-xl hover:bg-blue-600">
                                    Mark Sample Collection Completed
                                </button>
                            </form>

                        @endif

                        @if($booking->status === 'completed')

                            <form action="{{ route('report.store', $booking->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  class="bg-gray-50 rounded-2xl p-6">
                                @csrf

                                <label class="block font-semibold mb-4">
                                    Upload PDF Report
                                </label>

                                <input type="file"
                                       name="report_file"
                                       accept=".pdf"
                                       required
                                       class="block w-full border border-gray-300 rounded-xl p-4 mb-4">

                                <button class="bg-green-500 text-white px-6 py-3 rounded-xl hover:bg-green-600">
                                    Upload Report
                                </button>
                            </form>

                        @endif

                    </div>

                @endforeach

            </div>

        @else

            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">

                <div class="text-6xl mb-6">🧪</div>

                <h3 class="text-2xl font-bold mb-4">
                    No blood test bookings
                </h3>

                <p class="text-gray-500">
                    No blood test assignments available.
                </p>

            </div>

        @endif

    </div>
</x-app-layout>