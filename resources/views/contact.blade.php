@php
    if (auth()->check()) {
        // $roles = auth()->user()->roles ?? [];
        $role = [auth()->user()->role];
        $layout = in_array('admin', $role) ? 'layout.main' : 'layout.inner';
    } else {
        // If not authenticated, use a guest layout
        $layout = 'layout.basic';
    }
@endphp
@extends($layout)
@section('title', 'Contact')
@section('content')
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6 lg:px-20">
            <!-- Heading -->
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-gray-800">Get in <span class="text-sky-700">Touch</span></h2>
                <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                    Have questions or want to join our fitness community? Reach out to us today!
                </p>
            </div>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white shadow-lg rounded-xl p-8">
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" id="name" name="name" required
                                class="mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email" required
                                class="mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                            <textarea id="message" name="message" rows="5" required
                                class="mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg shadow hover:bg-indigo-700 transition">
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="space-y-8">
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Contact Information</h3>
                        <p class="text-gray-600 mb-2">📞 01208405674</p>
                        <a href="https://www.facebook.com/profile.php?id=61575818430458" class="text-gray-600"
                            target="_blank" rel="noopener noreferrer">
                            facebook ⓕ️ Eat Right
                        </a>
                    </div>

                    <div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Follow Us</h3>
                        <div class="flex justify-start items-center space-x-4">
                            <i class="text-3xl font-extrabold fa-brands fa-whatsapp" style="color: #36dd08;"></i>
                            <a href="https://wa.me/201208405674?text=Hello%20I%20want%20to%20chat%20with%20you"
                                class="text-indigo-600 hover:text-indigo-800">Chat with us on WhatsApp</a>

                        </div>
                    </div>
                    <!-- Logo + Title -->
                    <div class="flex items-center gap-3">
                        <img class="w-16 sm:w-20 rounded-xl" src="{{ asset('images/nutrition_logo.jpg') }}"
                            alt="Nutrition Assist Logo">
                        <h1 class="text-xl sm:text-2xl font-bold text-green-700">Nutrition Assist</h1>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
