<div>
    <button wire:click="receiptGroupSummary()" type="submit" class="btn-primary py-3.5 px-4 mt-3 rounded font-weight-bolder align-self-end d-flex">
        Summary
    </button>

    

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
                    </div>
                </div>
                <div>
                    <h5>Select Receipts</h5>
                </div>
                
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Customer</th>
                                        <th class="text-center">Contact No</th>
                                    </tr>
                                </thead>
        
                                <tbody>
                                    @foreach($carts as $cart)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center" wire:ignore>
                                                    {{-- @if ($batchDelivery->id)
                                                        <input type="checkbox" wire:model="selectedDeliveries" value="{{ $cart->id }}" class="form-checkbox h-6 w-6 text-red-500 mr-3">
                                                    @else --}}
                                                        <input type="checkbox" wire:model="selectedReceipts" value="{{ $cart->id }}" class="form-checkbox h-6 w-6 text-green-500 mr-3">
                                                    {{-- @endif --}}
                                                    
                                                    {{-- @if($delivery->customer && (method_exists($delivery->customer, 'thumbnails') && $delivery->customer->thumbnails()->isNotEmpty()))
                                                        <img src="{{ $delivery->customer->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($delivery->customer->company, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif --}}
                                                    {{-- <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('customers.show', $delivery->customer->id) }}">
                                                                {{ $delivery->customer->company }} - ({{ $delivery->customer->personnel_name }})
                                                            </a>
                                                        </span>
                                                    </div> --}}
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="">
                                                                {{ $cart->reference_number }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
        
                                            <td class="text-center">
                                                {{-- @if($delivery->deliverer)
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                <a href="{{ route('users.show', $delivery->deliverer->id) }}">
                                                                    {{ $delivery->deliverer->name }}
                                                                </a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif --}}
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="">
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
                                                    {{ $cart->customer->contact_number }}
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
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
