<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <title>@yield('title', 'Nutrition Assist')</title>

      <link rel="icon" type="image" href="{{ asset('images/favicon.ico') }}">
      <link rel="stylesheet" href="{{ asset('fonts/Amiri-Regular.ttf') }}">

      <!-- Toastr -->
      <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

      <!-- Tailwind CSS -->
      <script src="https://cdn.tailwindcss.com"></script>

      <!-- Flowbite CSS -->
      <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css"
            rel="stylesheet">

      <!-- Alpine.js -->
      <script defer
            src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

      <!-- Font Awesome 6 -->
      <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

      <!-- Bootstrap 5 ONLY -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet">

      <meta name="csrf-token" content="{{ csrf_token() }}">

      @vite([
      app()->getLocale() === 'ar'
      ? 'resources/css/app-rtl.css'
      : 'resources/css/app.css',

      ])
      <style>
            #whoGrowthCharts.collapse.show {
                  visibility: visible !important;
            }
      </style>
</head>