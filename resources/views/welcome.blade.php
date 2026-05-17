@extends('layouts.app')

@section('content')

<!-- HERO CAROUSEL -->
<section class="max-w-7xl mx-auto">

    <div class="relative w-full overflow-hidden rounded-2xl shadow-xl h-[550px]">

        <!-- SLIDES -->
        <div id="carousel" class="flex h-full transition-transform duration-700 ease-in-out">

            <!-- Slide 1 -->
            <div class="relative min-w-full h-full">
                <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=1600"
                     class="w-full h-full object-cover"
                     alt="Medicine Delivery">

                <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white text-center px-8">
                    <h2 class="text-5xl md:text-6xl font-bold mb-6">
                        Get Medicines Delivered in Minutes
                    </h2>

                    <p class="text-xl max-w-3xl">
                        Fast, reliable doorstep medicine delivery whenever you need it.
                    </p>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="relative min-w-full h-full">
                <img src="{{ asset('images/medicines.jpg') }}"
                     class="w-full h-full object-cover"
                     alt="Pharmacy">

                <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white text-center px-8">
                    <h2 class="text-5xl md:text-6xl font-bold mb-6">
                        Trusted Pharmacies Near You
                    </h2>

                    <p class="text-xl max-w-3xl">
                        Verified medicines from reliable pharmacy partners.
                    </p>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="relative min-w-full h-full">
                <img src="{{ asset('images/delivery.png') }}"
                     class="w-full h-full object-cover"
                     alt="Healthcare">

                <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white text-center px-8">
                    <h2 class="text-5xl md:text-6xl font-bold mb-6">
                        Emergency Delivery 24/7
                    </h2>

                    <p class="text-xl max-w-3xl">
                        Medicines delivered whenever emergencies strike.
                    </p>
                </div>
            </div>

        </div>

        <!-- CONTROLS -->
        <button onclick="prevSlide()"
            class="absolute left-6 top-1/2 -translate-y-1/2 bg-white text-black px-4 py-3 rounded-full shadow hover:bg-gray-100">
            ❮
        </button>

        <button onclick="nextSlide()"
            class="absolute right-6 top-1/2 -translate-y-1/2 bg-white text-black px-4 py-3 rounded-full shadow hover:bg-gray-100">
            ❯
        </button>

    </div>

    <!-- ORDER BUTTON -->
    <div class="flex justify-center mt-8">
        @if(session('logged_in'))
            <a href="/order"
               class="bg-red-500 text-white w-[500px] text-center py-4 rounded-xl text-lg font-semibold shadow-lg hover:bg-red-600 transition">
                Order Now
            </a>
        @else
            <a href="/login"
               class="bg-gray-400 text-white w-[500px] text-center py-4 rounded-xl text-lg font-semibold shadow-lg hover:bg-gray-500 transition">
                Login to Order
            </a>
        @endif
    </div>

</section>

<!-- ABOUT -->
<section id="about" class="max-w-7xl mx-auto py-20 text-center">
    <h2 class="text-4xl font-bold text-gray-800 mb-6">
        Your Trusted Medicine Delivery Partner
    </h2>

    <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        MediNow ensures quick access to medicines with secure ordering,
        verified pharmacies, and rapid doorstep delivery.
    </p>
</section>

<!-- SERVICES -->
<section id="services" class="max-w-7xl mx-auto py-16">
    <h3 class="text-red-500 text-center font-semibold text-lg mb-2">
        OUR SERVICES
    </h3>

    <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">
        We Care for Your Health
    </h2>

    <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6">

        <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="text-5xl mb-4">💊</div>
            <h3 class="text-xl font-semibold mb-3">Prescription Orders</h3>
            <p class="text-gray-600">
                Upload and order prescription medicines securely.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="text-5xl mb-4">🚴</div>
            <h3 class="text-xl font-semibold mb-3">Fast Delivery</h3>
            <p class="text-gray-600">
                Receive medicines quickly at your doorstep.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="text-5xl mb-4">📍</div>
            <h3 class="text-xl font-semibold mb-3">Live Tracking</h3>
            <p class="text-gray-600">
                Track your delivery in real time.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="text-5xl mb-4">🩺</div>
            <h3 class="text-xl font-semibold mb-3">24/7 Support</h3>
            <p class="text-gray-600">
                Emergency medicine support anytime.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition">
            <div class="text-5xl mb-4">🩸</div>
            <h3 class="text-xl font-semibold mb-3">Blood Test at Dashboard</h3>
            <p class="text-gray-600">
                Book diagnostic blood tests with home sample collection.
            </p>
        </div>

    </div>
</section>

<script>
    let currentSlide = 0;
    const carousel = document.getElementById('carousel');
    const totalSlides = 3;

    function updateCarousel() {
        carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateCarousel();
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateCarousel();
    }

    setInterval(nextSlide, 4000);
</script>

@endsection