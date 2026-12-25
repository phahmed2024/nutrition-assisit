<html class="{{ session('theme') === 'dark' ? 'dark' : '' }}">

@php
    $role = auth()->user()->role;

    $aside = $role === 'admin' ? 'aside.admin' : 'aside.user';

    $user = auth()->user();
@endphp

@include('components.head')


<body class="w-full h-screen flex flex-col m-0">

    <style>
        :root {
            --background: {
                    {
                    $user->page_bkg_clr ?? 'rgb(35, 32, 175)'
                }
            }

            ;

            --background-2: {
                    {
                    $user->card_bkg_clr ?? 'rgb(255, 255, 255)'
                }
            }

            ;

            --background-3: {
                    {
                    $user->hdr_bkg_clr ?? 'rgb(121, 25, 25)'
                }
            }

            ;

            --background-4: {
                    {
                    $user->footer_bkg_clr ?? 'rgb(0, 0, 0)'
                }
            }

            ;

            --text-1: {
                    {
                    $user->text_clr ?? 'oklch(60.214% 0.23833 28.445)'
                }
            }

            ;

            --text-2: {
                    {
                    $user->hdr_text_clr ?? 'oklch(0.556 0 0)'
                }
            }

            ;

            --text-3: {
                    {
                    $user->footer_text_clr ?? 'oklch(0.922 0 0)'
                }
            }

            ;
        }
    </style>



    @if (env('APP_ENV') === 'local')
        @include('components.local-notification')
    @endif
    {{-- Success Session --}}
    @include('components.sessions.success')

    <title>@yield('title', 'Nutrition Assist')</title>
    <div class="relative">
        @include('components.header')
        @include($aside)
    </div>
    <main class="flex-1  overflow-hidden  dark:bg-gray-900">
        {{-- <div
            class="absolute inset-0 z-0 bg-[url('/images/logo.png')] bg-no-repeat bg-cover bg-center opacity-40
                    dark:bg-[url('/images/logo-dark.png')] dark:opacity-60">
        </div> --}}

        <div class=" z-40 p-1 max-w-screen h-full overflow-y-auto justify-center items-center ">
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>


    @include('components.footer')
    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

    <!-- Bootstrap 5 JS - ONLY THIS BOOTSTRAP VERSION -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @yield('scripts')
</body>

</html>
