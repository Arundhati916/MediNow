<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-6">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-gray-900">
                    Your Cart
                </h1>

                <p class="text-gray-500 mt-2 text-lg">
                    Review your selected medicines before checkout.
                </p>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="mb-8 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl">
                    {{ session('error') }}
                </div>
            @endif

            @if($cartItems->count())

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- LEFT: Cart Items -->
                    <div class="lg:col-span-2 space-y-6">

                        @foreach($cartItems as $item)
                            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                                    <!-- Medicine Details -->
                                    <div class="flex-1">
                                        <h2 class="text-2xl font-bold text-gray-900">
                                            {{ $item->medicine->name }}
                                        </h2>

                                        <p class="text-gray-500 mt-2">
                                            {{ $item->medicine->category ?? 'Medicine' }}
                                        </p>

                                        <p class="text-red-500 font-bold text-xl mt-4">
                                            ₹{{ number_format($item->medicine->price, 2) }}
                                        </p>
                                    </div>

                                    <!-- Quantity -->
                                    <div>
                                        <form action="{{ route('cart.update', $item->id) }}"
                                              method="POST"
                                              class="flex items-center gap-3">
                                            @csrf

                                            <input type="number"
                                                   name="quantity"
                                                   value="{{ $item->quantity }}"
                                                   min="1"
                                                   class="w-20 rounded-xl border-gray-300 shadow-sm text-center">

                                            <button type="submit"
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-3 rounded-xl font-medium transition">
                                                Update
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Remove -->
                                    <div>
                                        <form action="{{ route('cart.remove', $item->id) }}"
                                              method="POST">
                                            @csrf

                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-xl font-medium transition">
                                                Remove
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>

                    <!-- RIGHT: Summary -->
                    <div>
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sticky top-8">

                            <h2 class="text-2xl font-bold text-gray-900 mb-8">
                                Order Summary
                            </h2>

                            <div class="space-y-5 mb-8">

                                <div class="flex justify-between text-gray-600 text-lg">
                                    <span>Total Items</span>
                                    <span class="font-semibold text-gray-900">
                                        {{ $cartItems->sum('quantity') }}
                                    </span>
                                </div>

                                <div class="border-t pt-5 flex justify-between items-center">
                                    <span class="text-lg text-gray-700 font-medium">
                                        Total Amount
                                    </span>

                                    <span class="text-3xl font-bold text-red-500">
                                        ₹{{ number_format($total, 2) }}
                                    </span>
                                </div>

                            </div>

                            <form action="{{ route('cart.checkout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                        class="w-full bg-red-500 hover:bg-red-600 text-white py-4 rounded-2xl font-semibold text-lg transition shadow-sm">
                                    Proceed to Checkout
                                </button>
                            </form>

                        </div>
                    </div>

                </div>

            @else

                <!-- Empty State -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 text-center">

                    <div class="max-w-md mx-auto">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">
                            Your cart is empty
                        </h2>

                        <p class="text-gray-500 text-lg mb-8">
                            Browse medicines and add products to your cart.
                        </p>

                        <a href="{{ route('medicine.store') }}"
                           class="inline-block bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-2xl font-semibold transition shadow-sm">
                            Browse Medicines
                        </a>
                    </div>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>