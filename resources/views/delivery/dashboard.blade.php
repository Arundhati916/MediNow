<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Delivery Dashboard
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-6">

        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 text-red-700 px-6 py-4 rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        @php
            $user = auth()->user();
        @endphp

        <!-- Greeting -->
        <div class="bg-white rounded-3xl shadow-lg p-8 mb-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <div class="flex items-center gap-5">

                    <img
                        src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=111827&color=ffffff&size=120"
                        alt="avatar"
                        class="w-20 h-20 rounded-full shadow"
                    >

                    <div>
                        <h1 class="text-4xl font-bold text-gray-900">
                            Hi, {{ explode(' ', $user->name)[0] }}
                        </h1>

                        <p class="text-xl text-gray-500 mt-2">
                            Ready to deliver today?
                        </p>
                    </div>

                </div>

                <div>
                    <span class="inline-flex items-center gap-3 bg-white border border-gray-200 px-6 py-4 rounded-2xl shadow-sm">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        <span class="text-xl font-semibold text-green-600">
                            Online
                        </span>
                    </span>
                </div>

            </div>
        </div>

        <!-- Deliveries -->
        <div class="bg-white rounded-3xl shadow-lg p-8">

            <h2 class="text-4xl font-bold text-gray-900 mb-10">
                Deliveries
            </h2>

            <!-- AVAILABLE -->
            <div class="mb-14">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <span class="w-4 h-4 bg-orange-400 rounded-full"></span>
                        <h3 class="text-3xl font-bold text-gray-900">
                            Available
                        </h3>
                    </div>

                    <span class="bg-orange-50 text-orange-600 px-5 py-2 rounded-2xl font-semibold text-lg">
                        {{ $availableDeliveries->count() }}
                    </span>
                </div>

                @forelse($availableDeliveries as $delivery)
                    <div class="bg-orange-50 rounded-3xl p-8 mb-6">

                        <div class="flex flex-col md:flex-row md:justify-between gap-6">

                            <div>
                                <h4 class="text-2xl font-bold text-gray-900">
                                    Order #{{ $delivery->id }}
                                </h4>

                                <p class="text-gray-700 mt-3 text-lg">
                                    {{ $delivery->user->name }}
                                </p>

                                <p class="text-gray-600 mt-2">
                                    {{ $delivery->delivery_address }}
                                </p>

                                <p class="text-gray-600 mt-2">
                                    {{ $delivery->items->count() }} items
                                </p>

                                <p class="font-bold text-xl mt-4">
                                    ₹{{ $delivery->total_amount }}
                                </p>
                            </div>

                            <div class="flex items-center">
                                <form action="{{ route('delivery.accept', $delivery->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-8 py-4 rounded-2xl text-lg transition">
                                        Accept
                                    </button>
                                </form>
                            </div>

                        </div>

                    </div>
                @empty
                    <div class="bg-gray-50 rounded-3xl p-8 text-center text-gray-500 text-lg">
                        No available deliveries right now.
                    </div>
                @endforelse
            </div>

            <!-- ACTIVE -->
            <div class="mb-14">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <span class="w-4 h-4 bg-yellow-400 rounded-full"></span>
                        <h3 class="text-3xl font-bold text-gray-900">
                            Active
                        </h3>
                    </div>

                    <span class="bg-yellow-50 text-yellow-600 px-5 py-2 rounded-2xl font-semibold text-lg">
                        {{ $activeDeliveries->count() }}
                    </span>
                </div>

                @forelse($activeDeliveries as $delivery)
                    <div class="bg-yellow-50 rounded-3xl p-8 mb-6">

                        <div class="flex flex-col md:flex-row md:justify-between gap-6">

                            <div>
                                <h4 class="text-2xl font-bold text-gray-900">
                                    Order #{{ $delivery->id }}
                                </h4>

                                <p class="text-gray-700 mt-3 text-lg">
                                    {{ $delivery->user->name }}
                                </p>

                                <p class="text-gray-600 mt-2">
                                    {{ $delivery->delivery_address }}
                                </p>

                                <p class="text-gray-600 mt-2">
                                    {{ $delivery->items->count() }} items
                                </p>

                                <p class="font-bold text-xl mt-4">
                                    ₹{{ $delivery->total_amount }}
                                </p>
                            </div>

                            <div class="flex flex-col gap-4">
                                <form action="{{ route('delivery.cancel', $delivery->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button class="w-full bg-gray-900 hover:bg-black text-white font-bold px-8 py-4 rounded-2xl text-lg transition">
                                        Cancel
                                    </button>
                                </form>

                                <form action="{{ route('delivery.complete', $delivery->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold px-8 py-4 rounded-2xl text-lg transition">
                                        Delivered
                                    </button>
                                </form>
                            </div>

                        </div>

                    </div>
                @empty
                    <div class="bg-gray-50 rounded-3xl p-8 text-center text-gray-500 text-lg">
                        No active deliveries.
                    </div>
                @endforelse
            </div>

            <!-- DELIVERED -->
            <div>
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <span class="w-4 h-4 bg-green-500 rounded-full"></span>
                        <h3 class="text-3xl font-bold text-gray-900">
                            Delivered
                        </h3>
                    </div>

                    <span class="bg-green-50 text-green-600 px-5 py-2 rounded-2xl font-semibold text-lg">
                        {{ $completedDeliveries->count() }}
                    </span>
                </div>

                @forelse($completedDeliveries as $delivery)
                    <div class="bg-green-50 rounded-3xl p-8 mb-6">

                        <h4 class="text-2xl font-bold text-gray-900">
                            Order #{{ $delivery->id }}
                        </h4>

                        <p class="text-gray-700 mt-3 text-lg">
                            {{ $delivery->user->name }}
                        </p>

                        <p class="text-gray-600 mt-2">
                            {{ $delivery->delivery_address }}
                        </p>

                        <p class="text-gray-600 mt-2">
                            {{ $delivery->items->count() }} items
                        </p>

                        <p class="font-bold text-xl mt-4">
                            ₹{{ $delivery->total_amount }}
                        </p>

                    </div>
                @empty
                    <div class="bg-gray-50 rounded-3xl p-8 text-center text-gray-500 text-lg">
                        No completed deliveries yet.
                    </div>
                @endforelse
            </div>

        </div>

    </div>
</x-app-layout>