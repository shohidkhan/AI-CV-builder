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
                                        <label for="mail_mailer" class="form-label fw-bold">MAIL MAILER</label>
                                        <input type="text" id="mail_mailer" class="form-control" wire:model="mail_mailer"
                                            placeholder="Enter your title here">
                                        @if ($errors->has('mail_mailer'))
                                        <div style="color: red">{{ $errors->first('mail_mailer') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="mail_host" class="form-label fw-bold">MAIL HOST</label>
                                        <input type="text" id="mail_host" class="form-control" wire:model="mail_host"
                                            placeholder="Enter your email here" rows="5">
                                        @if ($errors->has('mail_host'))
                                        <div style="color: red">{{ $errors->first('mail_host') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="mail_port" class="form-label fw-bold">MAIL PORT</label>
                                        <input type="text" id="email" class="form-control" wire:model="mail_port"
                                            placeholder="Enter your System name here" rows="5">
                                        @if ($errors->has('mail_port'))
                                        <div style="color: red">{{ $errors->first('mail_port') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="mail_username" class="form-label fw-bold">MAIL USERNAME</label>
                                        <input type="text" id="email" class="form-control" wire:model="mail_username"
                                            placeholder="Enter your copy right text here" rows="5">
                                        @if ($errors->has('mail_username'))
                                        <div style="color: red">{{ $errors->first('mail_username') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="mail_password" class="form-label fw-bold">MAIL PASSWORD</label>
                                        <input type="text" id="email" class="form-control" wire:model="mail_password"
                                            placeholder="Enter your copy right text here" rows="5">
                                        @if ($errors->has('mail_password'))
                                        <div style="color: red">{{ $errors->first('mail_password') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="mail_encryption" class="form-label fw-bold">MAIL ENCRYPTION</label>
                                        <input type="text" id="email" class="form-control" wire:model="mail_encryption"
                                            placeholder="Enter your copy right text here" rows="5">
                                        @if ($errors->has('mail_encryption'))
                                        <div style="color: red">{{ $errors->first('mail_encryption') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="mail_from_address" class="form-label fw-bold">MAIL FROM ADDRESS</label>
                                        <input type="text" id="email" class="form-control" wire:model="mail_from_address"
                                            placeholder="Enter your copy right text here" rows="5">
                                        @if ($errors->has('mail_from_address'))
                                        <div style="color: red">{{ $errors->first('mail_from_address') }}</div>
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
    </main>
</div>
