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
                    Payroll
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Payroll
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $payrollId ? 'Edit' : 'Create' }} Payroll
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.payroll.create')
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
                                <input wire:model="search"="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary"="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($payrolls->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payrolls as $payroll)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($payroll->name, 0, 3)) }}</div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $payroll->name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ Carbon\Carbon::parse($payroll->start_at)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ Carbon\Carbon::parse($payroll->end_at)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $payroll->description }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($payroll->amount ?? 0, 'PHP')
                                                    </span>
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
                                                        style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('payrolls.show', $payroll->id) }}"
                                                                    class="navi-link" target="_blank">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-eye"></i></span>
                                                                    <span class="navi-text">View</span>
                                                                </a>
                                                            </li>

                                                            @if ($payroll->payslips()->doesntExist())
                                                                <li class="navi-item">
                                                                    <a wire:click="openEditModal({{ $payroll->id }})"
                                                                        class="navi-link" style="cursor:pointer"
                                                                        target="_blank">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>

                                                                <li class="navi-item">
                                                                    <a wire:click="confirm({{ $payroll->id }})"
                                                                        class="navi-link" style="cursor: pointer"
                                                                        target="_blank">
                                                                        <span class="navi-icon"><i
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
                                {{ $payrolls->links() }}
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
                confirmButtonText: "Yes, delete Payroll!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.payrollId);
                }
            });
        });
    </script>
@endpush
