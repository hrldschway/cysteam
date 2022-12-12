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
                <h3 class="card-label">
                    Collaterals
                </h3>
            </div>
            <div class="card-toolbar">
                <a class="btn btn-primary" href="{{ route('borrowers.createCollateral', $borrowerId) }}">
                    <i class="icon-xl la la-plus"></i> Create Collateral
                </a>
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
                                    <th>Collateral Type</th>
                                    <th>Value</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($collaterals as $collateral)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                @if ($collateral->collateral_type == 'Others')
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        {{ $collateral->collateral_type }} - ({{ $collateral->product_name }})
                                                    </span>
                                                @else
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        {{ $collateral->collateral_type }}
                                                    </span>
                                                @endif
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

                                                    {{-- <li class="navi-item">
                                                        <a href="{{ route('borrowers.updateCollateral', [$collateral->borrower->id, $collateral->id]) }}"
                                                            class="navi-link cursor-pointer" title="Edit collateral">
                                                            <span class="navi-icon mr-1"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit</span>
                                                        </a>
                                                    </li> --}}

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
