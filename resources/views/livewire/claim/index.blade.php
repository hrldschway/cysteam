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
                    Claim
                </h3>
            </div>

            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Claim
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                    {{ $claimId ? 'Edit' : 'Create' }} Claim
                    </x-slot>
        
                    <x-slot name="content">
                    @include('livewire.claim.form')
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
                        @if ($claims->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Partner</th>
                                        <th>Partner Type</th>
                                        <th>Amount</th>
                                        <th>Submitted</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($claims as $claim)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($claim->partner->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="
                                                            @if ($claim->partner_type == App\Models\Supplier::class)
                                                                {{ route('suppliers.show', $claim->partner_id) }}
                                                            @else
                                                                {{ route('customers.show', $claim->partner_id) }}
                                                            @endif">
                                                            {{ $claim->partner->name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                  @if ($claim->partner_type == App\Models\Supplier::class)
                                                      Supplier
                                                  @else
                                                      Customer
                                                  @endif
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                      {{ $claim->amount }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                          <div class="">
                                              <span class="text-dark-75 line-height-sm d-block pb-2">
                                                  @if ($claim->is_submitted)
                                                      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                      </svg>
                                                  @else
                                                      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                      </svg>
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
                                                          <a href="{{ route('claims.show', $claim->id) }}" class="navi-link">
                                                              <span class="navi-icon"><i class="la la-eye"></i></span>
                                                              <span class="navi-text">View Claim Details</span>
                                                          </a>
                                                      </li>

                                                      @if (!$claim->is_submitted)
                                                        <li class="navi-item">
                                                            <a href="{{ route('claims.edit', $claim->id) }}"
                                                                class="navi-link cursor-pointer" title="Edit claim">
                                                                <span class="navi-icon mr-1"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="confirm({{ $claim->id }})" title="Delete claim" 
                                                                class="navi-link cursor-pointer">
                                                                <span class="navi-icon mr-1"><i class="la la-trash"></i></span>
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
                                {{ $claims->links() }}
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
            confirmButtonText: "Yes, delete claim!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then(function(result) {
            if (result.value) {
                @this.confirmDelete(event.detail.claimId);
            }
        });
    });
    </script>
@endpush
