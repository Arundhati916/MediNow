<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">
                        Inventory
                    </h1>

                    <p class="text-gray-500 mt-2 text-lg">
                        Manage medicines and stock levels.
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

            <!-- Table -->
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Medicine</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Stock</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Price</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Status</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($medicines as $medicine)
                                <tr class="border-b border-gray-100">

                                    <!-- Medicine -->
                                    <td class="px-6 py-5">
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $medicine->name }}
                                            </p>

                                            <p class="text-sm text-gray-500">
                                                {{ $medicine->category }}
                                            </p>
                                        </div>
                                    </td>

                                    <!-- Stock -->
                                    <td class="px-6 py-5">
                                        @if($medicine->stock <= 10)
                                            <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-2xl text-sm font-medium">
                                                {{ $medicine->stock }} (Low)
                                            </span>
                                        @else
                                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-2xl text-sm font-medium">
                                                {{ $medicine->stock }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Price -->
                                    <td class="px-6 py-5">
                                        ₹{{ number_format($medicine->price, 2) }}
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5">
                                        @if($medicine->status === 'active')
                                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-2xl text-sm font-medium">
                                                Active
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-2xl text-sm font-medium">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-5 space-y-3">

                                        <!-- Toggle -->
                                        <form action="{{ route('admin.inventory.toggle', $medicine->id) }}"
                                              method="POST">
                                            @csrf

                                            <button type="submit"
                                                class="px-5 py-2 rounded-2xl text-white font-medium transition
                                                {{ $medicine->status === 'active'
                                                    ? 'bg-red-500 hover:bg-red-600'
                                                    : 'bg-green-500 hover:bg-green-600' }}">
                                                {{ $medicine->status === 'active' ? 'Disable' : 'Enable' }}
                                            </button>
                                        </form>

                                        <!-- Restock -->
                                        <form action="{{ route('admin.inventory.restock', $medicine->id) }}"
                                              method="POST"
                                              class="flex gap-2 mt-2">
                                            @csrf

                                            <input type="number"
                                                   name="stock"
                                                   min="1"
                                                   placeholder="Qty"
                                                   required
                                                   class="w-24 rounded-xl border-gray-300">

                                            <button type="submit"
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-2xl font-medium transition">
                                                Restock
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-10 text-gray-500">
                                        No medicines found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $medicines->links() }}
            </div>

        </div>
    </div>
</x-app-layout>