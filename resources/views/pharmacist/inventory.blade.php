<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Medicine Inventory Management
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-6">

        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="text-left px-6 py-4">Medicine</th>
                        <th class="text-left px-6 py-4">Brand</th>
                        <th class="text-left px-6 py-4">Category</th>
                        <th class="text-left px-6 py-4">Price</th>
                        <th class="text-left px-6 py-4">Stock</th>
                        <th class="text-left px-6 py-4">Type</th>
                        <th class="text-left px-6 py-4">Update Stock</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($medicines as $medicine)
                        <tr class="border-b">

                            <td class="px-6 py-4 font-semibold">
                                {{ $medicine->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $medicine->brand }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $medicine->category }}
                            </td>

                            <td class="px-6 py-4">
                                ₹{{ $medicine->price }}
                            </td>

                            <td class="px-6 py-4">
                                @if($medicine->stock <= 0)
                                    <span class="text-red-600 font-bold">
                                        Out of Stock
                                    </span>
                                @else
                                    {{ $medicine->stock }}
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if($medicine->requires_prescription)
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                        Prescription
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                        OTC
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <form action="{{ route('pharmacist.stock.update', $medicine->id) }}"
                                      method="POST"
                                      class="flex items-center gap-3">
                                    @csrf
                                    @method('PATCH')

                                    <input type="number"
                                           name="stock"
                                           min="0"
                                           value="{{ $medicine->stock }}"
                                           class="w-24 rounded-xl border-gray-300 shadow-sm">

                                    <button class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600">
                                        Save
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
</x-app-layout>