<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-gray-900">
                    Admin Dashboard
                </h1>

                <p class="text-gray-500 mt-2 text-lg">
                    Platform overview and operational control.
                </p>
            </div>

            <!-- Overview Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 mb-14">

                <!-- Users -->
                <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 20h5V4H2v16h5"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 20v-4a3 3 0 016 0v4"/>
                            <circle cx="12" cy="8" r="3"></circle>
                        </svg>
                    </div>

                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $totalUsers }}
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Total Users
                    </p>
                </div>

                <!-- Orders -->
                <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 3h2l2 12h10l2-8H7"/>
                            <circle cx="10" cy="20" r="1"></circle>
                            <circle cx="18" cy="20" r="1"></circle>
                        </svg>
                    </div>

                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $activeOrders }}
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Active Orders
                    </p>
                </div>

                <!-- Medicines -->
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

                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $lowStockMedicines }}
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Low Stock Medicines
                    </p>
                </div>

                <!-- Tests -->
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

                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $todayTests }}
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Test Bookings Today
                    </p>
                </div>

            </div>

            <!-- Insights -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-14">

                <div class="bg-white rounded-3xl shadow-sm p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        Top Medicine
                    </h3>

                    <p class="text-gray-600 text-lg">
                        {{ $topMedicine?->name ?? 'No data available' }}
                    </p>
                </div>

                <div class="bg-white rounded-3xl shadow-sm p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        Top Test
                    </h3>

                    <p class="text-gray-600 text-lg">
                        {{ $topTest?->bloodTest?->name ?? 'No data available' }}
                    </p>
                </div>

            </div>

            <!-- Management Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8">

                <!-- Users -->
                <a href="{{ route('admin.users') }}"
                   class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition block">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">
                        Users
                    </h3>

                    <p class="text-gray-500">
                        Manage platform users and access.
                    </p>
                </a>

                <!-- Inventory -->
                <a href="{{ route('admin.inventory') }}"
                   class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition block">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">
                        Inventory
                    </h3>

                    <p class="text-gray-500">
                        Manage medicines and stock levels.
                    </p>
                </a>

                <!-- Orders -->
                <a href="{{ route('admin.orders') }}"
                   class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition block">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">
                        Orders
                    </h3>

                    <p class="text-gray-500">
                        Monitor active and completed orders.
                    </p>
                </a>

                <!-- Tests -->
                <a href="{{ route('admin.tests') }}"
                   class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-md transition block">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">
                        Tests
                    </h3>

                    <p class="text-gray-500">
                        View operational blood test bookings.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>