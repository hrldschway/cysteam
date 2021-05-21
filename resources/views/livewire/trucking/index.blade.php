<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Trucking
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('truckings.create') }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Create Trucking
                </a>
                <!--end::Button-->
            </div>
        </div>
        <div class="card-body">
            <div class="col-12 d-flex justify-content-between">
                <div class="col-5">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" style="width: 50% !important;" placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-5">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedStatus" name="status" id="status"
                                class="form-control searchable-select" style="width: 60%"> 
                                <option value="All">All</option>
                                <option value="isClose">Closed</option>
                                <option value="isOpen">Open</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Status
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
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
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($trucking->name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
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
                                            @if ($trucking->generated_ending == 1)
                                                <span class="font-weight-bolder label label-sm label-light-success label-inline p-2 min-w-45px">Completed</span>
                                             @else
                                                <span class="font-weight-bolder label label-sm label-light-danger label-inline p-2 min-w-45px">In-progress</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('truckings.show', $trucking->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                            @if ($trucking->is_closed == 0)
                                                <a href="{{ route('truckings.edit', $trucking->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                                    <i class="la la-edit"></i>
                                                </a>
        
                                                <button wire:click="confirm({{ $trucking->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $truckings->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#status').on('change', function (e) {
            @this.set('selectedStatus', e.target.value);
        });
    </script>
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Please be sure that there are no trucking item/s remaining!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete trucking!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.truckingId);
                }
            });
        });
    </script>
@endpush
