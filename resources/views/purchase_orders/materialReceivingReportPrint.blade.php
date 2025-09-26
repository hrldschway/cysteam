@extends('layouts.admin')

@section('title', 'Purchase Order Report')

@section('breadcrumb-items')
    <div class="flex no-printme">
        <li class="breadcrumb-item">
            <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" class="text-primary">
                Purchase Order Details
            </a>
        </li>
        <li class="breadcrumb-item">
            <a class="text-muted">
                Purchase Order Report
            </a>
        </li>
    </div>
@endsection

@section('content')
    <div class="w-100 d-flex justify-content-end">
        <x-font-family />
    </div>
    <div class="DefaultClass" id="font">
        <div class="card card-custom">
            <div class="card-body">
                <div class="d-flex flex-col align-items-center justify-content-start">
                    <div class="w-100 d-flex justify-content-center">
                        <img src="{{ config('company.logo') }}" alt="" style="height: 100px; width: 180px">
                    </div>
                    <h1 class="text-dark mt-5 font-weight-bolder">
                        Material Receiving Report
                    </h1>
                    <div class="w-100 border-2 p-2 border-dark d-flex mt-4">
                        <div class="d-flex flex-col mr-5" style="width: 65%">
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Supplier ID:
                                </span>
                                <span class="text-md text-default">
                                    {{ $purchaseOrder->supplier_id }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Supplier:
                                </span>
                                <span class="text-md text-default">
                                    {{ object_get($purchaseOrder->supplier, 'name') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    TIN Number:
                                </span>
                                <span class="text-md text-default">
                                    {{ object_get($purchaseOrder->supplier, 'tin') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Terms:
                                </span>
                                <span class="text-md text-default">
                                    {{ object_get($purchaseOrder->supplier, 'terms') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2" style="line-height: 18px">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Receiving Warehouse:
                                </span>
                                <span class="text-md text-default"></span>
                            </div>
                        </div>
                        <div class="d-flex flex-col" style="width: 35%">
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    Batch Number:
                                </span>
                                <span class="text-md text-default"></span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    MRR Date:
                                </span>
                                <span class="text-md text-default">
                                    {{ date('F j, Y') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    Invoice Date:
                                </span>
                                <span class="text-md text-default">
                                    {{ date('F j, Y') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">Invoice
                                    Number</span>
                                <span class="text-md text-default">{{ $purchaseOrder->invoice_number }}</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">DR Number:</span>
                                <span class="text-md text-default"></span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">DR Date:</span>
                                <span class="text-md text-default"></span>
                            </div>
                        </div>
                    </div>
                    <div class="border-2 border-dark mt-5 w-100" style="min-height: 700px">
                        <table class="w-100">
                            <thead>
                                <th class="border-end border-b-2 border-dark text-left">QTY</th>
                                <th class="border-end border-b-2 border-dark text-left">UOM</th>
                                <th class="border-end border-b-2 border-dark text-center">Item Description</th>
                                <th class="border-end border-b-2 border-dark text-right">Unit Cost</th>
                                <th class="border-end border-b-2 border-dark text-right">Total</th>
                                <th class="border-end border-b-2 border-dark text-right">MR#</th>
                                <th class="border-end border-b-2 border-dark text-right">PR#</th>
                                <th class="border-end border-b-2 border-dark text-right">PO#</th>
                            </thead>
                            <tbody>
                                @foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem)
                                    <tr class="text-lg">
                                        <td class="text-left">{{ $purchaseOrderItem->quantity }}</td>
                                        <td class="text-left">{{ $purchaseOrderItem->item->unit_of_measurement }}</td>
                                        <td class="text-left">{{ $purchaseOrderItem->item->name }}</td>
                                        <td class="text-right">{{ $purchaseOrderItem->discounted_price }}</td>
                                        <td class="text-right">{{ $purchaseOrderItem->amount }}</td>
                                        <td class="text-right">{{ $purchaseOrder->purchase_request_id }}</td>
                                        <td class="text-right"></td>
                                        <td class="text-right">{{ $purchaseOrder->purchase_order_no }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="w-100 d-flex align-items-start mt-5">
                        <div class="d-flex flex-col mr-10" style="width: 60%">
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 15%">End User</span>
                                <span class="text-md text-default" style="min-width: 85%">Cardinal Agri Products
                                    Incorporated : Integrated Coconut Facility Cardinal Agri Products Incorporated :
                                    Integrated Coconut Facility Cardinal Agri Products Incorporated : Integrated Coconut
                                    Facility</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 15%">Remarks</span>
                                <span class="text-md text-default" style="min-width: 85%">FOR TAISHE FABRICATION USE.
                                    RECEIVED LOCATION CEBU PLANT</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-lg text-dark font-weight-bolder mr-2">Vat:</span>
                            <div class="d-flex flex-col w-150 text-right" style="min-width: 100px">
                                <span class="text-lg text-default font-weight-bold">N/A</span>
                                <span class="text-lg text-default font-weight-bold border-b border-dark">N/A</span>
                                <span class="text-lg text-default font-weight-bold">N/A</span>
                            </div>
                        </div>
                    </div>
                    <div class="w-100 d-flex justify-content-between mt-5 border-2 border-dark px-2 py-5">
                        <div class="d-flex flex-col align-items-center" style="width: 200px">
                            <span class="text-lg border-b border-dark text-center w-100" style="color: #aaa">
                                {{ object_get($preparedBy, 'name') }}
                            </span>
                            <span class="text-dark text-lg font-weight-bold">
                                {{ object_get($preparedBy, 'type') }}
                            </span>
                        </div>
                        <div class="d-flex flex-col align-items-center" style="width: 200px">
                            <span class="text-lg border-b border-dark text-center w-100" style="color: #aaa">
                                {{ object_get($checkedBy, 'name') }}
                            </span>
                            <span class="text-dark text-lg font-weight-bold">
                                {{ object_get($checkedBy, 'type') }}
                            </span>
                        </div>
                        <div class="d-flex flex-col align-items-center" style="width: 200px">
                            <span class="text-lg border-b border-dark text-center w-100" style="color: #aaa">
                                {{ object_get($approvedBy, 'name') }}
                            </span>
                            <span class="text-dark text-lg font-weight-bold">
                                {{ object_get($approvedBy, 'type') }}
                            </span>
                        </div>
                    </div>
                    <div class="w-100 d-flex mt-5">
                        <span class="text-md text-dark font-weight-bold mr-2">
                            Print Date & Time:
                        </span>
                        <span class="text-md" style="color: #aaa">
                            {{ $currentDateAndTime }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-12">
            <button type="button" class="btn btn-primary font-weight-bold float-right mr-2" onclick="window.print();">
                <i class="icon-xl la la-receipt"></i> Print
            </button>
        </div>
    </div>
@endsection
