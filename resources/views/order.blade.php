@extends('layouts.app')

@section('content')

<section class="max-w-4xl mx-auto py-16">

    <div class="bg-white rounded-2xl shadow-xl p-10">

        <h2 class="text-4xl font-bold text-center text-gray-800 mb-10">
            Choose Your Service
        </h2>

        <form onsubmit="return handleContinue(event)">

            <!-- SERVICE TYPE -->
            <div class="mb-8">
                <label class="block text-lg font-semibold mb-4">
                    Select Service
                </label>

                <select id="serviceSelect"
                        onchange="toggleOptions()"
                        class="w-full border border-gray-300 rounded-xl p-4 text-lg focus:outline-none focus:ring-2 focus:ring-red-400">
                    <option value="">Choose a service</option>
                    <option value="medicine">Medicine Delivery</option>
                    <option value="blood">Blood Test</option>
                </select>
            </div>

            <!-- BLOOD TEST OPTIONS -->
            <div id="bloodOptions" class="hidden mb-8">
                <label class="block text-lg font-semibold mb-4">
                    Select Blood Test Type
                </label>

                <select class="w-full border border-gray-300 rounded-xl p-4 text-lg focus:outline-none focus:ring-2 focus:ring-red-400">
                    <option>Complete Blood Count (CBC)</option>
                    <option>Blood Sugar Test</option>
                    <option>Thyroid Profile</option>
                    <option>Lipid Profile</option>
                    <option>Liver Function Test</option>
                    <option>Kidney Function Test</option>
                    <option>Vitamin Deficiency Panel</option>
                </select>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-center mt-10">
                <button type="submit"
                    class="bg-red-500 text-white w-[350px] py-4 rounded-xl text-lg font-semibold hover:bg-red-600 transition shadow-lg">
                    Continue
                </button>
            </div>

        </form>

    </div>

</section>

<script>
    function toggleOptions() {
        const service = document.getElementById('serviceSelect').value;
        const blood = document.getElementById('bloodOptions');

        blood.classList.add('hidden');

        if (service === 'blood') {
            blood.classList.remove('hidden');
        }
    }

    function handleContinue(event) {
        event.preventDefault();

        const service = document.getElementById('serviceSelect').value;

        if (service === "medicine") {
            window.location.href = "/medicine-store";
        }
        else if (service === "blood") {
            alert("Blood Test booking page will open next.");
        }
        else {
            alert("Please select a service first.");
        }

        return false;
    }
</script>

@endsection