<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Chart Of Account
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Chart of Account
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                    {{ $chartOfAccountId ? 'Edit' : 'Create' }} Chart of Account
                    </x-slot>
        
                    <x-slot name="content">
                    @include('livewire.chart-of-accounts.form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        <div class="card-body col-12">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>

            <div class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if($chartOfAccounts->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Description</th>
                                    <th>Account Type</th>
                                    <th>FS Classification</th>
                                    <th>Notes Classification</th>
                                    <th>Account Number</th>
                                    <th>Module</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($chartOfAccounts as $chartOfAccount)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($chartOfAccount, 'thumbnails') && $chartOfAccount->thumbnails()->isNotEmpty()))
                                                <img src="{{ $chartOfAccount->thumbnails()->first()->thumbnail_url }}"
                                                    class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($chartOfAccount->name, 0, 3)) }}
                                                    </div>
                                                 </div>
                                             @endif

                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $chartOfAccount->code }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $chartOfAccount->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $chartOfAccount->account_type }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $chartOfAccount->financial_statement_classification }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $chartOfAccount->notes_classification }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $chartOfAccount->account_number }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $chartOfAccount->module }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 20px">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('chartOfAccounts.show', $chartOfAccount->id) }}"
                                                            class="navi-link" title="Show details">
                                                            <span class="navi-icon mr-1"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View</span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a wire:click="openEditModal({{ $chartOfAccount->id }})"
                                                            class="navi-link cursor-pointer" title="Edit details">
                                                            <span class="navi-icon mr-1"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="confirm({{ $chartOfAccount->id }})"
                                                            class="navi-link cursor-pointer">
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
                        @endif

                        @if(method_exists($chartOfAccounts, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $chartOfAccounts->links() }}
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
                confirmButtonText: "Yes, delete chart of account!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.chartOfAccountId);
                }
            });
        });
    </script>
@endpush