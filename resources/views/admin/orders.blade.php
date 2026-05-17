<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">
                        Orders
                    </h1>

                    <p class="text-gray-500 mt-2 text-lg">
                        Monitor medicine orders and delivery flow.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-900 text-white px-6 py-3 rounded-2xl hover:bg-black transition">
                    Back to Dashboard
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Orders Table -->
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Order ID</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Customer</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Status</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Delivery</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $order)
                                <tr class="border-b border-gray-100">

                                    <!-- Order ID -->
                                    <td class="px-6 py-5">
                                        <span class="font-semibold text-gray-900">
                                            #{{ $order->id }}
                                        </span>
                                    </td>

                                    <!-- Customer -->
                                    <td class="px-6 py-5">
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $order->user->name ?? 'Unknown' }}
                                            </p>

                                            <p class="text-sm text-gray-500">
                                                {{ $order->user->email ?? '' }}
                                            </p>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5">
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'accepted' => 'bg-blue-100 text-blue-700',
                                                'in_transit' => 'bg-purple-100 text-purple-700',
                                                'delivered' => 'bg-green-100 text-green-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp

                                        <span class="px-4 py-2 rounded-2xl text-sm font-medium {{ $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucwords(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>

                                    <!-- Delivery -->
                                    <td class="px-6 py-5">
                                        @if($order->deliveryPartner)
                                            <span class="text-gray-900 font-medium">
                                                {{ $order->deliveryPartner->user->name ?? 'Assigned' }}
                                            </span>
                                        @else
                                            <span class="text-gray-500">
                                                Unassigned
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Action -->
                                    <td class="px-6 py-5">
                                        @if($order->status !== 'cancelled' && $order->status !== 'delivered')
                                            <form action="{{ route('admin.orders.cancel', $order->id) }}"
                                                  method="POST">
                                                @csrf

                                                <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-2xl font-medium transition">
                                                    Cancel
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400">
                                                No Action
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-10 text-gray-500">
                                        No orders found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        </div>
    </div>
</x-app-layout>