<div>
    <div class="row">
        <div class="col-xl-3">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $numberOfBadOrders }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Bad Order
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-receipt text-warning icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">@money( $totalBadOrders ?? 0 , 'PHP')</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Amount of Bad Order
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Bad Orders
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="col-md-12 row d-flex justify-content-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group">
                            <select
                            wire:model="selectedTrucking" name="selectedTrucking" id="selectedTrucking"
                                class="form-control searchable-select" style="width: 70%">
                                <option value="All">All</option>
                                <option value="trucking">Trucking</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Filter
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th class="text-center">Total Amount</th>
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
    
                                        <td class="text-center">
                                            @if ($badOrder->cartItem)
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($badOrder->amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            @else
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($badOrder->total_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            @endif
                                            
                                        </td>
    
                                        <td class="text-center">
                                            @if ($badOrder->cartItem)
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('reports.receiptDetail', $badOrder->cartItem->cart->id) }}">
                                                            {{ $badOrder->cartItem->cart->reference_number }}
                                                        </a>
                                                    </span>
                                                </div>
                                            @else
                                                <div>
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
                                                              <a href="{{ route('badOrders.badOrderPrint', $badOrder->id) }}" class="navi-link">
                                                          @endif
                                                          
                                                              <span class="navi-icon"><i class="la la-eye"></i></span>
                                                              <span class="navi-text">View Bad Order Details</span>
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
                        @if(method_exists($badOrders, 'links'))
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
        $('#selectedTrucking').on('change', function (e) {
            @this.set('selectedTrucking', e.target.value);
        });
    </script>
@endpush