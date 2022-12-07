<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <div class="input-group">
                <input wire:model.debounce.500ms="search" type="text" class="form-control" placeholder="Search for..."/>

                <div class="input-group-append">
                    <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <div class="card-toolbar">
            <a class="btn btn-primary" href="{{ route('collaterals.create', ['from' => url()->current(), 'borrowerId' => isset($borrowerId) ? $borrowerId : request()->borrowerId]) }}" target="_blank">
                <i class="icon-xl la la-plus"></i> Create Collateral
            </a>

        </div>
    </div>
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collaterals
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Borrowers</th>
                                <th>Collateral Type</th>
                                <th>Product Name</th>
                                <th>Value</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($collaterals as $collateral)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($collateral->borrower, 'thumbnails') && $collateral->borrower->thumbnails()->isNotEmpty()))
                                            <img src="{{ $collateral->borrower->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    @if($collateral->borrower)
                                                        {{ strToUpper(substr($collateral->borrower->customer->name, 0, 3)) }}
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if($collateral->borrower)
                                                    <a href="{{ route('borrowers.show', $collateral->borrower->id) }}">
                                                        {{ $collateral->borrower->customer->name }} 
                                                    </a>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ $collateral->collateralType->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ $collateral->product_name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                @money($collateral->value ?? 0, 'PHP')
                                            </span>
                                        </div>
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
                                                    <a href="{{ route('collaterals.show', $collateral->id) }}" class="navi-link">
                                                        <span class="navi-icon"><i class="la la-eye"></i></span>
                                                        <span class="navi-text">View Collateral Details</span>
                                                    </a>
                                                </li>

                                                <li class="navi-item">
                                                    <a href="{{ route('collaterals.edit', $collateral->id) }}"
                                                        class="navi-link cursor-pointer" title="Edit collateral">
                                                        <span class="navi-icon mr-1"><i class="la la-pencil"></i></span>
                                                        <span class="navi-text">Edit</span>
                                                    </a>
                                                </li>

                                                <li class="navi-item">
                                                    <a wire:click="confirm({{ $collateral->id }})" title="Delete collateral" 
                                                        class="navi-link cursor-pointer">
                                                        <span class="navi-icon mr-1"><i class="la la-trash"></i></span>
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

                    @if(method_exists($collaterals, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $collaterals->links() }}
                        </div>
                    @endif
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
              confirmButtonText: "Yes, delete collateral!",
              cancelButtonText: "No, cancel!",
              reverseButtons: true
          }).then(function(result) {
              if (result.value) {
                  @this.confirmDelete(event.detail.collateralId );
              }
          });
      });
  </script>
@endpush
