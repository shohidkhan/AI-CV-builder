<div>
    @section('title', $primaryName ?? 'Admin Dashboard')
    <main>
        <div class="container-fluid mt-3">
            <div class="row m-1 ms-0">
                <div class="col-12 ps-0">
                    <h4 class="main-title">@yield('title')</h4>
                    <ul class="app-line-breadcrumbs mb-2">
                        <li class="">
                            <a class="f-s-14 f-w-500" href="{{ route('admin.dashboard') }}">
                                <span>
                                    Dashboard
                                </span>
                            </a>
                        </li>
                        <li class="">
                            <a class="f-s-14 f-w-500">
                                <span>
                                    CMS
                                </span>
                            </a>
                        </li>
                        <li class="active">
                            <a class="f-s-14 f-w-500">@yield('title')</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="bg-white p-3">
                <div class="row">
                    <div class="col-12">
                        <div>
                            <h4 class="main-title mb-3">
                                @if ($action == 'create')
                                Create {{ $primaryName ?? "Admin Dashboard" }}
                                @elseif($action == 'edit')
                                Edit {{ $primaryName ?? "Admin Dashboard" }}
                                @else
                                View {{ $primaryName ?? "Admin Dashboard" }}
                                @endif
                            </h4>
                        </div>
                        <form wire:submit='save()' method="POST" class="form-horizontal" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-bold">Name</label>
                                        <input type="text" id="name" class="form-control" wire:model="name"
                                            placeholder="Enter your name here">
                                        @if ($errors->has('name'))
                                        <div style="color: red">{{ $errors->first('name') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-bold">Email</label>
                                        <input type="text" id="email" class="form-control" wire:model="email"
                                            placeholder="Enter your email here" rows="5">
                                        @if ($errors->has('email'))
                                        <div style="color: red">{{ $errors->first('email') }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="avatar" class="form-label fw-bold">Profile Picture</label>
                                        <input type="file" id="avatar" class="form-control" wire:model="avatar"
                                            accept="image/*">
                                        <div wire:loading="" wire:target="avatar" class="text-green-500">
                                            Uploading Image...
                                        </div>
                                        @if ($avatar)
                                        <div>
                                            <img width="100" class="mt-1" src="{{ $avatar->temporaryUrl() }}" alt="">
                                        </div>
                                        @else
                                        <div>
                                            <img width="100" class="mt-1" src="{{ asset($oldAvatar) }}" alt="">
                                        </div>
                                        @endif
                                        @if ($errors->has('avatar'))
                                        <div class="text-red-500">{{ $errors->first('avatar') }}</div>
                                        @endif
                                    </div>

                                </div>
                                <div class="text-start">
                                    <button class="btn btn-primary" type="submit" wire:loading.remove>Save</button>
                                    <button class="btn btn-primary" type="button" wire:loading>Loading...</button>
                                </div>
                        </form>
                    </div>

                </div>
            </div>



        </div>
       <div class="bg-white p-3 mt-4">
                <div class="row">
                    <div class="col-12">
                        <div>
                            <h4 class="main-title mb-3">

                                Update Password

                            </h4>
                        </div>
                        <form wire:submit='updatePassword()' method="POST" class="form-horizontal" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="old_password" class="form-label fw-bold">Current Password</label>
                                        <input type="password" id="old_password" class="form-control" wire:model="old_password"
                                            placeholder="Enter your current password here">
                                        @if ($errors->has('old_password'))
                                        <div style="color: red">{{ $errors->first('old_password') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-bold">New Password</label>
                                        <input type="password" id="password" class="form-control" wire:model="password"
                                            placeholder="Enter your new password here">
                                        @if ($errors->has('password'))
                                        <div style="color: red">{{ $errors->first('password') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label fw-bold">Confirm Password</label>
                                        <input type="password" id="password_confirmation" class="form-control" wire:model="password_confirmation"
                                            placeholder="Enter your confirm password here">
                                        @if ($errors->has('password_confirmation'))
                                            <div style="color: red">{{ $errors->first('password_confirmation') }}</div>
                                        @endif
                                    </div>
                                </div>


                                <div class="text-start">
                                    <button class="btn btn-primary" type="submit" wire:loading.remove>Update</button>
                                    <button class="btn btn-primary" type="button" wire:loading>Loading...</button>
                                </div>
                        </form>
                    </div>

                </div>
            </div>
    </main>
</div>
