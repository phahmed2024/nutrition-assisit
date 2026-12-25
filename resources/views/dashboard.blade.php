@php
    $role = auth()->user()->role; // no brackets
    $layout = $role === 'admin' ? 'layout.main' : 'layout.inner';

@endphp


@extends($layout)


@section('title', 'Nutritionist Dashboard')

@section('content')
    @if ($role === 'admin')
        <div class="bg-gray-50 min-h-screen py-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
                <p class="text-gray-600 mt-2">
                    Welcome back, {{ auth()->user()->name }}! Here's an overview of your platform.
                </p>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Non-admin Users -->
                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Non-Admin Users</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $nonAdminUsers ?? 0 }}</p>
                            </div>
                            <div class="bg-green-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-xl shadow-sm mt-8">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-800">User Subscriptions</h2>
                        <p class="text-gray-600 text-sm">Details of each user’s subscription</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Package Type
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Start Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">End Date
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($users as $user)
                                    <tr class="bg-gray-100">
                                        <td colspan="5" class="px-6 py-4 font-semibold text-gray-800">
                                            {{ $user->name }}
                                        </td>
                                    </tr>

                                    @forelse($user->subscriptions as $subscription)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 text-sm text-gray-600"></td>
                                            <!-- empty, since user name is above -->
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                {{ $subscription->subscriptionPackage->subscriptionType->type ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                {{ $subscription->duration_months ?? 'N/A' }} months
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                {{ $subscription->start ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                {{ $subscription->end ?? 'N/A' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                                No subscriptions found for this user.
                                            </td>
                                        </tr>
                                    @endforelse
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                            No non-admin users found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-gray-50 min-h-screen py-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Welcome Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">Welcome back, {{ auth()->user()->name }}! 👋</h1>
                    <p class="text-gray-600 mt-2">Here's what's happening with your patients today.</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Patients -->
                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Patients</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalPatients ?? 0 }}</p>
                            </div>
                            <div class="bg-green-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Active Plans -->
                    <!--<div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">-->
                    <!--    <div class="flex items-center justify-between">-->
                    <!--        <div>-->
                    <!--            <p class="text-gray-500 text-sm">Active Meal Plans</p>-->
                    <!--            <p class="text-3xl font-bold text-gray-800">{{ $activePlans ?? 0 }}</p>-->
                    <!--        </div>-->
                    <!--        <div class="bg-blue-100 rounded-full p-3">-->
                    <!--            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
                    <!--                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>-->
                    <!--            </svg>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!-- Recent Visits -->
                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-amber-500">
                        <div class="flex items-center justify-between">

                            <div>
                                <p class="text-gray-500 text-sm">Recent Visits</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $recentVisits->count() ?? 0 }}</p>
                            </div>
                            <div class="bg-amber-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Avg Progress -->
                    <!--<div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">-->
                    <!--    <div class="flex items-center justify-between">-->
                    <!--        <div>-->
                    <!--            <p class="text-gray-500 text-sm">Avg Patient Progress</p>-->
                    <!--            <p class="text-3xl font-bold text-gray-800">{{ $avgProgress ?? 0 }}%</p>-->
                    <!--        </div>-->
                    <!--        <div class="bg-purple-100 rounded-full p-3">-->
                    <!--            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
                    <!--                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>-->
                    <!--            </svg>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- Recent Patients List (Left) -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h2 class="text-xl font-semibold text-gray-800">Recent Patients</h2>
                                <p class="text-gray-600 text-sm">Your most recently added patients</p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                Patient</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                Progress</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                Status</th>
                                         
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @forelse($recentPatients ?? [] as $patient)
                                            <tr class="hover:bg-gray-50 cursor-pointer">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center">
                                                        <div
                                                            class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-semibold">
                                                            {{ mb_substr($patient->name, 0, 1, 'UTF-8') }}
                                                        </div>
                                                        <div class="ml-3">
                                                            <p class="text-sm font-medium text-gray-900">
                                                                {{ $patient->name }}</p>
                                                            <p class="text-xs text-gray-500">{{ $patient->age }}-year</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <!--<td class="px-6 py-4 text-sm text-gray-600">{{ $patient->goal ?? 'Weight Loss' }}</td>-->
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center">
                                                        <div class="flex-1 mr-3">
                                                            <div >

                                                                @php
                                                                    $progress = $patient->getWeightProgress();
                                                                @endphp

                                                                @if ($progress)
                                                                    <div class="bg-gray-200 rounded-full p-2">
                                                                        <strong>Progress:</strong>
                                                                        {{ $progress->total_progress > 0 ? '+' : '' }}{{ $progress->total_progress }}
                                                                        kg
                                                                        <span class="text-muted">(in
                                                                            {{ $progress->days_between }} days)</span>

                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <!--<span class="text-sm text-gray-600">{{ $patient->progress ?? 65 }}%</span>-->
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <span class="px-2 py-1 text-xs rounded-full {{ $patient->status }}">
                                                        {{ ucfirst($patient->status ?? 'Active') }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">No patients
                                                    yet. Add your first patient!</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="px-6 py-4 border-t border-gray-200">
                                <a href="{{ route('patients.index') }}"
                                    class="text-green-600 hover:text-green-700 text-sm font-medium">View All Patients →</a>
                            </div>
                        </div>

                        <!-- Recent Calculations -->
                        <!--<div class="bg-white rounded-xl shadow-sm mt-8">-->
                        <!--    <div class="px-6 py-4 border-b border-gray-200">-->
                        <!--        <h2 class="text-xl font-semibold text-gray-800">Recent Nutrition Calculations</h2>-->
                        <!--        <p class="text-gray-600 text-sm">Latest BMI and calorie calculations</p>-->
                        <!--    </div>-->
                        <!--    <div class="divide-y divide-gray-200">-->
                        <!--        @forelse($recentCalculations ?? [] as $calculation)
    -->
                        <!--        <div class="px-6 py-4 hover:bg-gray-50">-->
                        <!--            <div class="flex justify-between items-center">-->
                        <!--                <div>-->
                        <!--                    <p class="font-medium text-gray-900">{{ $calculation->patient_name }}</p>-->
                        <!--                    <p class="text-sm text-gray-500">BMI: {{ $calculation->bmi ?? '24.5' }} | Calories: {{ $calculation->calories ?? '2000' }} kcal/day</p>-->
                        <!--                </div>-->
                        <!--                <span class="text-xs text-gray-400">{{ $calculation->created_at->diffForHumans() ?? '2 hours ago' }}</span>-->
                        <!--            </div>-->
                        <!--        </div>-->
                    <!--        @empty-->
                        <!--        <div class="px-6 py-8 text-center text-gray-500">No calculations yet. Start calculating nutritional needs!</div>-->
                        <!--
    @endforelse-->
                        <!--    </div>-->
                        <!--</div>-->
                    </div>

                    <!-- Right Sidebar -->
                    <div class="space-y-8">



                        <!-- Daily Meal Plan Template -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Today's Meal Template 🥗</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Breakfast</span>
                                    <span class="text-sm text-gray-500">Oatmeal + Berries + Protein</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Lunch</span>
                                    <span class="text-sm text-gray-500">Grilled Chicken + Quinoa + Veggies</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Snack</span>
                                    <span class="text-sm text-gray-500">Greek Yogurt + Nuts</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Dinner</span>
                                    <span class="text-sm text-gray-500">Salmon + Sweet Potato + Broccoli</span>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Appointments -->
                        <!--<div class="bg-white rounded-xl shadow-sm p-6">-->
                        <!--    <h3 class="text-lg font-semibold text-gray-800 mb-4">Upcoming Appointments 📅</h3>-->
                        <!--    <div class="space-y-3">-->
                        <!--        @forelse($upcomingAppointments ?? [] as $appointment)
    -->
                        <!--        <div class="border-l-4 border-green-500 pl-3 py-2">-->
                        <!--            <p class="font-medium text-gray-800">{{ $appointment->patient_name }}</p>-->
                        <!--            <p class="text-sm text-gray-500">{{ $appointment->time ?? '10:00 AM' }}</p>-->
                        <!--        </div>-->
                    <!--        @empty-->
                        <!--        <p class="text-gray-500 text-sm">No upcoming appointments</p>-->
                        <!--
    @endforelse-->
                        <!--    </div>-->
                        <!--    <button class="mt-4 w-full text-center text-green-600 text-sm font-medium hover:text-green-700">Schedule Appointment →</button>-->
                        <!--</div>-->

                        <!-- Nutrition Tips -->
                        <div class="bg-amber-50 rounded-xl shadow-sm p-6 border border-amber-200">
                            <h3 class="text-lg font-semibold text-amber-800 mb-2">💡 Daily Nutrition Tip</h3>
                            <p class="text-amber-700 text-sm">Stay hydrated! Drinking water before meals can help with
                                portion control and digestion.</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Bar -->
                <div class="mt-8 bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions ⚡</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="{{ route('patients.create') }}"
                            class="text-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition">
                            <div class="text-2xl mb-1">👤</div>
                            <div class="text-sm font-medium text-gray-700">Add Patient</div>
                        </a>
                        <a href="{{ route('visits.create') }}"
                            class="text-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                            <div class="text-2xl mb-1">📊</div>
                            <div class="text-sm font-medium text-gray-700">New Calculation</div>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    @endif
@endsection
