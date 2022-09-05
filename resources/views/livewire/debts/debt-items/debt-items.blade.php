<div class="row">
    <div class="col-md-12">
        @if (session()->has('confirmationMessage'))
            <div class="alert alert-success alert-styled-left alert-dismissible">
                <div>
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    <span class="text-md">{{ session('confirmationMessage') }}</span>
                </div>
            </div>
        @endif
        @if ($debtItems->isNotEmpty())
            <div class="w-100 d-flex justify-content-end">
                @if ($debt->is_submitted == 0)
                <button wire:click="submit()" class="btn btn-primary mb-2">
                    <i class="icon-xl la la-send"></i>Submit to Collection
                </button>
                @else
                <button class="btn btn-primary mb-2 d-flex align-items-center" disabled>
                    <i class="icon-md la la-check"></i>Submitted to Collection
                </button>
                @endif
            </div>
        @endif
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Debt Details
                    </h3>
                </div>
            </div>
        
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Customer</span>
                                        </td>
                                        <td>
                                            {{ $debt->customer->name }}
                                        </td>
                                    </tr>
        
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">SOA/DR Number</span>
                                        </td>
                                        <td>
                                            {{ $debt->receipt_number }}
                                        </td>
                                    </tr>
        
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Amount Due</span>
                                        </td>
                                        <td>
                                            {{ $debt->amount_due }}
                                        </td>
                                    </tr>
        
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Remarks</span>
                                        </td>
                                        <td>
                                            {{ $debt->remarks }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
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
                            Items
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if ($debt->is_submitted == 0)
                            <x-jet-button wire:click="openCreateModal">
                                <i class="icon-xl la la-plus text-white mr-2"></i>Create Debt Item
                            </x-jet-button>
                        @endif
                
                        <x-jet-dialog-modal wire:model="isModal">
                            <x-slot name="title">
                            {{ $debtItemId ? 'Edit' : 'Create' }} Debt Item
                            </x-slot>
                
                            <x-slot name="content">
                                @if ($debtItemId)
                                    @include('livewire.debts.debt-items.edit')
                                @else
                                    @include('livewire.debts.debt-items.create')
                                @endif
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
                                        <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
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
                                @if($debtItems->isNotEmpty())
                                <!--begin: Datatable-->
                                <table
                                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
            
                                    <tbody>
                                        @foreach($debtItems as $debtItem)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            @if($debtItem)
                                                                {{ strToUpper(substr($debtItem->item->name, 0, 3)) }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $debtItem->item->name  }}
                                                            </span>
                                                            <span class="text-muted font-weight-bold">
                                                                #{{ $debtItem->item->id }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $debtItem->quantity }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $debtItem->price }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $debtItem->total }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
            
                                            <td class="text-right">
                                                @if ($debt->is_submitted == 0)
                                                    <div class="dropdown dropdown-inline">
                                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                                
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                        <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a wire:click="openEditModal({{ $debtItem->id }})" class="navi-link" style="cursor:pointer">
                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            <a wire:click="confirm({{ $debtItem->id }})"
                                                                class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete</span>
                                                            </a>
                                                        </li>
                                                        </ul>
                                                    </div>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @endif
            
                                @if(method_exists($debtItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $debtItems->links() }}
                                </div>
                                @endif
                            </div>
                        </div>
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
                  confirmButtonText: "Yes, delete debt item!",
                  cancelButtonText: "No, cancel!",
                  reverseButtons: true
              }).then(function(result) {
                  if (result.value) {
                      @this.confirmDelete(event.detail.debtItemId);
                  }
              });
          });
      </script>
      <script>
        window.addEventListener('swal:submit', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, submit debt.",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.submitDebt();
                }
            });
        });
    </script>
  @endpush