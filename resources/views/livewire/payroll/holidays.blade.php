<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif
    
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Holidays
                </h3>
            </div>

            @if (!$payroll->is_submitted)
                <div class="card-toolbar">
                    <x-jet-button wire:click="openAttachHolidayModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Add Holiday
                    </x-jet-button>
    
                    <x-jet-dialog-modal wire:model="isAttachHolidayModal">
                        <x-slot name="title">
                            Attach Holiday
                        </x-slot>
    
                        <x-slot name="content">
                            @include('livewire.payroll.attach.holiday')
                        </x-slot>
                    </x-jet-dialog-modal>
                </div>
            @endif
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" ="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."/>

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" ="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($payrollHolidays->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Rate</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payrollHolidays as $payrollHoliday)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($payrollHoliday->employeeShiftHoliday->title, 0, 3)) }}</div>
                                                </div>

                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('employeeShiftHolidays.show', $payrollHoliday->employeeShiftHoliday->id) }}">
                                                            {{ $payrollHoliday->employeeShiftHoliday->title }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Carbon\Carbon::parse($payrollHoliday->date)->format('F j, Y') }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $payrollHoliday->employeeShiftHoliday->rate}}
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            @if (!$payroll->is_submitted)
                                                <div class="text-right">
                                                    <a wire:click="confirmDetachHoliday({{ $payrollHoliday->id }})"
                                                        wire:key="detach-holiday-{{ $payrollHoliday->id }}"
                                                        class="navi-link" style="cursor: pointer">
                                                        <span class="navi-icon"><i class="la la-trash"></i></span>
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center">
                                {{ $payrollHolidays->links() }}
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
        window.addEventListener('swal:confirmDetachHoliday', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, remove holiday!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmRemoveHoliday(event.detail.payrollHolidayId);
                }
            });
        });
    </script>
@endpush