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
                                        <label for="title" class="form-label fw-bold">Title</label>
                                        <input type="text" id="title" class="form-control" wire:model="title"
                                            placeholder="Enter your title here">
                                        @if ($errors->has('title'))
                                        <div style="color: red">{{ $errors->first('title') }}</div>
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
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="system_name" class="form-label fw-bold">System Name</label>
                                        <input type="text" id="email" class="form-control" wire:model="system_name"
                                            placeholder="Enter your System name here" rows="5">
                                        @if ($errors->has('system_name'))
                                        <div style="color: red">{{ $errors->first('system_name') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="copyright_text" class="form-label fw-bold">Copy Right</label>
                                        <input type="text" id="email" class="form-control" wire:model="copyright_text"
                                            placeholder="Enter your copy right text here" rows="5">
                                        @if ($errors->has('copyright_text'))
                                        <div style="color: red">{{ $errors->first('copyright_text') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="logo" class="form-label fw-bold">Logo</label>
                                        <input type="file" id="logo" class="form-control" wire:model="logo"
                                            accept="image/*">
                                        <div wire:loading="" wire:target="logo" class="text-green-500">
                                            Uploading Image...
                                        </div>
                                        @if ($logo)
                                        <div>
                                            <img width="100" class="mt-1" src="{{ $logo->temporaryUrl() }}" alt="">
                                        </div>
                                        @else
                                        <div>
                                            <img width="100" class="mt-1" src="{{ asset($oldLogo) }}" alt="">
                                        </div>
                                        @endif
                                        @if ($errors->has('logo'))
                                        <div class="text-red-500">{{ $errors->first('logo') }}</div>
                                        @endif
                                    </div>

                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="favicon" class="form-label fw-bold">Favicon</label>
                                        <input type="file" id="favicon" class="form-control" wire:model="favicon"
                                            accept="image/*">
                                        <div wire:loading="" wire:target="favicon" class="text-green-500">
                                            Uploading Image...
                                        </div>
                                        @if ($favicon)
                                        <div>
                                            <img width="100" class="mt-1" src="{{ $favicon->temporaryUrl() }}" alt="">
                                        </div>
                                        @else
                                        <div>
                                            <img width="100" class="mt-1" src="{{ asset($oldFavicon) }}" alt="">
                                        </div>
                                        @endif
                                        @if ($errors->has('favicon'))
                                        <div class="text-red-500">{{ $errors->first('favicon') }}</div>
                                        @endif
                                    </div>

                                </div>
                                 <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="description" class="form-label fw-bold">Description</label>
                                        <textarea type="text" id="description" class="form-control" wire:model="description"
                                            placeholder="Enter your copy right text here" rows="5"></textarea>
                                        @if ($errors->has('description'))
                                        <div style="color: red">{{ $errors->first('description') }}</div>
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
