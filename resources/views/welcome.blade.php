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
    <title>Admin Login</title>
    @include('backend.partials.style')
</head>

<body class="sign-in-bg">
    <div class="app-wrapper d-block">
        <div class="main-container">
            <!-- Reset Your Password start -->
            <div class="container">
                <div class="row sign-in-content-bg">
                    <div class="col-lg-6 image-contentbox d-none d-lg-block">
                        <div class="form-container">
                            <div class="signup-content mt-4">
                                <span>
                                    <img alt="Logo" class="img-fluid "
                                        src="{{ asset($systemSetting->logo ?? 'backend/assets/images/logo/1.png') }}"
                                        style="max-width: 120px;">
                                </span>
                            </div>

                            <div class="signup-bg-img">
                                <img alt="" class="img-fluid" src="{{ asset('backend/assets/images/login/03.png') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 form-contentbox">
                        @livewire('auth.login')
                    </div>
                </div>
            </div>
            <!-- Reset Your Password end -->
        </div>
    </div>
    @livewireScripts
</body>

</html>
