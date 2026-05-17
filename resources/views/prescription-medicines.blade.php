<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Prescription Medicines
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

        <div class="grid md:grid-cols-4 gap-8">

            @foreach($medicines as $medicine)

                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">

                    <img src="{{ $medicine->image ? asset('storage/' . $medicine->image) : 'https://via.placeholder.com/200x150' }}"
                         class="w-full rounded-xl mb-4">

                    <h3 class="font-bold text-lg">
                        {{ $medicine->name }}
                    </h3>

                    <p class="text-gray-500 mb-2">
                        {{ $medicine->brand }}
                    </p>

                    <p class="font-bold text-xl mb-4">
                        ₹{{ $medicine->price }}
                    </p>

                    @if($medicine->stock <= 0)

                        <div>
                            <p class="text-red-600 font-bold mb-3">
                                OUT OF STOCK
                            </p>

                            <form action="{{ route('reminder.store', $medicine->id) }}" method="POST">
                                @csrf

                                <button class="w-full bg-gray-900 text-white py-3 rounded-xl hover:bg-black">
                                    Remind Me Later
                                </button>
                            </form>
                        </div>

                    @else

                        <form action="{{ route('cart.add', $medicine->id) }}" method="POST">
                            @csrf

                            <button class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600">
                                Add to Cart
                            </button>
                        </form>

                    @endif

                </div>

            @endforeach

        </div>

    </div>
</x-app-layout>