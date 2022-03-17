<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>

                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Search</span>
                    </div>
                </div>
            </div>
            
            @can('petty_cashes_create')
                <div class="card-toolbar">
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Create Petty Cash
                    </x-jet-button>

                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            {{ $pettyCashId ? 'Edit' : 'Create' }} Petty Cash
                        </x-slot>

                        <x-slot name="content">
                            @if ($pettyCashId)
                                @include('livewire.petty-cashes.edit')
                            @else
                                @include('livewire.petty-cashes.create')
                            @endif
                        </x-slot>

                    </x-jet-dialog-modal>
                </div>
            @endcan
        </div>

        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Petty Cash
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                            <option value="all">All</option>
                            <option value="desc">Newest</option>
                            <option value="asc">Oldest</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit"><i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th class="text-center">Amount</th>
                                    <th class="text-center">Remaining Amount</th>
                                    <th class="text-center">Purpose</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pettyCashes as $pettyCash)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($pettyCash->employee && (method_exists($pettyCash->employee, 'thumbnails') && $pettyCash->employee->thumbnails()->isNotEmpty()))
                                                    <img src="{{ $pettyCash->employee->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($pettyCash->employee->first_name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('employees.show', $pettyCash->employee->id) }}">
                                                            {{ $pettyCash->employee->first_name . ' ' . $pettyCash->employee->last_name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($pettyCash->amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($pettyCash->remaining_amount ?? $pettyCash->amount, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $pettyCash->purpose }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
    
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                    <ul class="navi navi-hover">
                                                        @can('petty_cashes_show')
                                                            <li class="navi-item">
                                                                <a href="{{ route('pettyCashes.show', $pettyCash->id) }}" class="navi-link">
                                                                    <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                    <span class="navi-text">View Details</span>
                                                                </a>
                                                            </li>
                                                        @endcan

                                                        @if (!$pettyCash->is_submitted)
                                                            @can('petty_cashes_edit')
                                                                <li wire:ignore class="navi-item">
                                                                    <a wire:click="openEditModal({{ $pettyCash->id }})" class="navi-link" style="cursor:pointer">
                                                                        <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                <li
                                                            @endcan
                                                        @endif
    
                                                        @if ($pettyCash->pettyCashDisbursements->isEmpty())
                                                            @can('petty_cashes_delete')
                                                                <li wire:ignore class="navi-item">
                                                                    <a wire:click="confirm({{ $pettyCash->id }})" class="navi-link" type="submit" value="Save" style="cursor: pointer">
                                                                        <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li> 
                                                            @endcan
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if(method_exists($pettyCashes, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $pettyCashes->links() }}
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
        $('#sort').on('change', function (e) {
            @this.set('sortBy', e.target.value);
        });
    </script>

    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Delete Petty Cash!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDeletePettyCash(event.detail.pettyCashId);
                }
            });
        });
    </script>
@endpush
