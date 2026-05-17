<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-gray-900">
                    Welcome, {{ auth()->user()->name }}
                </h1>
                <p class="text-gray-500 mt-2 text-lg">
                    Your health companion, all in one place.
                </p>
            </div>

            <!-- Main Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8">

                <!-- Medicine Store -->
                <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19.428 15.341A8 8 0 118.66 4.573l10.768 10.768z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 8l8 8"/>
                        </svg>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        Medicine Store
                    </h2>

                    <p class="text-gray-500 mb-6">
                        Browse and order medicines quickly.
                    </p>

                    <a href="{{ route('medicine.store') }}"
                       class="block text-center bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 transition">
                        Shop Medicines
                    </a>
                </div>

                <!-- Prescription Medicines -->
                <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12h6"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v6"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 3h6a2 2 0 012 2v14l-5-3-5 3V5a2 2 0 012-2z"/>
                        </svg>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        Prescription Medicines
                    </h2>

                    <p class="text-gray-500 mb-6">
                        Upload prescriptions and order approved medicines.
                    </p>

                    <a href="{{ route('prescription.index') }}"
                       class="block text-center bg-blue-500 text-white py-3 rounded-xl hover:bg-blue-600 transition">
                        Upload Prescription
                    </a>
                </div>

                <!-- Blood Tests -->
                <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 2v20"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 6h8"/>
                        </svg>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        Blood Tests
                    </h2>

                    <p class="text-gray-500 mb-6">
                        Book blood tests with convenient pickup slots.
                    </p>

                    <a href="{{ route('blood.tests') }}"
                       class="block text-center bg-green-500 text-white py-3 rounded-xl hover:bg-green-600 transition">
                        Book Test
                    </a>
                </div>

                <!-- Reports -->
                <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-gray-700" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12h6"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 16h6"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                        </svg>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        Reports
                    </h2>

                    <p class="text-gray-500 mb-6">
                        Access uploaded reports after payment unlock.
                    </p>

                    <a href="{{ route('blood.tests.bookings') }}"
                       class="block text-center bg-gray-900 text-white py-3 rounded-xl hover:bg-black transition">
                        View Reports
                    </a>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="mt-14">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">
                    Quick Actions
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}"
                       class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition block">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            View Cart
                        </h3>
                        <p class="text-gray-500">
                            Review medicines before checkout.
                        </p>
                    </a>

                    <!-- Prescription Medicines -->
                    <a href="{{ route('medicine.prescription') }}"
                       class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition block">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            Approved Medicines
                        </h3>
                        <p class="text-gray-500">
                            Purchase prescription medicines after approval.
                        </p>
                    </a>

                    <!-- Bookings -->
                    <a href="{{ route('blood.tests.bookings') }}"
                       class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition block">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            My Bookings
                        </h3>
                        <p class="text-gray-500">
                            Check blood test status and reports.
                        </p>
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>