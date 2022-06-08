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
                    Sales Returns
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Sales Return
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $salesReturnId ? 'Edit' : 'Create' }} Sales Return
                    </x-slot>

                    <x-slot name="content">
                        @if ($salesReturnId)
                            @include('livewire.sales-returns.edit')
                        @else
                            @include('livewire.sales-returns.create')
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
                        @if ($salesReturns->isNotEmpty())
                          <table
                              class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                              <thead>
                                  <tr>
                                      <th>Customer</th>
                                      <th class="text-center">Amount</th>
                                      <th class="text-center">Date</th>
                                      <th class="text-center">Reference Number</th>
                                      <th></th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($salesReturns as $salesReturn)
                                      <tr>
                                          <td>
                                              @if ($salesReturn->customer)
                                              <div class="d-flex align-items-center">
                                                  <div class="symbol symbol-50 symbol-light-success">
                                                      <div class="symbol-label font-size-h5">
                                                          {{ strToUpper(substr($salesReturn->customer->name, 0, 3)) }}</div>
                                                  </div>
                                                  <div class="ml-3">
                                                      <span class="text-dark-75 line-height-sm d-block pb-2">
                                                          {{ $salesReturn->customer->name }}
                                                      </span>
                                                  </div>
                                              </div>
                                              @endif
                                          </td>
  
                                          <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($salesReturn->total_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                          </td>

                                          <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Carbon\Carbon::parse($salesReturn->date_at)->format('F j, Y') }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $salesReturn->reference_number }}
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
                                                            <a href="{{ route('salesReturns.show', $salesReturn->id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View Details</span>
                                                            </a>
                                                        </li>
                                                        @if (!$salesReturn->is_submitted)
                                                            <li class="navi-item">
                                                                <a wire:click="openEditModal({{ $salesReturn->id }})" class="navi-link" style="cursor:pointer">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="confirm({{ $salesReturn->id }})"
                                                                    class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i class="la la-trash"></i></span>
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
                              {{ $salesReturns->links() }}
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
              confirmButtonText: "Yes, delete sales return!",
              cancelButtonText: "No, cancel!",
              reverseButtons: true
          }).then(function(result) {
              if (result.value) {
                  @this.confirmDelete(event.detail.salesReturnId);
              }
          });
      });
  </script>
@endpush
  