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
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-bold">Title</label>
                                        <input type="text" id="title" class="form-control" wire:model="title"
                                            placeholder="Enter your title here">
                                        @if ($errors->has('title'))
                                        <div style="color: red">{{ $errors->first('title') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="subtitle" class="form-label fw-bold">Sub Title</label>
                                        <input type="text" id="subtitle" class="form-control" wire:model="subtitle"
                                            placeholder="Enter your subtitle here" rows="5">
                                        @if ($errors->has('subtitle'))
                                        <div style="color: red">{{ $errors->first('subtitle') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="button_text" class="form-label fw-bold">Button Text</label>
                                        <input type="text" id="button_text" class="form-control"
                                            wire:model="button_text" placeholder="Enter your button text here" rows="5">
                                        @if ($errors->has('button_text'))
                                        <div style="color: red">{{ $errors->first('button_text') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="button_link" class="form-label fw-bold">Button Link</label>
                                        <input type="text" id="button_link" class="form-control"
                                            wire:model="button_link" placeholder="Enter your button link here" rows="5">
                                        @if ($errors->has('button_link'))
                                        <div style="color: red">{{ $errors->first('button_link') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="image" class="form-label fw-bold">Image</label>
                                        <input type="file" id="image" class="form-control" wire:model="image"
                                            accept="image/*">
                                        <div wire:loading="" wire:target="image" class="text-green-500">
                                            Uploading Image...
                                        </div>
                                        @if ($image)
                                        <div>
                                            <img width="100" class="mt-1" src="{{ $image->temporaryUrl() }}" alt="">
                                        </div>
                                        @else
                                        <div>
                                            <img width="100" class="mt-1" src="{{ asset($oldImage) }}" alt="">
                                        </div>
                                        @endif
                                        @if ($errors->has('image'))
                                        <div class="text-red-500">{{ $errors->first('image') }}</div>
                                        @endif
                                    </div>

                                    <div class="text-start">
                                        <button class="btn btn-primary" type="submit" wire:loading.remove>Save</button>
                                        <button class="btn btn-primary" type="button" wire:loading>Loading...</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
