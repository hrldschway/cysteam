<table class="no-border">
    <tr class="text-center">
        <td class="no-border">
            <img src="{{ $companyLogo }}" style="width: 100%; height: 10%; margin: auto">
        </td>
    </tr>
    <tr>
        <td class="no-border">
            <h1 style="text-align: center; margin-top: 20px;">
                MATERIAL RECEIVING REPORT
            </h1>
        </td>
    </tr>
</table>

<table style="border: 1px solid #000; margin-top: 20px;">
    <tr>
        <td class="no-border" style="width: 65%; padding: 10px; vertical-align: top;">
            <table class="no-border" style="width: 100%;">
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">Supplier ID:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ $purchaseOrder->supplier_id }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">Supplier:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ object_get($purchaseOrder->supplier, 'name') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">TIN Number:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ object_get($purchaseOrder->supplier, 'tin') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">Terms:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ $purchaseOrder->terms ?? object_get($purchaseOrder->supplier, 'terms') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">Receiving Warehouse:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        &nbsp;
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">Due Date:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ $purchaseOrder->due_date_at ? Carbon\Carbon::parse($purchaseOrder->due_date_at)->format('F j, Y') : null }}
                    </td>
                </tr>
                @if ($purchaseOrder->transaction_number_type)
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">{{ $purchaseOrder->transaction_number_type }} Number:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ $purchaseOrder->transaction_number }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 35%; padding: 3px;">
                        <span class="purchase-order-info-label">{{ $purchaseOrder->transaction_number_type }} Date:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ $purchaseOrder->transaction_number_date->format('F j, Y') }}
                    </td>
                </tr>
                @endif
            </table>
        </td>
        <td class="border-left" style="width: 35%; padding: 10px; vertical-align: top;">
            <table class="no-border" style="width: 100%;">
                <tr>
                    <td class="no-border" style="width: 40%; padding: 3px;">
                        <span class="purchase-order-info-label">MRR Number:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ object_get($batchDetails, 'mrr_number') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 40%; padding: 3px;">
                        <span class="purchase-order-info-label">MRR Date:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ Carbon\Carbon::today()->format('F j, Y') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 40%; padding: 3px;">
                        <span class="purchase-order-info-label">Batch Number:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ $selectedBatchNumber }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 40%; padding: 3px;">
                        <span class="purchase-order-info-label">Invoice Date:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ object_get($payableTransaction, 'invoice_date') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 40%; padding: 3px;">
                        <span class="purchase-order-info-label">Invoice Number:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ object_get($payableTransaction, 'invoice_number') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 40%; padding: 3px;">
                        <span class="purchase-order-info-label">Bank:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ object_get($batchDetails, 'bank') }}
                    </td>
                </tr>
                <tr>
                    <td class="no-border" style="width: 40%; padding: 3px;">
                        <span class="purchase-order-info-label">Check No:</span>
                    </td>
                    <td class="no-border" style="padding: 3px;">
                        {{ object_get($batchDetails, 'check_number') }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table style="font-size: 10pt; margin-top: 10px;">
    <thead>
        <tr>
            <th class="no-vertical-border text-center" style="width: 8%;">
                QTY
            </th>
            <th class="no-vertical-border text-center" style="width: 8%;">
                UOM
            </th>
            <th class="no-vertical-border text-center" style="width: 30%;">
                Item Description
            </th>
            <th class="no-vertical-border text-center" style="width: 12%;">
                Unit Cost
            </th>
            <th class="no-vertical-border text-center" style="width: 12%;">
                Total
            </th>
            <th class="no-vertical-border text-center" style="width: 12%;">
                Received Date
            </th>
            <th class="no-vertical-border text-center" style="width: 8%;">
                PR#
            </th>
            <th class="no-vertical-border text-center" style="width: 10%;">
                PO#
            </th>
        </tr>
    </thead>

    <tbody>
        @foreach ($receiptEntryInventories as $receiptEntryInventory)
            <tr class="list_row">
                <td class="receipt-entry-inventory-row text-center">
                    {{ $receiptEntryInventory->quantity }}
                </td>
                <td class="receipt-entry-inventory-row text-center">
                    {{ App\Enums\UnitOfMeasurement::PIECE }}
                </td>
                <td class="receipt-entry-inventory-row text-left">
                    {{ $receiptEntryInventory->item->name }}
                </td>
                <td class="receipt-entry-inventory-row text-right">
                    {{ number_format($receiptEntryInventory->purchase_price ?? 0, 2) }}
                </td>
                <td class="receipt-entry-inventory-row text-right">
                    {{ number_format($receiptEntryInventory->total_amount ?? 0, 2) }}
                </td>
                <td class="receipt-entry-inventory-row text-center">
                    {{ $receiptEntryInventory->received_at ? $receiptEntryInventory->received_at->format('M j, Y') : 'N/A' }}
                </td>
                <td class="receipt-entry-inventory-row text-center">
                    {{ $purchaseOrder->purchase_request_id }}
                </td>
                <td class="receipt-entry-inventory-row text-center">
                    {{ $purchaseOrder->purchase_order_no }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="no-border" style="margin-top: 15px;">
    <tr>
        <td class="no-border" style="width: 15%">
            <span class="purchase-order-info-label">
                End User:
            </span>
        </td>
        <td class="no-border" style="width: 50%">
            {{ $endUser }}
        </td>
        <td class="no-border text-right" style="width: 10%">
            <strong>VAT:</strong>
        </td>
        <td class="no-border text-right" style="width: 15%">
            {{ number_format($receiptEntryInventoryWithoutVatAmount, 2) }}
        </td>
        <td class="no-border" style="width: 10%">
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 15%">
            <span class="purchase-order-info-label">
                Remarks:
            </span>
        </td>
        <td class="no-border text-left" style="width: 50%; vertical-align: text-top;" rowspan="3">
            {{ $remarks }}
        </td>
        <td class="no-border text-right" style="width: 10%">
            &nbsp;
        </td>
        <td class="no-border text-right" style="width: 15%; border-bottom: 1px solid #000;">
            {{ number_format($receiptEntryInventoryVatAmount, 2) }}
        </td>
        <td class="no-border" style="width: 10%">
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 65%" colspan="2">
            &nbsp;
        </td>
        <td class="no-border text-right" style="width: 10%">
            &nbsp;
        </td>
        <td class="no-border text-right" style="width: 15%">
            <strong>{{ number_format($receiptEntryInventoryTotalAmount, 2) }}</strong>
        </td>
        <td class="no-border" style="width: 10%">
        </td>
    </tr>
</table>

<table style="font-size: 15px; border: 1px solid #000; margin-top: 20px;">
    <tr style="padding: 24px;">
        <td style="width: 33.33%; padding: 20px 10px;" class="border-right text-center">
            @if ($preparedBy)
                {{ $preparedBy }}
            @else
                &nbsp;
            @endif
            <br><br>
            <hr style="margin: 10px 0; border: 1px solid #000;">
            <strong>Prepared By</strong>
        </td>
        <td style="width: 33.33%; padding: 20px 10px;" class="border-right text-center">
            @if ($checkedBy)
                {{ $checkedBy }}
            @else
                &nbsp;
            @endif
            <br><br>
            <hr style="margin: 10px 0; border: 1px solid #000;">
            <strong>Checked By</strong>
        </td>
        <td style="width: 33.33%; padding: 20px 10px;" class="text-center">
            @if ($approvedBy)
                {{ $approvedBy }}
            @else
                &nbsp;
            @endif
            <br><br>
            <hr style="margin: 10px 0; border: 1px solid #000;">
            <strong>Approved By</strong>
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 10px; padding-left: 10px;">
    <tfoot>
        <tr>
            <td class="no-border">
                <strong>Print Date & Time:</strong>
                <span class="print-date-time">
                    {{ $printDateTime }}
                </span>
            </td>
        </tr>
    </tfoot>
</table>
