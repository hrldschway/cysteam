@extends('layouts.admin_noside')

@section('title', 'Sales By Item')

@section('showDateFilter', false)

@section('content')
<div class="row">
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
            <h3 class="card-label">
                Sales By Item
            </h3>
            </div>
            <div class="d-flex justify-content-end">
                <a class="btn btn-primary my-auto float-right" href=" {{ route('reports.exportSalesPerItem', ['item' => $item->id, 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                        <input type="text" class="form-control" name="searchQuery" value="{{ request()->searchQuery }}"
                            placeholder="Search for..." />

                        <input type="hidden" name="filter" value="{{ request()->filter }}">
                        <input type="hidden" name="start" value="{{ request()->start }}">
                        <input type="hidden" name="end" value="{{ request()->end }}">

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
                    <div class="col-md-12 table-responsive">
                    @if($receiptItems->isNotEmpty())
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Item</th>
                                <th>Receipt Number</th>
                                <th>Customer</th>
                                <th>Quantity</th>
                                <th>Item Price</th>
                                <th>Gross Amount</th>
                                <th>Cost of Sale</th>
                                <th>Gross Profit</th>
                                <th>Discount</th>
                                <th>Total Sales</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($receiptItems as $receiptItem)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if ($receiptItem->item->thumbnails()->isNotEmpty())
                                            <img src="{{ $receiptItem->item->thumbnails()->first()->thumbnail_url }}"
                                        class="img-thumbnail text-center" style="height: 60px"
                                        alt="{{ $receiptItem->item->name }} image.">
                                        @else
                                        <div class="symbol symbol-60 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($receiptItem->item->name, 0, 3)) }}
                                            </div>
                                        </div>
                                    @endif

                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-md d-block pb-2">
                                            {{ $receiptItem->item->name }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            {{ $receiptItem->receipt->reference_number }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    {{ $receiptItem->receipt->customer->name }}
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            {{ $receiptItem->quantity * $receiptItem->size_quantity }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($receiptItem->price_with_tax ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money(($receiptItem->price_with_tax * ($receiptItem->quantity * $receiptItem->size_quantity)) ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($receiptItem->cost_of_sales ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($receiptItem->discount ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($receiptItem->gross_profit ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($receiptItem->total_amount ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                    @endif

                    @if(method_exists($receiptItems, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $receiptItems->links() }}
                    </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
