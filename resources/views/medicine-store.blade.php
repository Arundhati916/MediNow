<x-app-layout>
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

        <!-- Search -->
        <form method="GET" action="{{ route('medicine.store') }}" class="mb-10">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search medicines..."
                   class="w-full p-5 rounded-2xl border border-gray-300 shadow focus:outline-none text-lg">
        </form>

        <!-- Categories -->
        <div class="flex gap-4 overflow-x-auto pb-4 mb-10">
            <a href="{{ route('medicine.store') }}"
               class="bg-red-500 text-white px-6 py-3 rounded-full whitespace-nowrap">
                All
            </a>

            @foreach($categories as $category)
                <a href="{{ route('medicine.store', ['category' => $category]) }}"
                   class="bg-white shadow px-6 py-3 rounded-full whitespace-nowrap">
                    {{ $category }}
                </a>
            @endforeach
        </div>

        <!-- Products -->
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

                    <p class="font-bold text-xl mb-3">
                        ₹{{ $medicine->price }}
                    </p>

                    @if($medicine->requires_prescription)
                        <span class="inline-block bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm mb-3">
                            Prescription Required
                        </span>
                    @endif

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
                        @if($medicine->requires_prescription)
                            <a href="{{ route('prescription.approved.medicines') }}"
                               class="block text-center bg-red-500 text-white py-3 rounded-xl hover:bg-red-600">
                                Buy with Prescription
                            </a>
                        @else
                            <form action="{{ route('cart.add', $medicine->id) }}" method="POST">
                                @csrf
                                <button class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600">
                                    Add to Cart
                                </button>
                            </form>
                        @endif
                    @endif

                </div>
            @endforeach

        </div>

    </div>
</x-app-layout>