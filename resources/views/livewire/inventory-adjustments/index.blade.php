<div>
    <div class="row gutter-b">
        <div class="col-xl-3">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ formattedNumber($totalBadStock, 3) }}</div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">Bad Stocks</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-exclamation text-success icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="col-xl-3">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ formattedNumber($totalBreakages, 3) }}</div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">Breakages</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-close text-warning icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="col-xl-3">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ formattedNumber($totalLosses, 3) }}</div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">Losses</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon2-magnifier-tool text-primary icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="col-xl-3">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ formattedNumber($totalObsolete, 3) }}</div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">Obsoletes</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon2-box-1 text-primary icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title d-flex justify-content-between">
                    <h3 class="card-label">
                        Inventory Adjustments
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('inventoryAdjustments.export', 
                        ['adjustmentType' => $adjustmentType, 'startDate' => $this->startDate, 'endDate' => $this->endDate])}}"
                        class="btn btn-sm btn-primary mr-2">
                        <i class="la la-download"></i>
                        Export
                    </a>
                    <button class="btn btn-sm btn-primary"
                    wire:click="$emit('openModal', 'inventory-adjustments.form')">
                        <i class="flaticon-add icon-md"icon-md"></i>
                        Create Inventory Adjustment
                    </button>
                </div>
            </div>
      
            <div class="card-body pt-5">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12 px-0 d-flex">
                            <div class="col-md-6 pr-2 pl-0">
                                <div class="form-group mb-0">
                                    <div class="input-group">
                                        <input wire:model="search" type="text" class="form-control"
                                            placeholder="Search for..." />
                                        <div class="input-group-append">
                                            <button class="btn btn-secondary" type="submit">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 pr-0 pl-2">
                                <div wire:ignore>
                                    <div class="input-group d-flex flex-nowrap">
                                        <select wire:model="adjustmentType" name="adjustment-type" id="adjustment-type"
                                            class="form-control searchable-select">
                                            <option value="All">
                                                All
                                            </option>
                                            @foreach ($adjustmentTypes as $adjustmentType)
                                                <option value="{{ $adjustmentType }}">
                                                    {{ $adjustmentType }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="input-group-append">
                                            <span class="input-group-text" type="submit">
                                                Adjustment Type <i class="la la-filter"></i>
                                            </span>
                                        </div>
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
                            @if ($inventoryAdjustments->isNotEmpty())
                                <table
                                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Date</th>
                                            <th>Quantity</th>
                                            <th>Adjustment Type</th>
                                            <th>Transaction Type</th>
                                            <th>Employee</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($inventoryAdjustments as $inventoryAdjustment)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-40 symbol-light-success mr-3">
                                                            <div class="symbol-label text-sm">
                                                                {{ getNameInitials($inventoryAdjustment->item->name) }}
                                                            </div>
                                                        </div>
                                                        <div class="d-flex flex-col line-height-md">
                                                            <a href="{{ route('items.show', $inventoryAdjustment->item->id) }}">
                                                                {{ $inventoryAdjustment->item->name }}
                                                            </a>
                                                            <span class="text-dark-50 text-sm">
                                                                {{ $inventoryAdjustment->item->item_code }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-left">
                                                        <span class="line-height-sm d-block pb-2">
                                                            {{ date('F j, Y', strtotime($inventoryAdjustment->date)) }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-left">
                                                        <span class="line-height-sm d-block pb-2">
                                                            {{ formattedNumber($inventoryAdjustment->quantity, 3) }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-left">
                                                        <span class="line-height-sm d-block pb-2">
                                                            {{ $inventoryAdjustment->adjustment_type }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-left">
                                                        <span class="line-height-sm d-block pb-2">
                                                            {{ $inventoryAdjustment->transaction_type }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-left">
                                                        <span class="line-height-sm d-block pb-2">
                                                            {{ $inventoryAdjustment->user->name }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="text-right">
                                                    <div class="d-flex justify-content-end align-items-center">
                                                        <a href="{{ route('inventoryAdjustments.show', $inventoryAdjustment->id) }}"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View inventory adjustment details" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                    <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if(method_exists($inventoryAdjustments, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $inventoryAdjustments->links() }}
                                    </div>
                                @endif
                            @else
                                @if ($search)
                                    <div class="w-100 d-flex justify-content-center">
                                        <div class="d-flex flex-col align-items-center">
                                            <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                                    <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                            <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-12 d-flex py-10">
                                        <div class="col-xl-6">
                                            <div class="d-flex justify-content-center">
                                                <img src="{{ asset('images/svg/inventories.svg') }}" />
                                            </div>
                                        </div>
                                        <div class="col-xl-6 d-flex align-items-center">
                                            <div class="">
                                                <div class="text-justify">
                                                    <span class="text-xl">                
                                                        Inventory adjustments are increases or decreases made in 
                                                        inventory to account for theft, loss, breakages, and errors 
                                                        in the amount or number of items received.
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#adjustment-type').on('change', function(e) {
                @this.set('adjustmentType', e.target.value);
            });
        })
    </script>
@endpush