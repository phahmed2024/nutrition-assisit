settings
@php
    use App\Models\WeekDay;
   $settings = [];
    if (Storage::exists('settings.json')) {
       $settings = json_decode(Storage::get('settings.json'), true);
      $days_reserv_shows = $settings['days_reserv_shows'] ?? 1;
       $day_off = $settings['day_off'] ?? 'TUESDAY';
       $links = is_array($settings['links'])
           ? $settings['links']
           : preg_split('/\r\n|\r|\n/', $settings['links'] ?? '');
  } else {
        'error';
    }
   $dayOffId = WeekDay::where('day_name', strtoupper($day_off))->value('id');
@endphp

<!--@include('components.head')-->
<!--<main class="flex justify-center   ">-->


<!--    <div-->
<!--        class="flex flex-col  max-h-screen overflow-auto gap-2 justify-between items-start max-w-sm border-2 border-slate-400 p-3 rounded-lg-->
<!--    bg-white shadow-md dark:bg-slate-800 dark:border-yellow-600">-->
<!--        @include('components.sessions.success')-->

<!--        <div class="relative flex flex-col gap-3 justify-around w-full h-screen p-2">-->
<!--            <a href="{{ route('weekDaySessions.index') }}"-->
<!--                class="absolute top-2 right-2 bg-red-500 text-white-->
<!--                rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600">-->
<!--                X-->
<!--            </a>-->
<!--            <h1 class="text-3xl text-center font-bold  border-b border-black w-full py-2">Settings</h1>-->


<!--            <form method="POST" action="{{ route('weekDaySessions.updateDaysReservShows') }}"-->
<!--                class="p-2 flex flex-col flex-1 items-center justify-center gap-1 border-2 border-red-200 rounded-lg w-full">-->
<!--                @csrf-->
<!--                <label class="text-s">Current No. of Days for Reservations </label>-->
<!--                <input type="number" name="days_reserv_shows" value="{{ $days_reserv_shows }}" min="1"-->
<!--                    max="7" class="inline-block px-2 py-1 border border-gray-300 rounded text-xs-->
<!--         w-14 "-->
<!--                    style="color: black; accent-color: black;">-->
<!--                <x-button type="submit" size="sm" variant="success" text="Change" id="new"-->
<!--                    class="border border-1"></x-button>-->
<!--            </form>-->

<!--            <form method="POST" action="{{ route('settings.updatelinks') }}"-->
<!--                class="p-2 flex flex-col flex-1 items-center justify-center gap-1 border-2 border-red-200 rounded-lg w-full">-->
<!--                @csrf-->
<!--                <label class="text-s">Current Links </label>-->
<!--                <p class="text-red-700 font-bold text-sm">ADD EACH IN ONE SEPERATE ROW FULL URL</p>-->
<!--                <textarea name="links" class="px-2 py-1 border border-gray-300 rounded text-xs"-->
<!--                    style="color: black; accent-color: black;">{{ implode("\n", $links ?? []) }}</textarea>-->
<!--                <x-button type="submit" size="sm" variant="success" text="Change" id="new"-->
<!--                    class="border border-1"></x-button>-->
<!--            </form>-->

<!--            @php-->
<!--                $days = WeekDay::pluck('day_name')->unique();-->
<!--                // Define the desired order-->
<!--                $order = ['SATURDAY', 'SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY'];-->
<!--                // Sort the collection by the index in $order-->
<!--                $days = $days-->
<!--                    ->sortBy(function ($day) use ($order) {-->
<!--                        return array_search(strtoupper($day), $order);-->
<!--                    })-->
<!--                    ->values();-->
<!--            @endphp-->

<!--            <form method="POST" action="{{ route('weekDaySessions.updateDay_off') }}"-->
<!--                class="contents ">-->
<!--                @csrf-->

<!--                <div class="flex flex-col flex-1 w-full gap-1 p-2 items-center justify-center sm:flex-row border-2 border-red-200 rounded-lg">-->
<!--                    <label >Day off: </label>-->
<!--                    <select name="day_off" class="border border-gray-300 rounded text-xs p-1 max-w-28"-->
<!--                        value={{ $day_off }}>-->
<!--                        <option value="none">No DayOff</option>-->
<!--                        @foreach ($days as $day)-->
<!--                            <option value={{ $day }} @if ($day === $day_off) selected @endif>-->
<!--                                {{ $day }}</option>-->
<!--                        @endforeach-->

<!--                    </select>-->
<!--                    <x-button type="submit" size="sm" variant="success" text="Change" id="new"-->
<!--                        class="border border-1 max-w-20"></x-button>-->
<!--                </div>-->

<!--            </form>-->



<!--            <form method="POST" action="{{ route('settings.update') }}"-->
<!--                class="p-2 flex flex-col flex-1 items-center justify-center gap-1 border-2 border-red-200 rounded lg">-->
<!--                @csrf-->

<!--                <div>-->
<!--                    <label for="MAIL_USERNAME">current MAIL_USERNAME</label>-->
<!--                    <input type="email" name="MAIL_USERNAME" value="{{ $current_MAIL_USERNAME }}"-->
<!--                        class=" px-2 py-1 border border-gray-300 rounded text-xs "-->
<!--                        style="color: black; accent-color: black;">-->
<!--                </div>-->
<!--                <div> <label for="MAIL_PASSWORD">current MAIL_PASSWORD</label>-->
<!--                    <input type="password" name="MAIL_PASSWORD" value="{{ $current_MAIL_PASSWORD }}"-->
<!--                        class=" px-2 py-1 border border-gray-300 rounded text-xs "-->
<!--                        style="color: black; accent-color: black;">-->
<!--                </div>-->

<!--                <x-button type="submit" size="sm" variant="success" text="Change" id="new"-->
<!--                    class="border border-1"></x-button>-->
<!--            </form>-->

<!--            <ul class="flex justify-between border-2 border-red-200 rounded lg ">-->
<!--                <li>-->
<!--                    <a href="{{ route('slides.index') }}"-->
<!--                        class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">-->


<!--                        <span class="ml-3">Home Slides</span>-->
<!--                    </a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="{{ route('founds.index') }}"-->
<!--                        class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">-->


<!--                        <span class="ml-3">Lost & Founds</span>-->
<!--                    </a>-->
<!--                </li>-->
<!--            </ul>-->
<!--        </div>-->




<!--    </div>-->

<!--</main>-->
