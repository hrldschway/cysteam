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
                    Deductions
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="card-toolbar">
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Create Deductions
                    </x-jet-button>
    
                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            {{ $deductionId ? 'Edit' : 'Create' }} Deductions
                        </x-slot>
    
                        <x-slot name="content">
                            @include('livewire.deduction.create')
                        </x-slot>
                    </x-jet-dialog-modal>
                </div>
            </div>
        </div>
    
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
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
                        @if($customers->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Total Deductions</th>
                                        <th></th>
                                    </tr>
                                </thead>
        
                                <tbody>
                                    @foreach($customers as $customer)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($customer->company, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $customer->company }} 
                                                                @if (!empty($customer->personnel_name))
                                                                    - ({{ $customer->personnel_name }}) 
                                                                @elseif (!empty($customer->extension_name))
                                                                    - ({{ $customer->extension_name }})
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($customer->deductions->sum('amount') ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
            
                                            <td class="text-right">
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('deductions.show', $customer->id) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center">
                                {{ $customers->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
