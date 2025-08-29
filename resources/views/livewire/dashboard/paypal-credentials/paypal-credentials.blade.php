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
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="paypal_client_id" class="form-label fw-bold">PAYPAL CLIENT ID</label>
                                        <input type="text" id="paypal_client_id" class="form-control" wire:model="paypal_client_id"
                                            placeholder="Enter your title here">
                                        @if ($errors->has('paypal_client_id'))
                                        <div style="color: red">{{ $errors->first('paypal_client_id') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="paypal_secret_key" class="form-label fw-bold">PAYPAL SECRET KEY</label>
                                        <input type="text" id="paypal_secret_key" class="form-control" wire:model="paypal_secret_key"
                                            placeholder="Enter your email here" rows="5">
                                        @if ($errors->has('paypal_secret_key'))
                                        <div style="color: red">{{ $errors->first('paypal_secret_key') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="paypal_mode" class="form-label fw-bold">PAYPAL MODE</label>
                                        <input type="text" id="paypal_mode" class="form-control" wire:model="paypal_mode"
                                            placeholder="Enter your email here" rows="5">
                                        @if ($errors->has('paypal_mode'))
                                        <div style="color: red">{{ $errors->first('paypal_mode') }}</div>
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
