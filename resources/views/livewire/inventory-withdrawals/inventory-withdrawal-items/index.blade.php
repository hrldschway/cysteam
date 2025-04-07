<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Inventory Withdrawal Items
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('inventoryWithdrawals.export', $inventoryWithdrawal->id) }}" class="btn btn-sm btn-primary">
                    <i class="la la-download"></i> Export
                </a>
                @if (!$inventoryWithdrawal->is_submitted)
                    <button class="btn btn-sm btn-primary ml-2"
                        wire:click="$emit('openModal', 'inventory-withdrawals.inventory-withdrawal-items.form', {{ json_encode(['inventoryWithdrawalId' => $inventoryWithdrawal->id]) }})">
                        <i class="flaticon-add icon-md"></i>
                        Add Item
                    </button>
                @endif
            </div>
        </div>
  
        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12">
                        @if ($inventoryWithdrawalItems->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th width="35%">Item</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">UOM</th>
                                        <th class="text-center">Cost</th>
                                        <th class="text-center">Total Cost</th>
                                        <th class="text-center">Price</th>
                                        <th class="text-center">Total Sales</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($inventoryWithdrawalItems as $inventoryWithdrawalItem)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">                                                
                                                    @if((method_exists($inventoryWithdrawalItem->item, 'thumbnails') && $inventoryWithdrawalItem->item->thumbnails()->isNotEmpty()))
                                                    <img src="{{ $inventoryWithdrawalItem->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success mr-3">
                                                            <div class="symbol-label text-md">
                                                                {{ getNameInitials($inventoryWithdrawalItem->item->name) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if($inventoryWithdrawalItem->item)
                                                                <a href="{{ route('items.show', $inventoryWithdrawalItem->item->id) }}">
                                                                    {{ $inventoryWithdrawalItem->item->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
    
                                            <td class="text-center">
                                                @foreach($inventoryWithdrawalItem->sizes as $size)
                                                  <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                      {{ round($size->pivot->total, 3) }}
                                                  </span>
                                                @endforeach
              
                                                @if($inventoryWithdrawalItem->quantity_by_piece)
                                                  <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                      {{ $inventoryWithdrawalItem->quantity_by_piece }}
                                                  </span>
                                                @endif
                                            </td>
              
                                            <td class="text-center">
                                                @foreach($inventoryWithdrawalItem->sizes as $size)
                                                <a href="{{ route('sizes.show', $size->id) }}"
                                                    class="line-height-sm d-block pt-3 pb-3">
                                                    {{ $size->unit_of_measurement }}
                                                </a>
                                                @endforeach
              
                                                @if($inventoryWithdrawalItem->quantity_by_piece)
                                                <span class="line-height-sm d-block pt-3 pb-3">
                                                    {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                                </span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @foreach($inventoryWithdrawalItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($inventoryWithdrawalItem->cost * $size->quantity ?? 0, 'PHP')
                                                </span>
                                                @endforeach
              
                                                @if($inventoryWithdrawalItem->quantity_by_piece)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($inventoryWithdrawalItem->cost ?? 0, 'PHP')
                                                </span>
                                                @endif
                                            </td>
    
                                            <td class="text-center">
                                                <div>
                                                    @money($inventoryWithdrawalItem->amount ?? 0, 'PHP')
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                @foreach($inventoryWithdrawalItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($inventoryWithdrawalItem->price * $size->quantity ?? 0, 'PHP')
                                                </span>
                                                @endforeach
              
                                                @if($inventoryWithdrawalItem->quantity_by_piece)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($inventoryWithdrawalItem->price ?? 0, 'PHP')
                                                </span>
                                                @endif
                                            </td>
    
                                            <td class="text-center">
                                                <div>
                                                    @money($inventoryWithdrawalItem->sales ?? 0, 'PHP')
                                                </div>
                                            </td>
                 
                                            <td class="text-right">
                                                @if (!$inventoryWithdrawal->is_submitted && !$inventoryWithdrawalItem->generalInventory)
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                            <i class="ki ki-bold-more-ver"></i>
                                                        </a>
            
                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                            <ul class="navi navi-hover">
                                                                <li class="navi-item">
                                                                    <a wire:click="$emit('openModal', 'inventory-withdrawals.inventory-withdrawal-items.form', {{ json_encode(['inventoryWithdrawalId' => $inventoryWithdrawal->id, 'inventoryWithdrawalItemId' => $inventoryWithdrawalItem->id]) }})" 
                                                                        class="navi-link cursor-pointer">
                                                                        <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>
        
                                                                <li class="navi-item">
                                                                    <a wire:click="delete({{ $inventoryWithdrawalItem->id }})" 
                                                                        class="navi-link cursor-pointer">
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
                            @if(method_exists($inventoryWithdrawalItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $inventoryWithdrawalItems->links() }}
                                </div>
                            @endif
                        @else
                            <div wire:loading.remove wire:target="changeTabDisplay" class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    @if($search)
                                        <span class="text-lg text-dark mt-5">No results found for <strong>"{{ $search }}"</strong>.</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no inventory withdrawal items.</span>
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