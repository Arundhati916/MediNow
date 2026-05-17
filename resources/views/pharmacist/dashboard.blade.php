<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Pharmacist Dashboard
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-6">

        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <!-- Stats -->
        <div class="grid md:grid-cols-3 gap-8 mb-10">

            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="text-5xl mb-4">📄</div>

                <h3 class="text-xl font-bold mb-2">
                    Pending Prescriptions
                </h3>

                <p class="text-3xl font-bold text-red-500">
                    {{ $pendingPrescriptions }}
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="text-5xl mb-4">💊</div>

                <h3 class="text-xl font-bold mb-2">
                    Inventory
                </h3>

                <p class="text-3xl font-bold text-blue-500">
                    {{ $medicines->count() }}
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="text-5xl mb-4">⚙️</div>

                <h3 class="text-xl font-bold mb-2">
                    Quick Actions
                </h3>

                <div class="space-y-3 mt-4">
                    <a href="{{ route('pharmacist.prescriptions') }}"
                       class="block bg-red-500 text-white text-center py-3 rounded-xl hover:bg-red-600">
                        Review Prescriptions
                    </a>

                    <a href="{{ route('pharmacist.inventory') }}"
                       class="block bg-gray-900 text-white text-center py-3 rounded-xl hover:bg-black">
                        Manage Inventory
                    </a>
                </div>
            </div>

        </div>

        <!-- Recent Medicines -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h3 class="text-2xl font-bold mb-6">
                Medicine Inventory Snapshot
            </h3>

            <div class="grid md:grid-cols-3 gap-6">

                @foreach($medicines->take(6) as $medicine)
                    <div class="border rounded-2xl p-6">

                        <h4 class="font-bold text-lg">
                            {{ $medicine->name }}
                        </h4>

                        <p class="text-gray-500">
                            {{ $medicine->brand }}
                        </p>

                        <p class="mt-3">
                            Stock:
                            <strong>{{ $medicine->stock }}</strong>
                        </p>

                        @if($medicine->requires_prescription)
                            <span class="inline-block mt-3 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Prescription
                            </span>
                        @endif

                    </div>
                @endforeach

            </div>
        </div>

    </div>
</x-app-layout>