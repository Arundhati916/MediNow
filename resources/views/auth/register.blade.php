<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <!-- Full Name -->
        <div>
            <x-input-label for="name" :value="'Full Name'" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="'Email'" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="'Password'" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="'Confirm Password'" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
            />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <x-input-label for="role" :value="'Register As'" />
            <select
                name="role"
                id="role"
                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"
                required
            >
                <option value="">Select Role</option>

                @foreach($roles as $role)
                    <option value="{{ $role->id }}">
                        {{ ucwords(str_replace('_', ' ', $role->name)) }}
                    </option>
                @endforeach
            </select>

            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- CUSTOMER FIELDS -->
        <div id="customer-fields" style="display:none;">
            <hr class="my-6">

            <h3 class="text-lg font-semibold">Customer Details</h3>

            <div class="mt-4">
                <x-input-label for="dob" :value="'Date of Birth'" />
                <input
                    type="date"
                    name="dob"
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"
                >
            </div>

            <div class="mt-4">
                <x-input-label for="gender" :value="'Gender'" />
                <select
                    name="gender"
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"
                >
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mt-4">
                <x-input-label for="occupation" :value="'Occupation'" />
                <x-text-input
                    name="occupation"
                    class="block mt-1 w-full"
                    type="text"
                />
            </div>

            <div class="mt-4">
                <x-input-label for="salary" :value="'Salary'" />
                <x-text-input
                    name="salary"
                    class="block mt-1 w-full"
                    type="number"
                />
            </div>

            <div class="mt-4">
                <x-input-label for="address" :value="'Address'" />
                <textarea
                    name="address"
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"
                ></textarea>
            </div>

            <div class="mt-4">
                <x-input-label for="pfp" :value="'Profile Picture'" />
                <input
                    type="file"
                    name="pfp"
                    class="block mt-1 w-full"
                >
            </div>
        </div>

        <!-- DELIVERY FIELDS -->
        <div id="delivery-fields" style="display:none;">
            <hr class="my-6">

            <h3 class="text-lg font-semibold">Delivery Partner Details</h3>

            <div class="mt-4">
                <x-input-label for="phone" :value="'Phone Number'" />
                <x-text-input
                    id="phone"
                    name="phone"
                    type="text"
                    class="block mt-1 w-full"
                />
            </div>

            <div class="mt-4">
                <x-input-label for="vehicle_type" :value="'Vehicle Type'" />
                <select
                    name="vehicle_type"
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"
                >
                    <option value="">Select Vehicle</option>
                    <option value="Bike">Bike</option>
                    <option value="Scooter">Scooter</option>
                    <option value="Cycle">Cycle</option>
                </select>
            </div>

            <div class="mt-4">
                <x-input-label for="license_number" :value="'License Number'" />
                <x-text-input
                    id="license_number"
                    name="license_number"
                    type="text"
                    class="block mt-1 w-full"
                />
            </div>

            <div class="mt-4">
                <x-input-label for="pfp" :value="'Profile Picture'" />
                <input
                    type="file"
                    name="pfp"
                    class="block mt-1 w-full"
                >
            </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-end mt-6">
            <a
                class="underline text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('login') }}"
            >
                Already registered?
            </a>

            <x-primary-button class="ms-4">
                Register
            </x-primary-button>
        </div>
    </form>

    <script>
        const roleSelect = document.getElementById('role');
        const customerFields = document.getElementById('customer-fields');
        const deliveryFields = document.getElementById('delivery-fields');

        roleSelect.addEventListener('change', function () {
            const selectedValue = roleSelect.value;
            const selectedOption = roleSelect.options[roleSelect.selectedIndex].text.toLowerCase();

            customerFields.style.display = 'none';
            deliveryFields.style.display = 'none';

            if (selectedOption.includes('customer')) {
                customerFields.style.display = 'block';
            }

            if (selectedOption.includes('delivery')) {
                deliveryFields.style.display = 'block';
            }
        });
    </script>
</x-guest-layout>