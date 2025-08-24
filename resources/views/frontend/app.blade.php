<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MR-X</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/frontend/imgs/favicon.ico') }}" />
    <!-- Custom Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Bootstrap -->
    <link href="{{ asset('assets/frontend/css/bootstrap.min.css') }}" rel="stylesheet" />
    {{--  Toastify --}}
    <link href="{{ asset('assets/frontend/css/toastify.min.css') }}" rel="stylesheet" />
    {{--  Axios  --}}
    <script src="{{ asset('assets/frontend/js/axios.min.js') }}"></script>
    {{--  Custom CSS --}}
    <link href="{{ asset('assets/frontend/css/styles.css') }}" rel="stylesheet" />
</head>

<body class="d-flex flex-column h-100">
    <main class="flex-shrink-0">
        <!-- Navigation-->
        @include('frontend.components.loader')
        @include('frontend.components.navbar')

        <!-- Page content-->
        <div class="" id="content-div">
            @yield('content')
        </div>

    </main>

    <!-- Footer-->
    @include('frontend.components.footer')

    
    <!-- Bootstrap core JS-->
    <script src="{{ asset('assets/frontend/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Toastify JS -->
    <script src="{{ asset('assets/frontend/js/toastify-js.js') }}"></script>
    <!-- Custom JS-->
    <script src="{{ asset('assets/frontend/js/scripts.js') }}"></script>
    @stack('scripts')
</body>

</html>
