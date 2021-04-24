<div>
    @if ($summary != 1)
        <div class="card-toolbar text-right font-weight-bolder m-2 offset-md-4 d-flex justify-content-end no-printme">
            <button wire:click="receiptGroupSummary()" type="submit" class="btn-primary py-3.5 px-4 mt-3 rounded font-weight-bolder align-self-end d-flex">
                Summary
            </button>
        </div>
    @else
        <div class="row justify-content-end no-printme">
            <div class="col-md-10">
                <div class="">
                    <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();"><i class="icon-xl la la-receipt"></i>
                        Print
                    </button>
                </div>
            </div>
        </div>

        <div class="card-toolbar text-right font-weight-bolder m-2 offset-md-4 d-flex no-printme">
            <button wire:click="return()" type="submit" class="btn-primary py-3.5 px-4 mt-3 rounded font-weight-bolder align-self-end d-flex ml-3 no-printme">
                Back
            </button>
        </div>
    @endif
    
    @if ($items)
        @include('reports.details.receipt_group_summary')
    @else
        <div class="card card-custom mb-10 mt-5">
            <div class="card-body">
                <div class="card-title">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>
        
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Search</span>
                        </div>

                        @if (!empty($search))
                            <div class="col-md-12">
                                <!--begin: Datatable-->
                                <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th>Receipt Number</th>
                                            <th>Customer</th>
                                            <th class="text-center">DR/SI No.</th>
                                        </tr>
                                    </thead>
            
                                    <tbody>
                                        @foreach($carts as $cart)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <input type="checkbox" wire:model="selectedReceipts" value="{{ $cart->id }}" class="form-checkbox h-6 w-6 text-green-500 mr-3">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                <a href="{{ route('reports.receiptDetail', $cart->id) }}" target="_blank">
                                                                    {{ $cart->reference_number }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
            
                                                <td class="text-center">
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    {{ $cart->customer->company }} 
                                                                    @if (!empty($cart->customer->personnel_name))
                                                                        - ({{ $cart->customer->personnel_name }}) 
                                                                    @elseif (!empty($cart->customer->extension_name))
                                                                        - ({{ $cart->customer->extension_name }})
                                                                    @endif
                                                                </a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
            
                                                <td class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($cart->dr_number)
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $cart->dr_number }} (DR No.)
                                                            </span>
                                                        @elseif ($cart->si_number)
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $cart->si_number }} (SI No.)
                                                            </span>
                                                        @else
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                No DR/SI No. attached
                                                            </span>
                                                        @endif
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <!--end: Datatable-->
            
                                @if(method_exists($carts, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $carts->links() }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-custom mb-10 mt-5">
            <div class="card-body">
                <div>
                    <h5>Receipts</h5>
                </div>
                
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Receipt Number</th>
                                        <th>Customer</th>
                                        <th class="text-center">DR/SI No.</th>
                                        <th></th>
                                    </tr>
                                </thead>
        
                                <tbody>
                                    @foreach($receipts as $cart)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('reports.receiptDetail', $cart->id) }}" target="_blank">
                                                                {{ $cart->reference_number }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
        
                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $cart->customer->company }} 
                                                                @if (!empty($cart->customer->personnel_name))
                                                                    - ({{ $cart->customer->personnel_name }}) 
                                                                @elseif (!empty($cart->customer->extension_name))
                                                                    - ({{ $cart->customer->extension_name }})
                                                                @endif
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
        
                                            <td class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if ($cart->dr_number)
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cart->dr_number }} (DR No.)
                                                        </span>
                                                    @elseif ($cart->si_number)
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cart->si_number }} (SI No.)
                                                        </span>
                                                    @else
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            No DR/SI No. attached
                                                        </span>
                                                    @endif
                                                </span>
                                            </td>
    
                                            <td class="text-center">
                                                <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="View details" target="_blank">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!--end: Datatable-->
        
                            @if(method_exists($carts, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $carts->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
