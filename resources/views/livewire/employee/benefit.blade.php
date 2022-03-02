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
                    Benefits
                </h3>
            </div>

            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateBenefitModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Add Benefit
                </x-jet-button>
            </div>
        </div>

        <div>
            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isCreateBenefitModal">
                    <x-slot name="title">
                        Create Benefit
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.employee.employee_benefit.form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>

            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isEditBenefitModal">
                    <x-slot name="title">
                        Edit Benefit
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.employee.employee_benefit.form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."/>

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
                        @if ($employeeBenefits->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="text-center">Employee Benefit Type</th>
                                        <th class="text-center">Employee Share Amount</th>
                                        <th class="text-center">Employer Share Amount</th>
                                        <th class="text-center">Based on Salary</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach ($employeeBenefits as $employeeBenefit)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($employeeBenefit->employeeBenefitType->name, 0, 3)) }}</div>
                                                    </div>

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('employeeBenefitTypes.show', $employeeBenefit->employeeBenefitType->id) }}">
                                                                {{ $employeeBenefit->employeeBenefitType->name }}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($employeeBenefit->employee_share_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($employeeBenefit->employer_share_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($employeeBenefit->is_based_on_salary == 1)
                                                    <i class="fa fa-check text-success"></i>
                                                    @else
                                                    <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
                                                    @endif
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>

                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a wire:click="openEditBenefitModal({{ $employeeBenefit->id }})" class="navi-link" style="cursor:pointer">
                                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="confirmDeleteBenefit({{ $employeeBenefit->id }})"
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
                                {{ $employeeBenefits->links() }}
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
        window.addEventListener('swal:confirmDeleteBenefit', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete benefit!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.employeeBenefitId);
                }
            });
        });
    </script>
@endpush
