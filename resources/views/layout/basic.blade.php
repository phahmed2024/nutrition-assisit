<!DOCTYPE html>
<html class="min-h-screen">


@include('components.head')


<body class="min-h-screen flex flex-col ">
    {{-- header --}}


    <main class="flex-1 overflow-hidden  dark:bg-gray-800 ">

        <div class=" z-40 p-1 max-w-screen h-full overflow-y-auto justify-center items-center ">
            @yield('content')
        </div>
    </main>

    @include('components.footer')
   <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

    <!-- Bootstrap 5 JS - ONLY THIS BOOTSTRAP VERSION -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</body>

</html>
