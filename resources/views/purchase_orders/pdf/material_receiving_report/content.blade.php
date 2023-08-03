<table class="no-border">
    <tr class="text-center">
        <td class="no-border">
            <img src="{{ $companyLogo }}" style="width: 100%; height: 10%; margin: auto">
        </td>
    </tr>
    <tr>
        <td class="no-border">
            <h1 style="text-align: center">
                MATERIAL RECEIVING REPORT
            </h1>
        </td>
    </tr>
</table>

<table>
    <tr>
        <td class="no-border" style="width: 20%">
            <span class="purchase-order-info-label">
                Supplier ID:
            </span>
        </td>
        <td class="no-border" style="width: 40%">
            {{ Str::padLeft($purchaseOrder->supplier_id, 6, '0') }}
        </td>
        <td class="no-border" style="width: 18%">
            <span class="purchase-order-info-label">
                MRR Number:
            </span>
        </td>
        <td class="no-border" style="width: 22%">
            {{ object_get($batchDetails, 'mrr_number') }}
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 20%">
            <span class="purchase-order-info-label">
                Supplier:
            </span>
        </td>
        <td class="no-border" style="width: 40%">
            <span>
                {{ object_get($purchaseOrder->supplier, 'name') }}
            </span>
        </td>
        <td class="no-border" style="width: 18%">
            <span class="purchase-order-info-label">
                MRR Date:
            </span>
        </td>
        <td class="no-border" style="width: 22%">
            {{ Carbon\Carbon::today()->format('F j, Y') }}
        </td>
    </tr>

    <tr>
        <td class="no-border" class="no-border" style="width: 20%">
            <span class="purchase-order-info-label">
                TIN Number:
            </span>
        </td>
        <td class="no-border" class="no-border" style="width: 40%">
            <span>
                {{ object_get($purchaseOrder->supplier, 'tin') }}
            </span>
        </td>
        <td class="no-border" style="width: 18%">
            <span class="purchase-order-info-label">
                Batch Number:
            </span>
        </td>
        <td class="no-border" style="width: 22%">
            {{ Str::padLeft($selectedBatchNumber, 6, '0') }}
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 20%">
            <span class="purchase-order-info-label">
                Terms:
            </span>
        </td>
        <td class="no-border" style="width: 40%">
            <span>
                {{ $purchaseOrder->terms ?? object_get($purchaseOrder->supplier, 'terms') }}
            </span>
        </td>
        <td class="no-border" class="no-border" style="width: 18%">
            <span class="purchase-order-info-label">
                Invoice Date:
            </span>
        </td>
        <td class="no-border" class="no-border" style="width: 22%">
            {{ object_get($payableTransaction, 'invoice_at', false)
                ? Carbon\Carbon::parse($payableTransaction->invoice_at)->format('F j, Y')
                : null }}
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 20%">
            <span class="purchase-order-info-label">
                Receiving Warehouse:
            </span>
        </td>
        <td class="no-border" style="width: 40%">
            <span>

            </span>
        </td>
        <td class="no-border" style="width: 18%">
            <span class="purchase-order-info-label">
                Invoice Number:
            </span>
        </td>
        <td class="no-border" style="width: 22%">
            {{ object_get($payableTransaction, 'invoice_number') }}
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 20%">
            <span class="purchase-order-info-label">
                Due Date:
            </span>
        </td>
        <td class="no-border" style="width: 40%">
            <span>
                {{ $purchaseOrder->due_date_at ? Carbon\Carbon::parse($purchaseOrder->due_date_at)->format('F j, Y') : null }}
            </span>
        </td>
        <td class="no-border" style="width: 18%">
            <span class="purchase-order-info-label">
                Bank:
            </span>
        </td>
        <td class="no-border" style="width: 22%">
            <span>
                {{ object_get($batchDetails, 'bank') }}
            </span>
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 20%">
            @if ($purchaseOrder->transaction_number_type)
                <span class="purchase-order-info-label">
                    {{ $purchaseOrder->transaction_number_type }} Number:
                </span>
            @endif
        </td>
        <td class="no-border" style="width: 40%">
            @if ($purchaseOrder->transaction_number_type)
                {{ $purchaseOrder->transaction_number }}
            @endif
        </td>
        <td class="no-border" style="width: 18%">
            <span class="purchase-order-info-label">
                Check Number:
            </span>
        </td>
        <td class="no-border" style="width: 22%">
            <span>
                {{ object_get($batchDetails, 'check_number') }}
            </span>
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 20%">
            @if ($purchaseOrder->transaction_number_type)
                <span class="purchase-order-info-label">
                    {{ $purchaseOrder->transaction_number_type }} Date:
                </span>
            @endif
        </td>
        <td class="no-border" colspan="3" style="width: 40%">
            @if ($purchaseOrder->transaction_number_type)
                {{ $purchaseOrder->transaction_number_date->format('F j, Y') }}
            @endif
        </td>
    </tr>
</table>

<table style="font-size: 10pt; margin-top: 10px;">
    <thead>
        <tr>
            <th class="no-vertical-border text-center">
                QTY
            </th>
            <th class="no-vertical-border text-center">
                UOM
            </th>
            <th class="no-vertical-border text-center">
                Item Description
            </th>
            <th class="no-vertical-border text-center">
                Unit Cost
            </th>
            <th class="no-vertical-border text-center">
                Total
            </th>
            <th class="no-vertical-border text-center">
                MRR #
            </th>
            <th class="no-vertical-border text-center">
                PR #
            </th>
            <th class="no-vertical-border text-center">
                PO #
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
                <td class="receipt-entry-inventory-row text-center">
                    {{ $receiptEntryInventory->item->name }}
                </td>
                <td class="receipt-entry-inventory-row text-center">
                    {{ number_format($receiptEntryInventory->purchase_price, 2) }}
                </td>
                <td class="receipt-entry-inventory-row text-center">
                    {{ number_format($receiptEntryInventory->total_amount, 2) }}
                </td>
                <td class="receipt-entry-inventory-row text-center">
                    {{ $receiptEntryInventory->mrr_number ?? 'N/A' }}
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
            &nbsp;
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
        <td class="no-border text-left" style="width: 50%; vertical-align: text-top;" rowspan="5">
            {{ $remarks }}
        </td>
        <td class="no-border text-right" style="width: 10%">
            VAT:
        </td>
        <td class="no-border text-right" style="width: 15%">
            {{ number_format($receiptEntryInventoryVatAmount, 2) }}
        </td>
        <td class="no-border" style="width: 10%">
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 75%" colspan="3">
            &nbsp;
        </td>
        <td class="no-vertical-border no-bottom-border text-right" style="width: 15%">
            {{ number_format($receiptEntryInventoryTotalAmount, 2) }}
        </td>
        <td class="no-border" style="width: 10%">
        </td>
    </tr>
</table>

<table style="font-size: 15px;">
    <tr style="padding: 24px;">
        <td style="width: 25%; padding-left: 10px;" class="no-border text-center">
            @if ($preparedBy)
                {{ $preparedBy }}
            @else
                &nbsp;
            @endif
        </td>
        <td style="width: 12.5%" class="no-border">
        </td>
        <td style="width: 25%" class="no-border text-center">
            @if ($checkedBy)
                {{ $checkedBy }}
            @else
                &nbsp;
            @endif
        </td>
        <td style="width: 12.5%" class="no-border">
        </td>
        <td style="width: 25%" class="no-border text-center">
            @if ($approvedBy)
                {{ $approvedBy }}
            @else
                &nbsp;
            @endif
        </td>
    </tr>

    <tr>
        <td class="no-border text-center" style="width: 25%; padding-left: 10px;">
            <hr style="margin: 0;">
            <strong>Received By</strong>
        </td>
        <td class="no-border" style="width: 12.5%">

        </td>
        <td class="no-border text-center" style="width: 25%">
            <hr style="margin: 0;">
            <strong>Checked By</strong>
        </td>
        <td class="no-border" style="width: 12.5%">

        </td>
        <td class="no-border text-center" style="width: 25%">
            <hr style="margin: 0;">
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
