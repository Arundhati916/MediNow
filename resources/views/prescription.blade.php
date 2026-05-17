<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Prescription Upload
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

        @if($errors->any())
            <div class="mb-6 bg-red-100 text-red-700 px-6 py-4 rounded-xl">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Upload Section -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-10">
            <h3 class="text-2xl font-bold mb-4">
                Upload Doctor Prescription
            </h3>

            <p class="text-gray-500 mb-6">
                Upload a valid prescription for restricted medicines. Our pharmacist will review it.
            </p>

            <form action="{{ route('prescription.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <input type="file"
                       name="prescription_file"
                       accept=".jpg,.jpeg,.png,.pdf"
                       class="block w-full border border-gray-300 rounded-xl p-4 mb-6">

                <button class="bg-red-500 text-white px-8 py-4 rounded-xl hover:bg-red-600">
                    Upload Prescription
                </button>
            </form>
        </div>

        <!-- Previous Uploads -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h3 class="text-2xl font-bold mb-6">
                My Prescriptions
            </h3>

            @if($prescriptions->count() > 0)

                <div class="space-y-6">
                    @foreach($prescriptions as $prescription)

                        <div class="border rounded-2xl p-6">

                            <div class="flex justify-between items-start">

                                <div>
                                    <p class="font-semibold text-lg">
                                        Prescription #{{ $prescription->id }}
                                    </p>

                                    <p class="text-gray-500">
                                        Uploaded on {{ $prescription->created_at->format('d M Y, h:i A') }}
                                    </p>
                                </div>

                                <div>
                                    @if($prescription->status === 'pending')
                                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm">
                                            Pending Review
                                        </span>
                                    @elseif($prescription->status === 'approved')
                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">
                                            Approved
                                        </span>
                                    @elseif($prescription->status === 'rejected')
                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm">
                                            Rejected
                                        </span>
                                    @endif
                                </div>

                            </div>

                            @if($prescription->review_notes)
                                <div class="mt-4 bg-gray-100 rounded-xl p-4">
                                    <strong>Pharmacist Note:</strong>
                                    {{ $prescription->review_notes }}
                                </div>
                            @endif

                            <div class="mt-6 flex gap-4">

                                <a href="{{ asset('storage/' . $prescription->prescription_file) }}"
                                   target="_blank"
                                   class="bg-gray-900 text-white px-6 py-3 rounded-xl hover:bg-black">
                                    View Prescription
                                </a>

                                @if($prescription->status === 'approved')
                                    <a href="{{ route('prescription.approved.medicines') }}"
                                       class="bg-red-500 text-white px-6 py-3 rounded-xl hover:bg-red-600">
                                        Buy Prescription Medicines
                                    </a>
                                @endif

                            </div>

                        </div>

                    @endforeach
                </div>

            @else

                <div class="text-center py-12">
                    <div class="text-6xl mb-4">📄</div>

                    <h3 class="text-2xl font-bold mb-4">
                        No prescriptions uploaded yet
                    </h3>

                    <p class="text-gray-500">
                        Upload your first prescription to purchase restricted medicines.
                    </p>
                </div>

            @endif

        </div>

    </div>
</x-app-layout>