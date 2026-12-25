{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="en">
{{-- <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutrition Assist - Welcome</title>
    @vite('resources/css/app.css')
</head> --}}
@include('components.head')

<body class="bg-gray-50 text-gray-800  min-h-screen flex flex-col">


    {{-- Header --}}
    <header class="bg-white shadow ">

        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <!-- Logo + Title -->
            <div class="flex items-center gap-3">
                <img class="w-16 sm:w-20 rounded-xl" src="{{ asset('images/nutrition_logo.jpg') }}"
                    alt="Nutrition Assist Logo">
                <h1 class="text-xl sm:text-2xl font-bold text-green-700">Nutrition Assist</h1>
            </div>

            <!-- Navigation -->
            <nav class="flex flex-col sm:flex-row gap-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="rounded-md px-3 py-2 text-green-700 hover:text-green-500 transition text-center">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="rounded-md px-3 py-2 text-gray-700 border border-gray-300 hover:bg-gray-100 transition text-center">
                        Log in
                    </a>
                    <a href="{{ route('register') }}"
                        class="rounded-md px-3 py-2 text-white bg-green-600 hover:bg-green-700 transition text-center">
                        Register
                    </a>
                @endauth
            </nav>
        </div>

    </header>
    <div class="flex-grow">
        {{-- Hero Section --}}
        <section class="text-center py-12">
            <h2 class="text-4xl font-bold text-green-700">Eat Smart, Live Better</h2>
            <p class="mt-4 text-lg text-gray-600">Your companion for healthy living and balanced nutrition</p>
        </section>

        {{-- Healthy Food Images --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto px-4 pb-12">
            <div class="rounded-lg overflow-hidden shadow-lg">
                <img src="/images/food1.jpg" alt="Healthy Balanced Plate" class="w-full h-64 object-cover">
                <div class="p-4">
                    <h3 class="text-xl font-semibold text-green-600">Balanced Meals</h3>
                    <p class="text-gray-600 mt-2">Build a plate with proteins, grains, and colorful vegetables.</p>
                </div>
            </div>

            <div class="rounded-lg overflow-hidden shadow-lg">
                <img src="/images/food2.jpg" alt="Fresh Fruits Basket" class="w-full h-64 object-cover">
                <div class="p-4">
                    <h3 class="text-xl font-semibold text-green-600">Fresh Fruits</h3>
                    <p class="text-gray-600 mt-2">Boost your energy with seasonal fruits full of vitamins.</p>
                </div>
            </div>

            <div class="rounded-lg overflow-hidden shadow-lg">
                <img src="/images/food3.jpg" alt="Berry Green Smoothie" class="w-full h-64 object-cover">
                <div class="p-4">
                    <h3 class="text-xl font-semibold text-green-600">Healthy Smoothies</h3>
                    <p class="text-gray-600 mt-2">Enjoy refreshing smoothies made with berries and greens.</p>
                </div>
            </div>
        </section>

    </div>

    {{-- Footer --}}
    @include('components.footer')
    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery, Popper, Bootstrap JS (Bootstrap 4) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>

</html>
