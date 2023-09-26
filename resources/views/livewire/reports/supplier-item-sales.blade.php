<div>
    <div class="col-md-12 px-0 d-flex">
        <div class="col-md-4 pl-0">
            <div class="card card-custom">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Suppliers
                        </h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="w-100 gutter-b">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
    
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Search</span>
                            </div>
                        </div>
                    </div>
                    <div wire:loading wire:target="search" class="col-md-12">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove wire:target="search">
                        @if ($suppliers->isNotEmpty())
                            <div class="navi navi-bold navi-hover navi-active navi-link-rounded">
                                @foreach ($suppliers as $supplier)
                                    <div wire:click="selectSupplier({{ $supplier->id }})" class="navi-item mb-2 cursor-pointer">
                                        <div class="navi-link py-4 cursor-pointer d-flex justify-content-between align-items-center 
                                            @if ($supplier->id == $selectedSupplier) active @endif">
                                            <span class="navi-text font-size-lg">{{ $supplier->name }}</span>
                                            <span wire:loading wire:target="selectSupplier({{ $supplier->id }})" class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                        </div>
                                    </div>
                                @endforeach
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
                                        <span class="text-lg text-dark mt-5">There are currently no suppliers.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8 pr-0">
            <div wire:loading wire:target="selectSupplier" class="col-md-12 px-0">
                <div class="card card-custom">
                    <div class="card-body">
                        <div class="col-md-12">
                            <div class="w-100 d-flex justify-content-center align-items-center">
                                <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                <span class="text-dark-75 text-xl">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading.remove wire:target="selectSupplier">
                <div class="col-md-12 d-flex px-0 mb-4">
                    <div class="col-md-4 pl-0 pr-2">
                        <div class="card card-custom">
                            <div class="card-body">
                                <div class="text-inverse-white font-weight-bolder font-size-h5">@money($supplierItemsStats->sum('total_sales'), 'PHP')</div>
                                <div class="font-weight-bold text-muted font-size-sm">Total Sales</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 pl-2 pr-2">
                        <div class="card card-custom">
                            <div class="card-body">
                                <div class="text-inverse-white font-weight-bolder font-size-h5">@money($supplierItemsStats->sum('total_cost'), 'PHP')</div>
                                <div class="font-weight-bold text-muted font-size-sm">Total Cost</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 pr-0 pl-2">
                        <div class="card card-custom">
                            <div class="card-body">
                                <div class="text-inverse-white font-weight-bolder font-size-h5">@money($supplierItemsStats->sum('total_profit'), 'PHP')</div>
                                <div class="font-weight-bold text-muted font-size-sm">Total Profit</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-custom">
                    <div class="card-body pt-5">
                        <div wire:loading class="col-md-12">
                            <div class="w-100 d-flex justify-content-center align-items-center">
                                <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                <span class="text-dark-75 text-xl">Loading...</span>
                            </div>
                        </div>
                        <div wire:loading.remove>
                            @if ($supplierItems->isNotEmpty())
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline"
                                    id="kt_datatable">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Sales</th>
                                            <th>Cost</th>
                                            <th>Profit</th>
                                        </tr>
                                    </thead>
    
                                    <tbody>
                                        @foreach ($supplierItems as $supplierItem)
                                            <tr>
                                                <td>
                                                    <span class="font-weight-bold line-height-sm d-block pb-1">
                                                        <a href="{{ route('items.show', $supplierItem->id) }}">
                                                            {{ $supplierItem->name }}
                                                        </a>
                                                    </span>
                                                </td>
                                                <td>
                                                    @money($supplierItem->total_sales ?? 0, 'PHP')
                                                </td>
                                                <td>
                                                    @money($supplierItem->total_cost ?? 0, 'PHP')
                                                </td>
                                                <td>
                                                    @money($supplierItem->total_profit ?? 0, 'PHP')
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if(method_exists($supplierItems, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $supplierItems->links() }}
                                    </div>
                                @endif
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
                                        <span class="text-lg text-dark mt-5">There are currently no supplier items.</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
