<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card-toolbar d-flex justify-content-end w-100 mb-3">
                <a href="{{ route('badOrders.badOrderPrint', $badOrder->id) }}" class="btn btn-primary mr-3">
                    <span class="navi-icon">
                        <i class="la la-print"></i>
                    </span>
                    <span class="navi-text">Print</span>
                </a>
                @if (!$badOrder->is_submitted && $badOrder->amount > 0)
                    <a href="{{ route('badOrders.submit', $badOrder->id) }}" class="btn btn-primary btn-submit-bad-order">
                        <i class="icon-xl la la-send" text-success mr-5></i> Submit
                    </a>
                @elseif ($badOrder->is_submitted && $badOrder->amount > 0)
                    <button class="btn btn-light" disabled>
                        Submitted
                    </button>
                @endif
                
            </div>
  
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                          Bad Order Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if (!$badOrder->is_submitted)
                            <a href="{{ route('badOrders.edit', $badOrder->id) }}" class="btn btn-primary font-weight-bolder">
                                <i class="icon-xl la la-pencil" text-success mr-5></i>
                            </a>
  
                            @if ($totalBadOrderItems < 1)
                              <form class="d-inline" action="{{ route('badOrders.destroy', $badOrder->id)}}" method="post">
                                  @csrf
                                  @method('DELETE')
                                  <button class="btn btn-danger font-weight-bolder m-2 btn-delete-bad-order" type="submit">
                                      <i class="icon-xl la la-trash"></i>
                                  </button>
                              </form>
                            @endif
                        @endif
                    </div>
                </div>
  
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Customer</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('customers.show', $badOrder->customer->id) }}">
                                                    {{ $badOrder->customer->name }}
                                                </a>
                                            </td>
                                        </tr>
  
                                        <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted">Reference Number</span>
                                          </td>
                                          <td>
                                              {{ $badOrder->reference_number }}
                                          </td>
                                      </tr>
  
                                        <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted">Sales Discount Amount</span>
                                          </td>
                                          <td>
                                              @money($badOrder->sales_discount_amount ?? 0, 'PHP')
                                          </td>
                                      </tr>
  
                                      <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted">Total Item Discount Amount</span>
                                          </td>
                                          <td>
                                              @money($badOrder->item_discount_amount ?? 0, 'PHP')
                                          </td>
                                      </tr>
  
                                      <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted">Estimated Total Amount</span>
                                          </td>
                                          <td>
                                              @money($badOrder->total_amount ?? 0, 'PHP')
                                          </td>
                                      </tr>
  
                                      <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted">No. of Item/s</span>
                                          </td>
                                          <td>
                                              {{ $totalBadOrderItems }}
                                          </td>
                                      </tr>
  
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Date </span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($badOrder->date)) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="align-top">
                                                @livewire(
                                                    'uploads.upload-care',
                                                    [
                                                        'fileId' => $badOrder->id,
                                                        'fileType' => get_class($badOrder),
                                                        'parentLivewireComponent' => 'bad-orders.bad-order-items.bad-order-items',
                                                        'parentListener' => 'refresh',
                                                        'buttonLabel' => 'Upload File',
                                                    ],
                                                    key('bad-order-upload-file-' . $badOrder->id),
                                                )
                                            </td>
                                            <td class="align-top">
                                                <div class="d-flex align-items-center flex-wrap">
                                                    @foreach ($supportingFiles as $file)
                                                        <button class="btn btn-light d-flex align-items-center font-weight-bold mr-2 mb-2">
                                                            <a href="{{ $file->url }}" target="_blank">
                                                                <i class="{{ $file->data['isImage'] ? 'flaticon2-photograph' : 'flaticon-file-2' }}"></i>
                                                                <span class="text-dark-50">
                                                                    {{ $file->name }}
                                                                </span>
                                                            </a>
                                                            <i wire:click="edit({{ $file->id }})" wire:loading.remove wire:target="edit({{ $file->id }})" class="flaticon-edit text-warning ml-5"></i>
                                                            <span wire:loading wire:target="edit({{ $file->id }})" class="spinner spinner-track spinner-warning spinner-sm ml-5 mr-6" role="status" aria-hidden="true"></span>
                                                            <i wire:click="delete({{ $file->id }})" wire:loading.remove wire:target="delete({{ $file->id }})" class="flaticon-delete text-danger ml-1"></i>
                                                            <span wire:loading wire:target="delete({{ $file->id }})" class="spinner spinner-track spinner-danger spinner-sm ml-1 mr-6" role="status" aria-hidden="true"></span>
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Bad Order Items
                </h3>
            </div>
            @if (!$badOrder->is_submitted)
                <div class="card-toolbar">
                    <a href="{{ route('badOrderItems.create', $badOrder->id) }}"
                        class="btn btn-primary d-flex">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Add Item
                    </a>
                </div>
            @endif
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="form-group mb-0">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" 
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading wire:target="search" class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove wire:target="search" class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($badOrderItems->isNotEmpty())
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
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($badOrderItems as $badOrderItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if((method_exists($badOrderItem->item, 'thumbnails') &&
                                                $badOrderItem->item->thumbnails()->isNotEmpty()))
                                                <img src="{{ $badOrderItem->item->thumbnails()->first()->thumbnail_url }}"
                                                    class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($badOrderItem->item->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                @endif
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $badOrderItem->item->id) }}"
                                                        class="line-height-sm d-block pb-2">
                                                        {{ $badOrderItem->item->name }}
                                                    </a>
                                                    <span class="text-muted font-weight-bold"> #{{ $badOrderItem->id }} </span>
                                                </div>
                                            </div>
                                        </td>
        
                                        <td class="text-center">
                                            @foreach($badOrderItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    {{ round($size->pivot->total, 3) }}
                                                </span>
                                            @endforeach
        
                                            @if($badOrderItem->quantity_by_piece)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                {{ $badOrderItem->quantity_by_piece }}
                                            </span>
                                            @endif
                                        </td>
        
                                        <td class="text-center">
                                            @foreach($badOrderItem->sizes as $size)
                                            <a href="{{ route('sizes.show', $size->id) }}"
                                                class="line-height-sm d-block pt-3 pb-3">
                                                {{ $size->unit_of_measurement }}
                                            </a>
                                            @endforeach
        
                                            @if($badOrderItem->quantity_by_piece)
                                            <span class="line-height-sm d-block pt-3 pb-3">
                                                {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                            </span>
                                            @endif
                                        </td>
        
                                        <td class="text-center">
                                            @foreach($badOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($badOrderItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                            </span>
                                            @endforeach
        
                                            @if($badOrderItem->quantity_by_piece)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($badOrderItem->price_with_tax ?? 0, 'PHP')
                                            </span>
                                            @endif
                                        </td>
        
                                        <td class="text-center">
                                            @foreach($badOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($badOrderItem->price_with_tax * $size->total_quantity ?? 0, 'PHP')
                                            </span>
                                            @endforeach
        
                                            @if($badOrderItem->quantity > $badOrderItem->total_size_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($badOrderItem->price_with_tax * $badOrderItem->quantity_by_piece ?? 0, 'PHP')
                                            </span>
                                            @endif
                                        </td>
        
                                        <td class="text-center">
                                            @foreach($badOrderItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @if($badOrderItem->is_discount_percentage)
                                                        {{ $badOrderItem->discount }}
                                                    @else
                                                        @money($badOrderItem->discount
                                                            * $size->total_quantity
                                                            ?? 0, 'PHP')
                                                    @endif
                                                </span>
                                            @endforeach
        
                                            @if($badOrderItem->quantity_by_piece)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @if($badOrderItem->is_discount_percentage)
                                                        {{ $badOrderItem->discount }}
                                                    @else
                                                        @money($badOrderItem->discount
                                                            * $badOrderItem->quantity_by_piece
                                                            ?? 0, 'PHP')
                                                    @endif
                                                </span>
                                            @endif
                                        </td>
        
                                        <td class="text-center">
                                            @foreach($badOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money(($badOrderItem->price_with_tax
                                                * (100 - $badOrderItem->discount_rate) / 100)
                                                * $size->total_quantity ?? 0, 'PHP')
                                            </span>
                                            @endforeach
        
                                            @if($badOrderItem->quantity > $badOrderItem->total_size_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money(($badOrderItem->price_with_tax
                                                * (100 - $badOrderItem->discount_rate) / 100)
                                                * $badOrderItem->quantity_by_piece ?? 0, 'PHP')
                                            </span>
                                            @endif
                                        </td>
        
                                        <td class="text-right">
                                        @if (!$badOrder->is_submitted)
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('badOrderItems.edit', [$badOrder->id, $badOrderItem->id]) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>
        
                                                        <li class="navi-item">
                                                            <form class="navi-link" action="{{ route('badOrderItems.destroy', [$badOrder->id, $badOrderItem->id]) }}" method="post">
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
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $badOrderItems->links() }}
                            </div>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no items.</span>
                                    @endif
                                </div>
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
        $(document).ready(function(e) {
            $('.btn-delete-bad-order-item').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Bad Order Item.",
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
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-bad-order').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to edit and delete this after it's submitted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-submit-bad-order').attr('href');
                    }
                });
            });
        });
    </script>

    <script>
      $(document).ready(function(e) {
          $('.btn-delete-bad-order').on('click', function(e) {
              var form =  $(this).closest("form");
              e.preventDefault();
              Swal.fire({
                  title: "Are you sure?",
                  text: "Delete Bad Order.",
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
