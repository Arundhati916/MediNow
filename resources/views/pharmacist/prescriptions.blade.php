<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Prescription Review
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-6">

        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if($prescriptions->count() > 0)

            <div class="space-y-8">

                @foreach($prescriptions as $prescription)

                    <div class="bg-white rounded-2xl shadow-lg p-8">

                        <div class="flex justify-between items-start mb-6">

                            <div>
                                <h3 class="text-xl font-bold">
                                    Prescription #{{ $prescription->id }}
                                </h3>

                                <p class="text-gray-500">
                                    Uploaded by {{ $prescription->user->name }}
                                </p>

                                <p class="text-gray-500">
                                    {{ $prescription->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            <div>
                                @if($prescription->status === 'pending')
                                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">
                                        Pending
                                    </span>
                                @elseif($prescription->status === 'approved')
                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">
                                        Approved
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full">
                                        Rejected
                                    </span>
                                @endif
                            </div>

                        </div>

                        <div class="mb-6">
                            <a href="{{ asset('storage/' . $prescription->prescription_file) }}"
                               target="_blank"
                               class="inline-block bg-gray-900 text-white px-6 py-3 rounded-xl hover:bg-black">
                                View Prescription
                            </a>
                        </div>

                        @if($prescription->status === 'pending')

                            <div class="grid md:grid-cols-2 gap-6">

                                <!-- Approve -->
                                <form action="{{ route('pharmacist.approve', $prescription->id) }}"
                                      method="POST"
                                      class="bg-green-50 rounded-2xl p-6">
                                    @csrf

                                    <label class="block font-semibold mb-3">
                                        Approval Note (optional)
                                    </label>

                                    <textarea name="review_notes"
                                              class="w-full rounded-xl border-gray-300 shadow-sm p-4 mb-4"
                                              rows="4"></textarea>

                                    <button class="w-full bg-green-500 text-white py-3 rounded-xl hover:bg-green-600">
                                        Approve Prescription
                                    </button>
                                </form>

                                <!-- Reject -->
                                <form action="{{ route('pharmacist.reject', $prescription->id) }}"
                                      method="POST"
                                      class="bg-red-50 rounded-2xl p-6">
                                    @csrf

                                    <label class="block font-semibold mb-3">
                                        Rejection Reason
                                    </label>

                                    <textarea name="review_notes"
                                              class="w-full rounded-xl border-gray-300 shadow-sm p-4 mb-4"
                                              rows="4"
                                              required></textarea>

                                    <button class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600">
                                        Reject Prescription
                                    </button>
                                </form>

                            </div>

                        @else

                            @if($prescription->review_notes)
                                <div class="bg-gray-100 rounded-2xl p-6">
                                    <strong>Review Note:</strong>
                                    {{ $prescription->review_notes }}
                                </div>
                            @endif

                        @endif

                    </div>

                @endforeach

            </div>

        @else

            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">

                <div class="text-6xl mb-6">📄</div>

                <h3 class="text-2xl font-bold mb-4">
                    No prescriptions found
                </h3>

                <p class="text-gray-500">
                    No customer prescriptions available for review.
                </p>

            </div>

        @endif

    </div>
</x-app-layout>