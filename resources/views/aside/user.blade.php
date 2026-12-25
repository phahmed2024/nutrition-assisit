{{-- user aside --}}
<aside id="main-sidebar"
    class="hidden absolute top-18 left-0 w-64 border rounded-lg bg-white shadow-md z-[100] dark:bg-gray-800">
    <div class="p-4 border-b">
        <h1 class="text-xl font-bold text-gray-800 flex items-center">
            <i class="fa fa-cutlery mr-2 text-green-500"></i>
           
            {{ Str::headline(config('app.name', 'Laravel')) }}

        </h1>
    </div>
    <div class="px-2">
        <ul class="space-y-2">

            <li>
                <a href={{ route('subscriptions.show', Auth::user()->id) }}
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                    <i class="fas fa-shopping-cart text-green-700 w-5"></i>
                    <span class="ml-3">Subscriptions</span>
                </a>
            </li>
            <li>
                <a href={{ route('patients.index') }}
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                    <i class="fa fa-child text-green-700 w-5" style="font-size:24px"></i>
                    <span class="ml-3">My Patients</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dashboard.index') }}"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                    <i class="fas fa-home text-green-700 w-5"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>
         
            <li>
                <a href={{ route('visits.index') }}
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                    <i class="fas fa-bullhorn text-green-700 w-5"></i>
                    <span class="ml-3">Visits</span>
                </a>
            </li>
            <li>
                <a href={{ route('forms.index') }}
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                    <i class="fas fa-bullhorn text-green-700 w-5"></i>
                    <span class="ml-3">Patients Forms</span>
                </a>
            </li>
        </ul>
    </div>
</aside>