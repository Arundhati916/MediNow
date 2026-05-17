<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-4xl mx-auto px-6">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-gray-900">
                    Edit Profile
                </h1>

                <p class="text-gray-500 mt-2 text-lg">
                    Update your personal information.
                </p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 text-green-700 px-6 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mb-6 bg-red-100 text-red-700 px-6 py-4 rounded-2xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white rounded-3xl shadow-sm p-10">

                @csrf

                <!-- Profile Picture -->
                <div class="mb-10">
                    <label class="block text-gray-700 font-semibold mb-3">
                        Profile Picture
                    </label>

                    @php
                        $pfp = null;

                        if ($user->isCustomer() && $user->customer?->pfp) {
                            $pfp = asset('storage/' . $user->customer->pfp);
                        }

                        if ($user->isDeliveryPartner() && $user->deliveryPartner?->pfp) {
                            $pfp = asset('storage/' . $user->deliveryPartner->pfp);
                        }
                    @endphp

                    @if($pfp)
                        <img src="{{ $pfp }}"
                             alt="Profile"
                             class="w-24 h-24 rounded-full object-cover mb-4 border">
                    @endif

                    <input type="file"
                           name="pfp"
                           class="block w-full rounded-xl border-gray-300">
                </div>

                <!-- Common Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full rounded-xl border-gray-300">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full rounded-xl border-gray-300">
                    </div>

                </div>

                <!-- Customer Fields -->
                @if($user->isCustomer())

                    <div class="border-t pt-10">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            Customer Details
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    Date of Birth
                                </label>

                                <input type="date"
                                       name="dob"
                                       value="{{ old('dob', $user->customer?->dob) }}"
                                       class="w-full rounded-xl border-gray-300">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    Gender
                                </label>

                                <select name="gender"
                                        class="w-full rounded-xl border-gray-300">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender', $user->customer?->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $user->customer?->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $user->customer?->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    Occupation
                                </label>

                                <input type="text"
                                       name="occupation"
                                       value="{{ old('occupation', $user->customer?->occupation) }}"
                                       class="w-full rounded-xl border-gray-300">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    Salary
                                </label>

                                <input type="number"
                                       name="salary"
                                       value="{{ old('salary', $user->customer?->salary) }}"
                                       class="w-full rounded-xl border-gray-300">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-semibold mb-2">
                                    Address
                                </label>

                                <textarea name="address"
                                          rows="4"
                                          class="w-full rounded-xl border-gray-300">{{ old('address', $user->customer?->address) }}</textarea>
                            </div>

                        </div>
                    </div>

                @endif

                <!-- Delivery Partner Fields -->
                @if($user->isDeliveryPartner())

                    <div class="border-t pt-10">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            Delivery Partner Details
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    Phone
                                </label>

                                <input type="text"
                                       name="phone"
                                       value="{{ old('phone', $user->deliveryPartner?->phone) }}"
                                       class="w-full rounded-xl border-gray-300">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    Vehicle Type
                                </label>

                                <input type="text"
                                       name="vehicle_type"
                                       value="{{ old('vehicle_type', $user->deliveryPartner?->vehicle_type) }}"
                                       class="w-full rounded-xl border-gray-300">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-semibold mb-2">
                                    License Number
                                </label>

                                <input type="text"
                                       name="license_number"
                                       value="{{ old('license_number', $user->deliveryPartner?->license_number) }}"
                                       {{ $user->deliveryPartner?->status !== 'pending' ? 'readonly' : '' }}
                                       class="w-full rounded-xl border-gray-300
                                       {{ $user->deliveryPartner?->status !== 'pending' ? 'bg-gray-100' : '' }}">
                            </div>

                        </div>
                    </div>

                @endif

                <!-- Submit -->
                <div class="mt-10">
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-2xl font-semibold transition">
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>