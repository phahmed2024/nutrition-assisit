{{-- =========================================================
     HEADER / NAVIGATION
     Bootstrap 5 = dropdown behavior
     Tailwind = layout + styling
========================================================= --}}

@php
    $role = [auth()->user()->role];

    $aside = in_array('admin', $role) ? 'aside.admin' : 'aside.user';

    /*
|--------------------------------------------------------------------------
| Settings / Links
|--------------------------------------------------------------------------
*/
    $settings = [];

    if (Storage::exists('settings.json')) {
        $settings = json_decode(Storage::get('settings.json'), true);

        $links = $settings['links'] ?? [];
    } else {
        $links = [];
    }

    $user = Auth::user();

    /*
|--------------------------------------------------------------------------
| Normal Notifications
|--------------------------------------------------------------------------
*/
    if (in_array('admin', $role)) {
        $notifications = $user
            ->unreadNotifications()
            ->whereJsonContains('data->sender_role', 'user')
            ->where('type', '!=', \App\Notifications\SubscriptionActivationNotification::class)
            ->latest()
            ->get();
    } else {
        $notifications = $user->unreadNotifications()->whereJsonContains('data->sender_role', 'admin')->latest()->get();
    }

    $normalNotificationsCount = $notifications->count();

    /*
|--------------------------------------------------------------------------
| Incomplete Visits
|--------------------------------------------------------------------------
*/
    $incompleteVisits = collect();

    if (!in_array('admin', $role)) {
        $incompleteVisits = \App\Models\Visit::with('patient')
            ->where('is_completed', 0)
            ->whereHas('patient', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();
    }

    $incompleteVisitsCount = $incompleteVisits->count();

    /*
|--------------------------------------------------------------------------
| Pending Subscriptions
|--------------------------------------------------------------------------
*/
    $pendingSubscriptions = collect();

    if (in_array('admin', $role)) {
        $pendingSubscriptions = \App\Models\Subscription::with('user')->where('paied', 0)->latest()->get();
    }

    $pendingSubscriptionsCount = $pendingSubscriptions->count();

    /*
|--------------------------------------------------------------------------
| Total Notification Count
|--------------------------------------------------------------------------
*/
    $totalNotificationsCount = $normalNotificationsCount + $incompleteVisitsCount + $pendingSubscriptionsCount;
@endphp


<header id="a8m02w" class="relative z-50 w-full">
    <nav
        class="flex w-full min-h-[64px] items-center justify-between gap-2
                border-b border-gray-200 bg-white px-2 py-2 shadow-sm
                sm:px-4 lg:px-5
                dark:border-gray-700 dark:bg-gray-800">

        {{-- LEFT SIDE --}}
        <div class="flex min-w-0 flex-1 items-center gap-1 sm:gap-3">

            {{-- Sidebar Toggle --}}
            <button type="button" id="toggleSidebar"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg
                       text-gray-600 hover:bg-gray-100
                       focus:outline-none focus:ring-2 focus:ring-sky-500
                       dark:text-gray-300 dark:hover:bg-gray-700"
                aria-label="Toggle sidebar">

                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            {{-- LOGO --}}
            <a href="/" class="flex shrink-0 items-center gap-2 sm:gap-3">

                <img src="{{ asset('images/nutrition_logo.jpg') }}" alt="Nutrition Assist Logo"
                    class="h-9 w-9 rounded-full object-cover
                           sm:h-11 sm:w-11 lg:h-12 lg:w-12">

                <span
                    class=" whitespace-nowrap
                             text-sm font-bold text-green-700
                             md:text-base lg:text-xl">
                    Nutrition Assist
                </span>
            </a>

            {{-- DESKTOP NAVIGATION --}}
           <div class="hidden shrink-0 items-center gap-1 lg:flex xl:gap-2">

                <a href="/"
                    class="rounded-lg px-2 py-2 text-sm font-semibold
                           text-sky-700 hover:bg-sky-50">
                    Home
                </a>

                {{-- Programs --}}
                <div class="dropdown">
                    <button type="button" id="programs-dropdown-button"
                        class="dropdown-toggle rounded-lg border-0 bg-transparent
                               px-2 py-2 text-sm font-semibold text-sky-700
                               hover:bg-sky-50"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Programs
                    </button>

                    <ul class="dropdown-menu shadow-lg" aria-labelledby="programs-dropdown-button">

                        <li><a class="dropdown-item" href="#">Action</a></li>
                        <li><a class="dropdown-item" href="#">Another action</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#">Something else</a></li>
                    </ul>
                </div>

                <a href="{{ route('about') }}"
                    class="rounded-lg px-2 py-2 text-sm font-semibold
                           text-sky-700 hover:bg-sky-50">
                    About
                </a>

                <a href="{{ route('contact.index') }}"
                    class="rounded-lg px-2 py-2 text-sm font-semibold
                           text-sky-700 hover:bg-sky-50">
                    Contact
                </a>

            </div>

        </div>

        {{-- CENTER SEARCH --}}
        <div class="hidden lg:flex flex-1 min-w-[100px] max-w-sm mx-4">

            <form action="" method="GET" class="w-full">
                <div class="relative w-full">

                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..."
                        class="block w-full h-10 rounded-lg border border-gray-300
                       bg-gray-50 pl-11 pr-4 text-sm text-gray-900
                       focus:border-sky-500 focus:ring-2 focus:ring-sky-500
                       dark:border-gray-600 dark:bg-gray-700
                       dark:text-white dark:placeholder-gray-400">

                    <div
                        class="pointer-events-none absolute inset-y-0 left-0
                        z-10 flex w-11 items-center justify-center">

                        <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m21 21-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />

                        </svg>

                    </div>

                </div>
            </form>

        </div>

        {{-- RIGHT SIDE --}}
        <div class="flex shrink-0 items-center gap-1 sm:gap-2">

            {{-- NOTIFICATIONS --}}
            <div class="dropdown">

                <button type="button" id="notification-button"
                    class="relative flex h-10 w-10 items-center justify-center
                           rounded-lg text-gray-600 hover:bg-gray-100
                           focus:outline-none focus:ring-2 focus:ring-sky-500
                           dark:text-gray-300 dark:hover:bg-gray-700"
                    data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">

                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6.002 6.002 0 0 0-4-5.659V5a2 2 0 1 0-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9" />
                    </svg>

                    @if ($totalNotificationsCount > 0)
                        <span
                            class="absolute right-0 top-0 flex min-h-[18px]
                                     min-w-[18px] items-center justify-center
                                     rounded-full bg-red-600 px-1
                                     text-[10px] font-bold text-white">
                            {{ $totalNotificationsCount > 99 ? '99+' : $totalNotificationsCount }}
                        </span>
                    @endif

                </button>

                {{-- Notification Dropdown --}}
                <div id="notification-dropdown" class="dropdown-menu dropdown-menu-end overflow-hidden p-0 shadow-lg"
                    aria-labelledby="notification-button" style="width: min(384px, calc(100vw - 2rem));">

                    {{-- Header --}}
                    <div
                        class="border-b border-gray-200 bg-white px-4 py-3
                               dark:border-gray-600 dark:bg-gray-700">
                        <div class="flex items-center justify-between">

                            <h3 class="m-0 text-sm font-semibold text-gray-900 dark:text-white">
                                Notifications
                            </h3>

                            @if ($totalNotificationsCount > 0)
                                <span
                                    class="rounded-full bg-sky-100 px-2 py-1
                                           text-xs font-medium text-sky-800
                                           dark:bg-sky-900 dark:text-sky-300">
                                    {{ $totalNotificationsCount }}
                                </span>
                            @endif

                        </div>
                    </div>


                    {{-- Notification Content --}}
                    <div class="max-h-[400px] overflow-y-auto bg-white dark:bg-gray-700">

                        {{-- =====================================
                             INCOMPLETE VISITS
                        ====================================== --}}
                        @if ($incompleteVisits->count() > 0)

                            @foreach ($incompleteVisits as $visit)
                                <a href="{{ route('visits.show', $visit->id) }}"
                                    class="block border-b border-gray-100 px-4 py-3
                                           text-decoration-none
                                           hover:bg-gray-50
                                           dark:border-gray-600 dark:hover:bg-gray-600">
                                    <div class="flex gap-3">

                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center
                                                   rounded-full bg-yellow-100 text-yellow-700
                                                   dark:bg-yellow-900 dark:text-yellow-300">
                                            !
                                        </div>

                                        <div class="min-w-0">

                                            <p
                                                class="mb-1 text-sm font-semibold text-gray-900
                                                       dark:text-white">
                                                Incomplete Visit
                                            </p>

                                            <p
                                                class="mb-0 text-xs text-gray-500
                                                       dark:text-gray-400">
                                                {{ $visit->patient->name ?? 'Patient' }}
                                            </p>

                                        </div>

                                    </div>
                                </a>
                            @endforeach

                        @endif


                        {{-- =====================================
                             PENDING SUBSCRIPTIONS
                        ====================================== --}}
                        @if ($pendingSubscriptions->count() > 0)

                            @foreach ($pendingSubscriptions as $subscription)
                                <a href="{{ route('subscriptions.index') }}"
                                    class="block border-b border-gray-100 px-4 py-3
                                           text-decoration-none
                                           hover:bg-gray-50
                                           dark:border-gray-600 dark:hover:bg-gray-600">
                                    <div class="flex gap-3">

                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center
                                                   rounded-full bg-blue-100 text-blue-700
                                                   dark:bg-blue-900 dark:text-blue-300">
                                            $
                                        </div>

                                        <div class="min-w-0">

                                            <p
                                                class="mb-1 text-sm font-semibold text-gray-900
                                                       dark:text-white">
                                                Pending Subscription
                                            </p>

                                            <p
                                                class="mb-0 text-xs text-gray-500
                                                       dark:text-gray-400">
                                                {{ $subscription->user->name ?? 'User' }}
                                            </p>

                                        </div>

                                    </div>
                                </a>
                            @endforeach

                        @endif


                        {{-- =====================================
                             NORMAL LARAVEL NOTIFICATIONS
                        ====================================== --}}
                        @foreach ($notifications as $notification)
                            <a href="{{ $notification->data['url'] ?? '#' }}"
                                class="block border-b border-gray-100 px-4 py-3
                                       text-decoration-none
                                       hover:bg-gray-50
                                       dark:border-gray-600 dark:hover:bg-gray-600">
                                <div class="flex gap-3">

                                    <div
                                        class="flex h-9 w-9 shrink-0 items-center justify-center
                                               rounded-full bg-sky-100 text-sky-700
                                               dark:bg-sky-900 dark:text-sky-300">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">

                                        <p
                                            class="mb-1 text-sm font-semibold text-gray-900
                                                   dark:text-white">
                                            {{ $notification->data['title'] ?? 'Notification' }}
                                        </p>

                                        <p
                                            class="mb-0 text-xs text-gray-500
                                                   dark:text-gray-400">
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>

                                    </div>

                                </div>
                            </a>
                        @endforeach


                        {{-- =====================================
                             EMPTY STATE
                        ====================================== --}}
                        @if ($totalNotificationsCount === 0)
                            <div class="px-6 py-10 text-center">

                                <div
                                    class="mx-auto mb-3 flex h-12 w-12 items-center justify-center
                                           rounded-full bg-gray-100
                                           dark:bg-gray-600">
                                    <svg class="h-6 w-6 text-gray-500 dark:text-gray-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 17h6m-7 4h8M6 8a6 6 0 0 1 12 0c0 7 3 7 3 9H3c0-2 3-2 3-9Z" />
                                    </svg>
                                </div>

                                <p
                                    class="mb-0 text-sm text-gray-500
                                           dark:text-gray-300">
                                    You're all caught up!
                                </p>

                            </div>
                        @endif

                    </div>


                    {{-- Notification Footer --}}
                    @if ($normalNotificationsCount > 0)
                        <div
                            class="border-t border-gray-200 bg-gray-50 p-2
                                   dark:border-gray-600 dark:bg-gray-800">

                            <form method="POST" action="{{ route('notifications.clear') }}">
                                @csrf

                                <button type="submit"
                                    class="w-full rounded-lg px-3 py-2 text-sm font-medium
                                           text-red-600 hover:bg-red-50
                                           dark:text-red-400 dark:hover:bg-gray-700">
                                    Clear notifications
                                </button>
                            </form>

                        </div>
                    @endif

                </div>

            </div>

            {{-- USER MENU --}}
            <div class="dropdown">

                <button type="button" id="user-menu-button"
                    class="flex h-10 w-10 items-center justify-center
                           rounded-full bg-gray-800
                           focus:outline-none focus:ring-2
                           focus:ring-sky-500"
                    data-bs-toggle="dropdown" aria-expanded="false">

                    @if ($user->clinic_logo_path ?? false)
                        <img src="{{ Storage::url($user->clinic_logo_path) }}" alt="{{ $user->name }}"
                            class="h-10 w-10 rounded-full object-cover">
                    @else
                        <div
                            class="flex h-10 w-10 items-center
                                    justify-center rounded-full
                                    bg-sky-600 font-semibold text-white">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                </button>

                  <div id="user-dropdown" class="dropdown-menu dropdown-menu-end w-56 overflow-hidden p-0 shadow-lg"
                    aria-labelledby="user-menu-button">

                    {{-- User Information --}}
                    <div
                        class="border-b border-gray-100 px-4 py-3
                               dark:border-gray-600">

                        <p
                            class="mb-1 text-sm font-semibold text-gray-900
                                   dark:text-white">
                            {{ $user->name }}
                        </p>

                        <p
                            class="mb-0 truncate text-xs text-gray-500
                                   dark:text-gray-400">
                            {{ $user->email }}
                        </p>

                    </div>


                    {{-- Profile --}}
                    <a href="{{ route('profile.edit') }}" class="dropdown-item flex items-center gap-2">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4 21a8 8 0 0 1 16 0" />
                        </svg>

                        Profile
                    </a>


                    {{-- Subscription --}}

                    @if (!in_array('admin', $role))
                        <a href="{{ route('subscriptions.show', auth()->user()->id) }}"
                            class="dropdown-item flex items-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h2m4 0h4M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" />
                            </svg>

                            Subscriptions
                        </a>
                    @endif


                    <hr class="dropdown-divider my-0">


                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="dropdown-item flex w-full items-center gap-2 text-red-600
                                   dark:text-red-400">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12H3m0 0 4-4m-4 4 4 4m5-9V5a2 2 0 0 1 2-2h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5a2 2 0 0 1-2-2v-2" />
                            </svg>

                            Logout

                        </button>
                    </form>

                </div>

            </div>

        </div>

    </nav>

    {{-- MOBILE / TABLET NAVIGATION --}}
    <div
        class="border-b border-gray-200 bg-gray-50 px-2 py-2
                dark:border-gray-700 dark:bg-gray-800 lg:hidden">

        <div class="flex items-center justify-around gap-1">

            <a href="/"
                class="rounded-lg px-2 py-2 text-xs font-semibold
                       text-sky-700 hover:bg-sky-100 sm:text-sm">
                Home
            </a>

            <div class="dropdown">
                <button type="button"
                    class="dropdown-toggle rounded-lg px-2 py-2
                           text-xs font-semibold text-sky-700
                           sm:text-sm"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Programs
                </button>

                <ul class="dropdown-menu shadow-lg">
                    <li><a class="dropdown-item" href="#">Action</a></li>
                    <li><a class="dropdown-item" href="#">Another action</a></li>
                    <li><a class="dropdown-item" href="#">Something else</a></li>
                </ul>
            </div>

            <a href="{{ route('about') }}"
                class="rounded-lg px-2 py-2 text-xs font-semibold
                       text-sky-700 hover:bg-sky-100 sm:text-sm">
                About
            </a>

            <a href="{{ route('contact.index') }}"
                class="rounded-lg px-2 py-2 text-xs font-semibold
                       text-sky-700 hover:bg-sky-100 sm:text-sm">
                Contact
            </a>

        </div>

    </div>

</header>


{{-- Sidebar --}}
@include($aside)

{{-- =========================================================
     JAVASCRIPT
     Bootstrap handles ALL dropdowns.
     Only sidebar functionality remains here.
========================================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | Sidebar Toggle
        |--------------------------------------------------------------------------
        */
        const toggleSidebar = document.getElementById('toggleSidebar');
        const aside = document.getElementById('main-sidebar');


        toggleSidebar.addEventListener('click', function() {

            aside.classList.toggle('hidden');
        });

    });
</script>
