@php
    if (auth()->check()) {
        // $roles = auth()->user()->roles ?? [];
        $roles = [auth()->user()->roles];
        $layout = in_array('admin', $roles) ? 'layout.main' : 'layout.inner';
    } else {
        // If not authenticated, use a guest layout
        $layout = 'layout.basic';
    }
@endphp
@extends($layout)
@section('title', 'About')
@section('content')
   <section class="bg-gradient-to-br from-green-50 to-amber-50 py-16">
    <div class="container mx-auto px-6 lg:px-20">
        <!-- Heading -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-800">About <span class="text-green-600">Nutrition Assist</span>
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Your intelligent partner in nutrition planning — helping nutritionists calculate, track, and optimize
                dietary needs for every patient.
            </p>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Image -->
            <div class="order-2 lg:order-1">
                <img src="/images/nutrition_logo.jpg" alt="Healthy nutrition planning"
                    class="w-full rounded-2xl shadow-xl border-4 border-white">
            </div>

            <!-- Text Content -->
            <div class="order-1 lg:order-2">
                <h3 class="text-2xl font-semibold text-green-800 mb-4">Our Mission</h3>
                <p class="text-gray-700 mb-6 leading-relaxed">
                    To empower nutritionists and dietitians with smart tools that simplify complex nutritional
                    calculations, save time, and help patients achieve their health goals through personalized meal
                    planning.
                </p>

                <h3 class="text-2xl font-semibold text-green-800 mb-4">Smart Nutrition Technology</h3>
                <p class="text-gray-700 mb-6 leading-relaxed">
                    <span class="text-xl font-semibold text-amber-700">Nutrition Assist</span> leverages evidence-based
                    nutrition science to help you:
                </p>

                <!-- Features -->
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <span
                            class="flex-shrink-0 w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center mr-3 text-sm">✓</span>
                        <p class="text-gray-700"><strong class="text-green-700">Calculate Macronutrients</strong> —
                            Automatically determine protein, carbs, and fat needs based on patient goals</p>
                    </li>
                    <li class="flex items-start">
                        <span
                            class="flex-shrink-0 w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center mr-3 text-sm">✓</span>
                        <p class="text-gray-700"><strong class="text-green-700">Track Micronutrients</strong> — Monitor
                            vitamins, minerals, and essential nutrients for optimal health</p>
                    </li>
                    <li class="flex items-start">
                        <span
                            class="flex-shrink-0 w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center mr-3 text-sm">✓</span>
                        <p class="text-gray-700"><strong class="text-green-700">BMI & Calorie Calculators</strong> —
                            Instant calculations for weight management and metabolic health</p>
                    </li>
                    <li class="flex items-start">
                        <span
                            class="flex-shrink-0 w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center mr-3 text-sm">✓</span>
                        <p class="text-gray-700"><strong class="text-green-700">Patient Management</strong> — Store and
                            track progress for multiple clients in one dashboard</p>
                    </li>
                    <li class="flex items-start">
                        <span
                            class="flex-shrink-0 w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center mr-3 text-sm">✓</span>
                        <p class="text-gray-700"><strong class="text-green-700">Meal Planning Tools</strong> — Create
                            customized meal plans with portion guidance</p>
                    </li>
                    <li class="flex items-start">
                        <span
                            class="flex-shrink-0 w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center mr-3 text-sm">✓</span>
                        <p class="text-gray-700"><strong class="text-green-700">Progress Analytics</strong> — Visual charts
                            and reports to track patient outcomes</p>
                    </li>
                </ul>

                <!-- Stats/Highlights -->
                <div class="grid grid-cols-3 gap-4 mt-8 mb-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">500+</div>
                        <div class="text-sm text-gray-600">Food Database</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">30s</div>
                        <div class="text-sm text-gray-600">Quick Calculations</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">100%</div>
                        <div class="text-sm text-gray-600">Customizable</div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="mt-8">
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-2 bg-green-600 text-white px-8 py-3 rounded-lg shadow-lg hover:bg-green-700 transition transform hover:scale-105">
                        <span>🥗</span>
                        Start Your Nutrition Journey
                        <span>→</span>
                    </a>
                    <p class="text-sm text-gray-500 mt-3">Free for nutritionists — Start helping more patients today</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
