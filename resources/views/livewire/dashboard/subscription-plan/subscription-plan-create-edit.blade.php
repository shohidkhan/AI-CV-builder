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
            <div class=" p-3">
                <form wire:submit='save()' method="POST" class="form-horizontal" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-7 bg-white p-3">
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
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label fw-bold">Plan Name</label>
                                            <input type="text" id="page_title" class="form-control"
                                                wire:model="name" placeholder="Enter your template name here"
                                                rows="5">
                                            @if ($errors->has('name'))
                                            <div style="color: red">{{ $errors->first('name') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="price" class="form-label fw-bold">Plan Price</label>
                                            <input type="text" id="page_title" class="form-control"
                                                wire:model="price" placeholder="Enter your price"
                                                rows="5">
                                            @if ($errors->has('price'))
                                            <div style="color: red">{{ $errors->first('price') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="interval" class="form-label fw-bold">Plan Interval</label>
                                            <select type="text" id="page_title" class="form-control"
                                                wire:model="interval"
                                                rows="5">
                                                <option value="">Select Interval</option>
                                                <option value="monthly">Monthly</option>
                                                <option value="yearly">Yearly</option>
                                            </select>
                                            @if ($errors->has('interval'))
                                            <div style="color: red">{{ $errors->first('interval') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="type" class="form-label fw-bold">Plan type</label>
                                            <select type="text" id="page_title" class="form-control"
                                                wire:model="type"
                                                rows="5">
                                                <option value="">Select type</option>
                                                <option value="premium">Premium</option>
                                                <option value="basic">Basic</option>
                                                <option value="trial">Free</option>
                                            </select>
                                            @if ($errors->has('type'))
                                            <div style="color: red">{{ $errors->first('type') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="description" class="form-label fw-bold">
                                                Description
                                            </label>
                                            <div>
                                                <textarea type="text" id="description" class="form-control"
                                                    wire:model="description" placeholder="Enter your sub name here"
                                                    rows="5"></textarea>
                                            </div>
                                            @if ($errors->has('description'))
                                            <div style="color: red">{{ $errors->first('description') }}</div>
                                            @endif
                                        </div>
                                    </div>


                                    <div class="text-start">
                                        <button class="btn btn-primary" type="submit">Save</button>
                                    </div>
                                </div>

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

                        <div class="col-lg-5 bg-white">
                            <div class="card card-body">
                                <h5 class="mb-4">Add Subscription Features
                                    <button type="button" class="btn btn-primary btn-sm float-end" id="addMoreServiceFeature" wire:click="addFeature">More Features +</button>
                                </h5>
                                <div class="card" id="appendServiceFeature">
                                    {{-- <div class="card-body border singel-service-feature">
                                        <div class="mt-4">
                                            <label for="benefit_name" class="form-label">Feature Name</label>
                                            <input type="text" name="subscription[0][benefit_name]" id="benefit_name" class="form-control " placeholder="Enter Benefit Name" value="">
                                        </div>
                                    </div> --}}


                                    @foreach ($features as $index => $feature)
                                    <div data-id="2" class="card-body border singel-service-feature mt-4">
                                        <button type="button" class="border-0 bg-transparent service-feature-remove btn-sm float-end" id="removeServiceFeature" wire:click="removeFeature({{ $index }})">

                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#dc3545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7l16 0"></path>
                                            <path d="M10 11l0 6"></path>
                                            <path d="M14 11l0 6"></path>
                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                            </svg>

                                        </button>
                                        <div class="mt-4">
                                            <label for="benefit_name" class="form-label">Feature Name</label>
                                            <input type="text" wire:model="features.{{ $index }}.feature_name" id="benefit_name" class="form-control " placeholder="Enter Benefit Name" value="">
                                        </div>


                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

@push('script')
<script>
    $('#page_content').trumbowyg()
</script>
@endpush

