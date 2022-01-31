<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <p class="text-md">{{ session('message') }}</p>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    DTR
                </h3>
            </div>

            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create DTR
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $dateTimeRecordId ? 'Edit' : 'Create' }} DTR
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.employee.dateTimeRecord.create')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."
                                 />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($dateTimeRecords->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Date</th>
                                        <th>Remarks</th>
                                        <th class="text-center">Number Of Hours</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dateTimeRecords as $dateTimeRecord)
                                    <tr>
                                        <td>
                                            <div>
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ date('F j, Y H:i:s A', strtotime($dateTimeRecord->start_at)) }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div>
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ date('F j, Y H:i:s A', strtotime($dateTimeRecord->end_at)) }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div>
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Carbon\Carbon::parse($dateTimeRecord->date_at)->format('F j, Y') }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div>
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $dateTimeRecord->remarks }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div>
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Round($dateTimeRecord->number_of_hours, 2) }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div wire:key="employee-schedule-{{ $dateTimeRecord->id }}" class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a wire:click="openEditModal({{ $dateTimeRecord->id }})" class="navi-link" style="cursor:pointer">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="confirm({{ $dateTimeRecord->id }})"
                                                                class="navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <div class="d-flex justify-content-center">
                                {{ $dateTimeRecords->links() }}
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
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete DTR!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.dateTimeRecordId);
                }
            });
        });
    </script>
@endpush


