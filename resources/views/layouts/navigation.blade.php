<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-8 lg:px-12">
        <div class="flex justify-between items-center h-20">

            <!-- LEFT -->
            <div class="flex items-center">

                <!-- Logo -->
                <a href="{{ url('/') }}" class="shrink-0 mr-20">
                    <span class="text-4xl font-bold text-red-500 tracking-tight">
                        MediNow
                    </span>
                </a>

                <!-- Desktop Navigation -->
                @auth
                    <div class="hidden sm:flex items-center">

                        {{-- CUSTOMER --}}
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('customer.dashboard') }}"
                               class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition {{ request()->routeIs('customer.dashboard') ? 'text-red-500 border-b-2 border-red-500 pb-1' : '' }}">
                                Dashboard
                            </a>

                            <a href="{{ route('medicine.store') }}"
                               class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition {{ request()->routeIs('medicine.store') ? 'text-red-500 border-b-2 border-red-500 pb-1' : '' }}">
                                Medicines
                            </a>

                            <a href="{{ route('blood.tests') }}"
                               class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition {{ request()->routeIs('blood.tests') ? 'text-red-500 border-b-2 border-red-500 pb-1' : '' }}">
                                Blood Tests
                            </a>

                            <a href="{{ route('cart.index') }}"
                               class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition {{ request()->routeIs('cart.index') ? 'text-red-500 border-b-2 border-red-500 pb-1' : '' }}">
                                Cart
                            </a>
                        @endif

                        {{-- DELIVERY --}}
                        @if(auth()->user()->isDeliveryPartner())
                            <a href="{{ route('delivery.dashboard') }}"
                               class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">
                                Dashboard
                            </a>
                        @endif

                        {{-- ADMIN --}}
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Dashboard</a>
                            <a href="{{ route('admin.users') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Users</a>
                            <a href="{{ route('admin.inventory') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Inventory</a>
                            <a href="{{ route('admin.orders') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Orders</a>
                            <a href="{{ route('admin.tests') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Tests</a>
                        @endif

                        {{-- PHARMACIST --}}
                        @if(auth()->user()->isPharmacist())
                            <a href="{{ route('pharmacist.dashboard') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Dashboard</a>
                            <a href="{{ route('pharmacist.prescriptions') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Prescriptions</a>
                            <a href="{{ route('pharmacist.inventory') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Inventory</a>
                        @endif

                        {{-- LAB --}}
                        @if(auth()->user()->isLabStaff())
                            <a href="{{ route('lab.dashboard') }}" class="px-5 text-lg font-medium text-gray-700 hover:text-red-500 transition">Dashboard</a>
                        @endif

                    </div>
                @endauth
            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex items-center">

                @auth
                    <x-dropdown align="right" width="48">

                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-4 py-2 rounded-xl hover:bg-gray-50 transition">
                                <span class="font-medium text-gray-700">
                                    {{ Auth::user()->name }}
                                </span>

                                <svg class="h-4 w-4 text-gray-500"
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if(auth()->user()->isCustomer() || auth()->user()->isDeliveryPartner())
                                <x-dropdown-link :href="route('profile.edit')">
                                    Profile
                                </x-dropdown-link>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </x-dropdown-link>
                            </form>
                        </x-slot>

                    </x-dropdown>

                @else
                    <div class="flex items-center gap-6">
                        <a href="{{ route('login') }}"
                           class="text-gray-700 hover:text-red-500 font-medium text-lg transition">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                           class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-medium transition shadow-sm">
                            Register
                        </a>
                    </div>
                @endauth

            </div>

        </div>
    </div>
</nav>