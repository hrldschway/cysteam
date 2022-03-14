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
                    Purchase Planning
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Purchase Planning
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                    {{ $purchasePlanningId ? 'Edit' : 'Create' }} Purchase Planning
                    </x-slot>
        
                    <x-slot name="content">
                    @include('livewire.purchase-planning.form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>
    
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="searchQuery" type="text" class="form-control" placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if($purchasePlannings->isNotEmpty())
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
    
                                <tbody>
                                    @foreach($purchasePlannings as $purchasePlanning)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ Carbon\Carbon::parse($purchasePlanning->from_at)->format('F j, Y') }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
    
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ Carbon\Carbon::parse($purchasePlanning->to_at)->format('F j, Y') }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
    
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $purchasePlanning->description }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
    
                                            <td>
                                                <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    @money($purchasePlanning->purchaseRequests->sum('total_amount') ?? 0, 'PHP')
                                                                </span>
                                                        </div>
                                                </div>
                                            </td>
    
                                            <td class="text-right">
                                                <div class="d-inline-flex">
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                            <i class="ki ki-bold-more-ver"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 20px">
                                                            <ul class="navi navi-hover">
                                                                <li class="navi-item">
                                                                    <a href="{{ route('purchasePlannings.show', $purchasePlanning->id) }}"
                                                                        class="navi-link">
                                                                        <span class="navi-icon mr-1"><i class="la la-eye"></i></span>
                                                                        <span class="navi-text">View</span>
                                                                    </a>
                                                                </li>
    
                                                                <li class="navi-item">
                                                                    <a wire:click="openEditModal({{ $purchasePlanning->id }})"
                                                                        class="navi-link cursor-pointer" title="Edit details">
                                                                        <span class="navi-icon mr-1"><i class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>
        
                                                                <li class="navi-item">
                                                                    <a wire:click="confirm({{ $purchasePlanning->id }})" title="Delete purchase planning" 
                                                                        class="navi-link cursor-pointer">
                                                                        <span class="navi-icon mr-1"><i class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!--end: Datatable-->
                        @endif
    
                        @if(method_exists($purchasePlannings, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $purchasePlannings->links() }}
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
                confirmButtonText: "Yes, delete purchase planning!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.purchasePlanningId);
                }
            });
        });
    </script>
@endpush