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
                    Bad Orders
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Bad Order
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $badOrderId ? 'Edit' : 'Create' }} Bad Order
                    </x-slot>

                    <x-slot name="content">
                        @if ($badOrderId)
                            @include('livewire.bad-orders.edit')
                        @else
                            @include('livewire.bad-orders.create')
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
                        @if ($badOrders->isNotEmpty())
                          <table
                              class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                              <thead>
                                  <tr>
                                      <th>Customer</th>
                                      <th class="text-center">Estimated Total Amount</th>
                                      <th class="text-center">Date</th>
                                      <th class="text-center">Reference Number</th>
                                      <th></th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($badOrders as $badOrder)
                                      <tr>
                                          <td>
                                              @if ($badOrder->cartItem)
                                              <div class="d-flex align-items-center">
                                                  <div class="symbol symbol-50 symbol-light-success">
                                                      <div class="symbol-label font-size-h5">
                                                          {{ strToUpper(substr($badOrder->cartItem->cart->customer->name, 0, 3)) }}</div>
                                                  </div>
                                                  <div class="ml-3">
                                                      <span class="text-dark-75 line-height-sm d-block pb-2">
                                                          {{ $badOrder->cartItem->cart->customer->name }}
                                                      </span>
                                                  </div>
                                              </div>
                                              @else
                                              <div class="d-flex align-items-center">
                                                  <div class="symbol symbol-50 symbol-light-success">
                                                      <div class="symbol-label font-size-h5">
                                                          {{ strToUpper(substr($badOrder->customer->name, 0, 3)) }}</div>
                                                  </div>
                                                  <div class="ml-3">
                                                      <span class="text-dark-75 line-height-sm d-block pb-2">
                                                          {{ $badOrder->customer->name }}
                                                      </span>
                                                  </div>
                                              </div>
                                              @endif
                                          </td>
  
                                          <td>
                                              @if ($badOrder->cartItem)
                                                  <div class="text-center">
                                                      <span class="text-dark-75 line-height-sm d-block pb-2">
                                                          @money($badOrder->amount ?? 0, 'PHP')
                                                      </span>
                                                  </div>
                                              @else
                                                  <div class="text-center">
                                                      <span class="text-dark-75 line-height-sm d-block pb-2">
                                                          @money($badOrder->total_amount ?? 0, 'PHP')
                                                      </span>
                                                  </div>
                                              @endif
                                          </td>

                                          <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Carbon\Carbon::parse($badOrder->date)->format('F j, Y') }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($badOrder->cartItem)
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $badOrder->cartItem->cart->reference_number }}
                                                    </span>
                                                </div>
                                            @else
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $badOrder->reference_number }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
  
                                          <td class="text-right">
                                              <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            @if ($badOrder->cartItem)
                                                                <a href="{{ route('badOrders.showCartItem', $badOrder->id) }}" class="navi-link">
                                                            @else
                                                                <a href="{{ route('badOrders.show', $badOrder->id) }}" class="navi-link">
                                                            @endif
                                                            
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View Details</span>
                                                            </a>
                                                        </li>

                                                        @if (!$badOrder->is_submitted && !$badOrder->cartItem)
                                                            <li class="navi-item">
                                                                <a wire:click="openEditModal({{ $badOrder->id }})" class="navi-link" style="cursor:pointer">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            @if ($badOrder->badOrderItems->isEmpty())
                                                                <li class="navi-item">
                                                                    <a wire:click="confirm({{ $badOrder->id }})"
                                                                        class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            @endif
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
                              {{ $badOrders->links() }}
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
              confirmButtonText: "Yes, delete bad order!",
              cancelButtonText: "No, cancel!",
              reverseButtons: true
          }).then(function(result) {
              if (result.value) {
                  @this.confirmDelete(event.detail.badOrderId);
              }
          });
      });
  </script>
@endpush
  