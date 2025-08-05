<div class="form-container">

    <!-- Session Status -->
    @if ($errors->has('email'))
    <div class="alert text-center" style="background: red; color: white;">
        {{ $errors->first('email') }}
    </div>
    @endif


    <form wire:submit.prevent="login" class="app-form rounded-control">
        <div class="row">
            <div class="col-12">
                <div class="mb-5 text-center text-lg-start">
                    <h2 class="text-primary-dark f-w-600">Welcome to Admin Dashboard</h2>
                    <p>Use your login credentials to access the dashboard</p>
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" class="form-control" placeholder="Enter Your Email"
                        wire:model.defer="email" required autofocus autocomplete="email">
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" class="form-control" placeholder="Enter Your Password"
                        wire:model.defer="password" required autocomplete="current-password">
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <button type="submit" class="btn btn-light-primary w-100 ">
                        Login
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>