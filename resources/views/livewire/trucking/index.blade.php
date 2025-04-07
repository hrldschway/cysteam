<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Truckings
            </h3>
        </div>
        <div class="card-toolbar">
            <button wire:click="$emit('openModal', 'trucking.form')" class="btn btn-sm btn-primary">
                <i class="flaticon-add icon-md"icon-md"icon-md"></i>
                Create Trucking
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12 px-0 d-flex">
            <div class="col-md-6 pr-2 pl-0">
                <div class="form-group mb-0">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control"
                            placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 pr-0 pl-2">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedStatus" name="status" id="status"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            <option value="isClose">Completed</option>
                            <option value="isOpen">In Progress</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                Status <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div wire:loading class="col-md-12 mt-8">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                <span class="text-dark-75 text-xl">Loading...</span>
            </div>
        </div>

        <div wire:loading.remove class="dataTables_wrapper dt-bootstrap4 no-footer">
            @if ($truckings->isNotEmpty())
                <table
                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Start Date</th>
                            <th>End State</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($truckings as $trucking)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label text-md">
                                                {{ getNameInitials($trucking->name) }}
                                            </div>
                                        </div>
                                        <div class="ml-3 line-height-md">
                                            <span class="text-dark-75 line-height-sm d-block font-weight-bold mb-1">
                                                Trucking ID: {{ $trucking->id }}
                                            </span>
                                            <span class="text-muted font-weight-bold">
                                                {{ $trucking->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        <span class="line-height-sm d-block pb-2">
                                            {{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        <span class="line-height-sm d-block pb-2">
                                            {{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        @if ($trucking->is_closed == 1)
                                            <span
                                                class="font-weight-bolder label label-sm label-light-success label-inline p-2 min-w-45px">Completed</span>
                                        @else
                                            <span
                                                class="font-weight-bolder label label-sm label-light-danger label-inline p-2 min-w-45px">In-progress</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-right">
                                    <div class="dropdown dropdown-inline">
                                        <a href="#"
                                            class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                            data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="true">
                                            <i class="ki ki-bold-more-ver"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                            style="width: 20px">
                                            <ul class="navi navi-hover">
                                                <li class="navi-item">
                                                    <a href="{{ route('truckings.show', $trucking->id) }}"
                                                        class="navi-link">
                                                        <span class="navi-icon mr-1"><i
                                                                class="la la-eye"></i></span>
                                                        <span class="navi-text">View</span>
                                                    </a>
                                                </li>
                                                @if ($trucking->is_closed == 0)
                                                    <li class="navi-item">
                                                        <a wire:click="$emit('openModal', 'trucking.form', {{ json_encode(['truckingId' => $trucking->id]) }})"
                                                            class="navi-link cursor-pointer"
                                                            title="Edit details">
                                                            <span class="navi-icon mr-1"><i
                                                                    class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="delete({{ $trucking->id }})"
                                                            title="Delete trucking"
                                                            class="navi-link cursor-pointer">
                                                            <span class="navi-icon mr-1"><i
                                                                    class="la la-trash"></i></span>
                                                            <span class="navi-text">Delete</span>
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $truckings->links() }}
                </div>
            @else
                @if ($search)
                    <div class="w-100 d-flex justify-content-center">
                        <div class="d-flex flex-col align-items-center">
                            <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"/>
                                    <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                    <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                </g>
                            </svg><!--end::Svg Icon--></span>
                            <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                        </div>
                    </div>
                @else
                    <div class="col-md-12 d-flex py-10">
                        <div class="col-xl-6">
                            <div class="d-flex justify-content-center">
                                <img src="{{ asset('images/svg/truckings.svg') }}" />
                            </div>
                        </div>
                        <div class="col-xl-6 d-flex align-items-center">
                            <div class="">
                                <div class="text-justify">
                                    <span class="text-xl">
                                        Trucking can be used for creating inventory for your rollout store and for delivering your goods from one place to another.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderStatusSelects();

            function renderStatusSelects() {
                $('#status').select2({
                    placeholder: 'Select a status.',
                    width: "100%",
                });

                $('#status').on('change', function(e) {
                    @this.set('selectedStatus', e.target.value);
                });
            }
        });
    </script>
@endpush
