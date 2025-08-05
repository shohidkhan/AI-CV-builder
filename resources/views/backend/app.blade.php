<!DOCTYPE html>
<html>

<head>
    <meta content="text/html; charset=UTF-8" http-equiv="Content-Type">
    <meta content="IE=edge" http-equiv="X-UA-Compatible">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ asset($systemSetting->favicon ?? 'backend/assets/images/logo/favicon.png') }}" rel="icon"
        type="image/x-icon">
    <link href="{{ asset($systemSetting->favicon ?? 'backend/assets/images/logo/favicon.png') }}" rel="shortcut icon"
        type="image/x-icon">
    <title>@yield('title')</title>
    @include('backend.partials.style')
</head>

<body>
    <div class="app-wrapper">

        {{-- <div class="loader-wrapper">
            <div class="loader_16"></div>
        </div> --}}

        <!-- Menu Navigation starts -->
        @include('backend.partials.sidebar')
        <!-- Menu Navigation ends -->

        <div class="app-content">
            <div class="">

                <!-- Header Section starts -->
                @include('backend.partials.header')
                <!-- Header Section ends -->

                <!-- Body main section starts -->
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </div>
        <!-- Body main section ends -->


        <!-- tap on top -->
        <div class="go-top">
            <span class="progress-value">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-up mt-1 ms-1">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M6 15l6 -6l6 6" />
                </svg>
            </span>
        </div>

        <!-- Footer Section starts-->
        @include('backend.partials.footer')
        <!-- Footer Section ends-->
    </div>

    @include('backend.partials.script')
</body>

</html>
