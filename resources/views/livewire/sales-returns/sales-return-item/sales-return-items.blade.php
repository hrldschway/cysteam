<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item
            </h3>
        </div>
        {{-- @if (!$salesReturn->is_submitted) --}}
            <div class="card-toolbar">
                <a href="{{ route('salesReturnItems.create', $salesReturn->id) }}"
                    class="btn btn-primary d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Add Item
                </a>
            </div>
        {{-- @endif --}}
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
                    @if ($salesReturnItems->isNotEmpty())
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>UOM</th>
                                <th>Price</th>
                                <th>Total Price</th>
                                <th>Discount</th>
                                <th>Disc Total Price</th>
                                <th>Cost for Inventory</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesReturnItems as $salesReturnItem)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($salesReturnItem->item, 'thumbnails') &&
                                        $salesReturnItem->item->thumbnails()->isNotEmpty()))
                                          <img src="{{ $salesReturnItem->item->thumbnails()->first()->thumbnail_url }}"
                                            class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                          <div class="symbol symbol-50 symbol-light-success">
                                              <div class="symbol-label font-size-h5">
                                                  {{ strToUpper(substr($salesReturnItem->item->name, 0, 3)) }}
                                              </div>
                                          </div>
                                        @endif
                                        <div class="ml-3">
                                            <a href="{{ route('items.show', $salesReturnItem->item->id) }}"
                                                class="line-height-sm d-block pb-2">
                                                {{ $salesReturnItem->item->name }}
                                            </a>
                                            <span class="text-muted font-weight-bold"> #{{ $salesReturnItem->id }} </span>
                                        </div>
                                    </div>
                                </td>
  
                                <td class="text-center">
                                    @foreach($salesReturnItem->sizes as $size)
                                      <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                          {{ round($size->pivot->total, 3) }}
                                      </span>
                                    @endforeach
  
                                    @if($salesReturnItem->quantity_by_piece)
                                      <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                          {{ $salesReturnItem->quantity_by_piece }}
                                      </span>
                                    @endif
                                </td>
  
                                <td class="text-center">
                                    @foreach($salesReturnItem->sizes as $size)
                                    <a href="{{ route('sizes.show', $size->id) }}"
                                        class="line-height-sm d-block pt-3 pb-3">
                                        {{ $size->unit_of_measurement }}
                                    </a>
                                    @endforeach
  
                                    @if($salesReturnItem->quantity_by_piece)
                                    <span class="line-height-sm d-block pt-3 pb-3">
                                        {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                    </span>
                                    @endif
                                </td>
  
                                <td class="text-center">
                                    @foreach($salesReturnItem->sizes as $size)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money($salesReturnItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                    </span>
                                    @endforeach
  
                                    @if($salesReturnItem->quantity_by_piece)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money($salesReturnItem->price_with_tax ?? 0, 'PHP')
                                    </span>
                                    @endif
                                </td>
  
                                <td class="text-center">
                                    @foreach($salesReturnItem->sizes as $size)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money($salesReturnItem->price_with_tax * $size->total_quantity ?? 0, 'PHP')
                                    </span>
                                    @endforeach
  
                                    @if($salesReturnItem->quantity > $salesReturnItem->total_size_quantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money($salesReturnItem->price_with_tax * $salesReturnItem->quantity_by_piece ?? 0, 'PHP')
                                    </span>
                                    @endif
                                </td>
  
                                <td class="text-center">
                                    @foreach($salesReturnItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @if($salesReturnItem->is_discount_percentage)
                                                {{ $salesReturnItem->discount }}
                                            @else
                                                @money($salesReturnItem->discount
                                                    * $size->total_quantity
                                                    ?? 0, 'PHP')
                                            @endif
                                        </span>
                                    @endforeach
  
                                    @if($salesReturnItem->quantity_by_piece)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @if($salesReturnItem->is_discount_percentage)
                                                {{ $salesReturnItem->discount }}
                                            @else
                                                @money($salesReturnItem->discount
                                                    * $salesReturnItem->quantity_by_piece
                                                    ?? 0, 'PHP')
                                            @endif
                                        </span>
                                    @endif
                                </td>
  
                                <td class="text-center">
                                    @foreach($salesReturnItem->sizes as $size)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money(($salesReturnItem->price_with_tax
                                        * (100 - $salesReturnItem->discount_rate) / 100)
                                        * $size->total_quantity ?? 0, 'PHP')
                                    </span>
                                    @endforeach
  
                                    @if($salesReturnItem->quantity > $salesReturnItem->total_size_quantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money(($salesReturnItem->price_with_tax
                                        * (100 - $salesReturnItem->discount_rate) / 100)
                                        * $salesReturnItem->quantity_by_piece ?? 0, 'PHP')
                                    </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money($salesReturnItem->cost ?? 0, 'PHP')
                                    </span>
                                </td>
  
                                <td class="text-right">
                                  {{-- @if (!$salesReturn->is_submitted) --}}
                                      <div class="dropdown dropdown-inline">
                                          <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                              <i class="ki ki-bold-more-ver"></i>
                                          </a>
                                          <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                              <ul class="navi navi-hover">
                                                  <li class="navi-item">
                                                      <a href="{{ route('salesReturnItems.edit', [$salesReturn->id, $salesReturnItem->id]) }}" class="navi-link">
                                                          <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                          <span class="navi-text">Edit</span>
                                                      </a>
                                                  </li>
  
                                                  <li class="navi-item">
                                                      <form class="navi-link" action="{{ route('salesReturnItems.destroy', [$salesReturn->id, $salesReturnItem->id]) }}" method="post">
                                                          @csrf
                                                          @method('DELETE')
                                                          <button class="btn-delete-bad-order-item">
                                                          <span class="navi-icon"><i class="la la-trash"></i></span>
                                                          <span class="navi-text">Delete</span>
                                                          </button>
                                                      </form>
                                                  </li>
                                              </ul>
                                          </div>
                                      </div>
                                    {{-- @endif --}}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $salesReturnItems->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
  </div>
  
  @push('scripts')
      <script>
          $(document).ready(function(e) {
              $('.btn-delete-bad-order-item').on('click', function(e) {
                  var form =  $(this).closest("form");
                  e.preventDefault();
                  Swal.fire({
                      title: "Are you sure?",
                      text: "Delete Sales Return Item.",
                      icon: "warning",
                      showCancelButton: true,
                      confirmButtonText: "Yes",
                      cancelButtonText: "Cancel",
                      reverseButtons: true
                  }).then(function(result) {
                      if (result.value) {
                          form.submit();
                      }
                  });
              });
          });
      </script>
  @endpush
  