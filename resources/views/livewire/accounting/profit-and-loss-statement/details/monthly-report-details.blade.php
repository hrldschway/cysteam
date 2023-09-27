<div class="bg-secondary" style="min-height: 98vh;">
    <div class="p-8">
        <div class="d-flex justify-content-between mb-3">
            <div class="col-md-4 px-0 d-flex">
                <div wire:click="previousMonth">
                    <span wire:loading wire:target="previousMonth" class="spinner spinner-track spinner-muted spinner-md mr-5" role="status" aria-hidden="true"></span>
                    <i wire:loading.remove wire:target="previousMonth" class="flaticon2-left-arrow text-muted text-hover-primary cursor-pointer"></i>
                </div>
                <span class="text-xl font-weight-bolder px-5">{{ date('F ', strtotime($month)) }}</span>
                <div wire:click="nextMonth">
                    <span wire:loading wire:target="nextMonth" class="spinner spinner-track spinner-muted spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <i wire:loading.remove wire:target="nextMonth" class="flaticon2-right-arrow text-muted text-hover-primary cursor-pointer"></i>
                </div>
            </div>
            <i wire:click="close" wire:loading.remove wire:target="close" class="la la-close text-danger cursor-pointer"
                data-title="Close network flow operation" data-toggle="tooltip"></i>
            <span wire:loading wire:target="close" class="spinner spinner-track spinner-muted spinner-md mr-6" role="status"
                aria-hidden="true"></span>
        </div>
        <div class="col-md-12 px-0 d-flex">
            <div class="col-md-6 pr-4 pl-0 d-flex flex-col">
                <div class="card card-custom">
                    <div class="card-header flex-wrap">
                        <div class="card-title d-flex justify-content-between">
                            <h3 class="card-label">
                                Cart Items
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                <div wire:loading wire:target="cartItems" class="col-md-12 mt-8">
                                    <div class="w-100 d-flex justify-content-center align-items-center">
                                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                        <span class="text-dark-75 text-xl">Loading...</span>
                                    </div>
                                </div>
                                <div wire:loading.remove wire:target="cartItems" class="col-md-12">
                                    @if ($cartItems->isNotEmpty())
                                        <table
                                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                            <thead>
                                                <th>Item</th>
                                                <th class="whitespace-no-wrap">Total Amount</th>
                                            </thead>
                                            <tbody>
                                                @foreach ($cartItems as $cartItem)
                                                    <tr>
                                                        <td>
                                                            {{ $cartItem->item->name }}
                                                        </td>
                                                        <td>
                                                            @money($cartItem->total_amount ?? 0, 'PHP')
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @if(method_exists($cartItems, 'links'))
                                            <div class="d-flex justify-content-center">
                                                {{ $cartItems->links() }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="w-100 d-flex justify-content-center">
                                            <div class="d-flex flex-col align-items-center">
                                                <span class="svg-icon svg-icon-primary svg-icon-5x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                                        <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <span class="text-md text-dark">No data found.</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 pr-0 pl-4 d-flex flex-col">
                <div class="card card-custom">
                    <div class="card-header flex-wrap">
                        <div class="card-title d-flex justify-content-between">
                            <h3 class="card-label">
                                Expenses
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                <div wire:loading wire:target="expenses" class="col-md-12 mt-8">
                                    <div class="w-100 d-flex justify-content-center align-items-center">
                                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                        <span class="text-dark-75 text-xl">Loading...</span>
                                    </div>
                                </div>
                                <div wire:loading.remove wire:target="expenses" class="col-md-12">
                                    @if ($expenses->isNotEmpty())
                                        <table
                                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                            <thead>
                                                <th>Supplier</th>
                                                <th>Amount</th>
                                            </thead>
                                            <tbody>
                                                @foreach ($expenses as $expense)
                                                    <tr>
                                                        <td>
                                                            @if($expense->supplier)
                                                                {{ $expense->supplier->name }}
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @money($expense->amount ?? 0, 'PHP')
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @if(method_exists($expenses, 'links'))
                                            <div class="d-flex justify-content-center">
                                                {{ $expenses->links() }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="w-100 d-flex justify-content-center">
                                            <div class="d-flex flex-col align-items-center">
                                                <span class="svg-icon svg-icon-primary svg-icon-5x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                                        <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <span class="text-md text-dark">No data found.</span>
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
    </div>
</div>
