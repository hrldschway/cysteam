<div>
    <div class="w-100 d-flex justify-content-end">
        <x-font-family />
    </div>
    <div class="DefaultClass" id="font">
        <div class="card card-custom">
            <div class="card-body">
                <!-- begin: Invoice-->
                <div class="d-flex align-items-center justify-content-between printme mb-5">
                    @if ($companyLogo)
                        <img src="{{ $companyLogo }}" style="height: 100px; width: auto">
                    @endif
                    <div>
                        <h1 class="text-center text-uppercase" style="font-weight: 600;">
                            Purchase Order
                        </h1>
                    </div>
                </div>
                <div class="d-flex justify-content-between p-2">
                    <div class="d-flex justify-content-between">
                        <div class=" d-flex justify-content-between">
                            <div class="d-flex flex-col justify-content-between">
                                <span class="text-left font-weight-bold fs-lg">
                                    Address:
                                </span>
                                <span class="text-left font-weight-bold fs-lg">
                                    Tel No:
                                </span>
                                <span class="text-left font-weight-bold fs-lg">
                                    Mobile No:
                                </span>
                                <span class="text-left font-weight-bold fs-lg">
                                    Email Address:
                                </span>
                            </div>

                            <div class="d-flex flex-col justify-content-between">
                                <span class="text-left fs-lg ml-5">
                                    {{ companyDetails('ADDRESS') }}
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ companyDetails('TELEPHONE_NO') }}
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ companyDetails('MOBILE_NO') }}
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ companyDetails('EMAIL') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div class=" d-flex justify-content-between">
                            <div class="d-flex flex-col justify-content-between">
                                <span class="text-right font-weight-bold fs-lg">
                                    Date:
                                </span>
                                <span class="text-right font-weight-bold fs-lg">
                                    Purchase Order No:
                                </span>
                                <span class="text-right font-weight-bold fs-lg">
                                    Purchase Request No:
                                </span>
                                <span class="text-right font-weight-bold fs-lg">
                                    Terms:
                                </span>
                            </div>

                            <div class="d-flex flex-col justify-content-between">
                                <span class="text-left fs-lg ml-5">
                                    {{ date('F j, Y') }}
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ $purchaseOrder->purchase_order_no }}
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ $purchaseOrder->name }}
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ $purchaseOrder->terms }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <span class="fs-lg font-medium">Vendor</span>
                    <div class="d-flex justify-content-between">
                        <div class=" d-flex justify-content-between">
                            <div class="d-flex flex-col justify-content-between">
                                <span class="text-left font-weight-bold fs-lg">
                                    Company Name:
                                </span>
                                <span class="text-left font-weight-bold fs-lg">
                                    Address:
                                </span>
                                <span class="text-left font-weight-bold fs-lg">
                                    Phone Number:
                                </span>
                                <span class="text-left font-weight-bold fs-lg">
                                    Total Volume:
                                </span>
                                <span class="text-left font-weight-bold fs-lg">
                                    Total Weight:
                                </span>
                            </div>

                            <div class="d-flex flex-col justify-content-between">
                                <span class="text-left fs-lg ml-5">
                                    @if ($purchaseOrder->supplier && $purchaseOrder->supplier->name)
                                        {{ $purchaseOrder->supplier->name }}
                                    @endif
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    @if ($purchaseOrder->supplier && $purchaseOrder->supplier->address)
                                        {{ $purchaseOrder->supplier->address }}
                                    @endif
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    @if ($purchaseOrder->supplier && $purchaseOrder->supplier->contacts)
                                        {{ $purchaseOrder->supplier->contacts }}
                                    @endif
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ $purchaseOrder->volume ? number_format($purchaseOrder->volume, 2) : '-' }}
                                </span>
                                <span class="text-left fs-lg ml-5">
                                    {{ $purchaseOrder->weight ? number_format($purchaseOrder->weight, 2) : '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 mt-5 px-0">
                    <table class="table fs-lg">
                        <thead>
                            <tr>
                                <th class="fs-md">Quantity</th>
                                <th class="fs-md">UOM</th>
                                <th class="fs-md">Description</th>
                                <th class="fs-md whitespace-no-wrap">Unit Price</th>
                                <th class="fs-md whitespace-no-wrap">Discount Rate</th>
                                <th class="fs-md">Discount</th>
                                {{-- <th class="fs-md whitespace-no-wrap">Discounted Price</th> --}}
                                <th class="text-right fs-md">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem)
                                <tr>
                                    <td>
                                        @foreach ($purchaseOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                {{ formattedNumber(object_get($size->pivot, 'total', 0), 3) }}
                                            </span>
                                        @endforeach

                                        @if ($purchaseOrderItem->piece_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                {{ formattedNumber($purchaseOrderItem->piece_quantity, 3) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @foreach ($purchaseOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                {{ $size->unit_of_measurement }}
                                            </span>
                                        @endforeach

                                        @if ($purchaseOrderItem->piece_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                PC
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-1 
                                                @if (!$purchaseOrderItem->item->brand) pt-3 @endif">
                                                {{ $purchaseOrderItem->item->name }}
                                            </span>
                                            @if ($purchaseOrderItem->item->brand)
                                                <span
                                                    class="label label-sm label-light-gray label-inline text-truncate">
                                                    {{ object_get($purchaseOrderItem->item->brand, 'name', null) }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @money($purchaseOrderItem->price ?? 0, 'PHP')
                                        </span>
                                    </td>

                                    <td>
                                        @php
                                            $discountedPrice = $purchaseOrderItem->price;
                                            if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts)) {
                                                foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                                    if ($supplierItemDiscount->is_percentage) {
                                                        $discountedPrice = $discountedPrice - $discountedPrice * ($supplierItemDiscount->discount / 100);
                                                        echo "Less $supplierItemDiscount->discount%: &nbsp; &nbsp; &nbsp; ₱" . number_format($discountedPrice, 4) . ' <br>';
                                                    } else {
                                                        $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                                        echo "Less $supplierItemDiscount->discount: &nbsp; &nbsp; &nbsp; ₱" . number_format($discountedPrice, 4);
                                                    }
                                                }
                                            }
                                        @endphp
                                    </td>

                                    <td>
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @money($purchaseOrderItem->discount ?? 0, 'PHP')
                                        </span>
                                    </td>

                                    {{-- <td>
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @money($purchaseOrderItem->discounted_price ?? 0, 'PHP')
                                        </span>
                                    </td> --}}

                                    <td class="text-right">
                                        @foreach ($purchaseOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($purchaseOrderItem->discounted_unit_price * $size->total_quantity ?? 0, 'PHP')
                                            </span>
                                        @endforeach

                                        @if ($purchaseOrderItem->piece_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($purchaseOrderItem->discounted_unit_price * $purchaseOrderItem->piece_quantity ?? 0, 'PHP')
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end align-items-center mt-5 mr-10">
                    <div class="d-flex p-2 border-top border-dark">
                        <h4 class="fs-lg font-weight-bold">
                            Total:
                        </h4>
                        <h4 class="fs-lg ml-5">
                            @money($purchaseOrder->total_ordered_amount ?? 0, 'PHP')
                        </h4>
                    </div>
                </div>
                <!-- end: Invoice-->
                <table class="border border-dark rounded" style="width: 400px">
                    <tr class="text-center">
                        <th class="fs-md">
                            Notes and Instructions:
                        </th>
                    </tr>
                    <tr class="border border-dark rounded" style="height: 100px">
                        <td class="p-2">
                            <textarea wire:model.lazy="notesAndInstruction" class="fs-lg" style="width: 100%; height: 215px; margin-bottom: 0; resize: none; outline:none"></textarea>
                        </td>
                    </tr>
                </table>
                <div class="mt-20">
                    <table class="w-100 text-center">
                        <tr>
                            <td class="w-25 px-5">
                                <div class="d-flex flex-col">
                                    <span class="fs-lg">
                                        {{ companyPurchaseOrderDetails('REQUESTED_BY') }}
                                    </span>
                                    <div class="border-b border-dark"></div>
                                    <span class="font-weight-bold fs-lg">
                                        Requested By
                                    </span>
                                </div>
                            </td>
                            <td class="w-25 px-5">
                                <div class="d-flex flex-col">
                                    <span class="fs-lg">
                                        {{ companyPurchaseOrderDetails('PREPARED_BY') }}
                                    </span>
                                    <div class="border-b border-dark"></div>
                                    <span class="font-weight-bold fs-lg">
                                        Prepared By
                                    </span>
                                </div>
                            </td>
                            <td class="w-25 px-5">
                                <div class="d-flex flex-col">
                                    <span class="fs-lg">
                                        {{ companyPurchaseOrderDetails('CHECKED_BY') }}
                                    </span>
                                    <div class="border-b border-dark"></div>
                                    <span class="font-weight-bold fs-lg">
                                        Checked By
                                    </span>
                                </div>
                            </td>
                            <td class="w-25 px-5">
                                <div class="d-flex flex-col">
                                    <span class="fs-lg">
                                        {{ companyPurchaseOrderDetails('APPROVED_BY') }}
                                    </span>
                                    <div class="border-b border-dark"></div>
                                    <span class="font-weight-bold fs-lg">
                                        Approved By
                                    </span>
                                </div>
                            </td>
                        </tr>
                    </table>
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
</div>

<style>
    .fs-lg {
        font-size: 18px !important;
    }

    .fs-md {
        font-size: 14px !important;
    }
</style>
