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
                           {{-- {{ dd($action)}} --}}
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
                        @if ($action !== 'view')
                        <form wire:submit='save()' method="POST" class="form-horizontal" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="template_name" class="form-label fw-bold">Template Name</label>
                                        <input type="text" id="page_title" class="form-control"
                                            wire:model="template_name" placeholder="Enter your template name here"
                                            rows="5">
                                        @if ($errors->has('template_name'))
                                        <div style="color: red">{{ $errors->first('template_name') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-bold">Sub Name</label>
                                        <div>
                                            <input type="text" id="title" class="form-control"
                                                wire:model="title" placeholder="Enter your sub name here"
                                                rows="5">
                                        </div>
                                        @if ($errors->has('title'))
                                        <div style="color: red">{{ $errors->first('title') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="template_thumbnail_image" class="form-label fw-bold">Thumbnail Image</label>
                                        <div>
                                            <input type="file" id="template_thumbnail_image" class="form-control"
                                                wire:model="template_thumbnail_image" placeholder="Enter your sub name here"
                                                rows="5">
                                        </div>
                                        @if ($errors->has('template_thumbnail_image'))
                                        <div style="color: red">{{ $errors->first('template_thumbnail_image') }}</div>
                                        @endif


                                        <div wire:loading="" wire:target="template_thumbnail_image" class="text-green-500">
                                            Uploading Image...
                                        </div>
                                        @if ($template_thumbnail_image)
                                        <div>
                                            <img width="100" class="mt-1" src="{{ $template_thumbnail_image->temporaryUrl() }}" alt="">
                                        </div>
                                        @else
                                        <div>

                                            <img width="100" class="mt-1" src="{{ asset($old_thumbnail_image) }}" alt="">
                                        </div>
                                        @endif
                                        @if ($errors->has('template_thumbnail_image'))
                                        <div class="text-red-500">{{ $errors->first('template_thumbnail_image') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="template_full_image" class="form-label fw-bold">Full Image</label>
                                        <div>
                                            <input type="file" id="template_full_image" class="form-control"
                                                wire:model="template_full_image" placeholder="Enter your sub name here"
                                                rows="5">
                                        </div>
                                        @if ($errors->has('template_full_image'))
                                        <div style="color: red">{{ $errors->first('template_full_image') }}</div>
                                        @endif


                                        <div wire:loading="" wire:target="template_thumbnail_image" class="text-green-500">
                                            Uploading Image...
                                        </div>
                                        @if ($template_full_image)
                                        <div>
                                            <img width="100" class="mt-1" src="{{ $template_full_image->temporaryUrl() }}" alt="">
                                        </div>
                                        @else
                                        <div>

                                            <img width="100" class="mt-1" src="{{ asset($old_full_image) }}" alt="">
                                        </div>
                                        @endif
                                        @if ($errors->has('template_full_image'))
                                        <div class="text-red-500">{{ $errors->first('template_full_image') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="html_structure" class="form-label fw-bold">HTML Structure</label>
                                        <div>
                                            <textarea type="file" id="html_structure" class="form-control"
                                                wire:model="html_structure" placeholder="Enter your sub name here"
                                                rows="5"></textarea>
                                        </div>
                                        @if ($errors->has('html_structure'))
                                        <div style="color: red">{{ $errors->first('html_structure') }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-start">
                                    <button class="btn btn-primary" type="submit">Save</button>
                                </div>
                            </div>
                        </form>
                        @else
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    {{ $page_title }}
                                    <hr>
                                    <p>{!! $page_content !!}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@push('script')
<script>
    $('#page_content').trumbowyg()
</script>
@endpush

