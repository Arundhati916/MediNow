<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">
                        Users
                    </h1>

                    <p class="text-gray-500 mt-2 text-lg">
                        Manage platform users and access.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-900 text-white px-6 py-3 rounded-2xl hover:bg-black transition">
                    Back to Dashboard
                </a>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-3xl shadow-sm p-6 mb-8">
                <div class="flex flex-wrap gap-3">

                    <a href="{{ route('admin.users') }}"
                       class="px-5 py-2 rounded-2xl font-medium transition
                       {{ !$roleFilter ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        All
                    </a>

                    <a href="{{ route('admin.users', ['role' => 'customer']) }}"
                       class="px-5 py-2 rounded-2xl font-medium transition
                       {{ $roleFilter === 'customer' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Customers
                    </a>

                    <a href="{{ route('admin.users', ['role' => 'delivery_partner']) }}"
                       class="px-5 py-2 rounded-2xl font-medium transition
                       {{ $roleFilter === 'delivery_partner' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Delivery
                    </a>

                    <a href="{{ route('admin.users', ['role' => 'pharmacist']) }}"
                       class="px-5 py-2 rounded-2xl font-medium transition
                       {{ $roleFilter === 'pharmacist' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Pharmacists
                    </a>

                    <a href="{{ route('admin.users', ['role' => 'lab_staff']) }}"
                       class="px-5 py-2 rounded-2xl font-medium transition
                       {{ $roleFilter === 'lab_staff' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Lab Staff
                    </a>

                </div>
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
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Name</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Role</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Status</th>
                                <th class="text-left px-6 py-4 text-gray-700 font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr class="border-b border-gray-100">

                                    <!-- Name -->
                                    <td class="px-6 py-5">
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $user->name }}
                                            </p>

                                            <p class="text-sm text-gray-500">
                                                {{ $user->email }}
                                            </p>
                                        </div>
                                    </td>

                                    <!-- Role -->
                                    <td class="px-6 py-5">
                                        <span class="capitalize">
                                            {{ str_replace('_', ' ', $user->role->name) }}
                                        </span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5">
                                        @if($user->status === 'active')
                                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-2xl text-sm font-medium">
                                                Active
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-2xl text-sm font-medium">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Action -->
                                    <td class="px-6 py-5">
                                        @if($user->role->name !== 'admin')
                                            <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                                @csrf

                                                <button type="submit"
                                                    class="px-5 py-2 rounded-2xl text-white font-medium transition
                                                    {{ $user->status === 'active'
                                                        ? 'bg-red-500 hover:bg-red-600'
                                                        : 'bg-green-500 hover:bg-green-600' }}">
                                                    {{ $user->status === 'active' ? 'Disable' : 'Enable' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400">
                                                Protected
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-10 text-gray-500">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $users->links() }}
            </div>

        </div>
    </div>
</x-app-layout>