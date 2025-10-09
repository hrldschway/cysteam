<?php

namespace App\Http\Livewire\Cart;

use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\Cart;
use App\Models\CompanyDetail;
use App\Models\File;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ReceiptDetail extends Component
{
    public $cartId, $perPageChargeReceipt;
    public $selectedAdjustmentRequestId, $selectedFontId;
    public $availableFonts = [
        'DefaultClass' => 'Default',
        'fontSans' => 'Sans-serif',
        'fontCenturyGothic' => 'Century Gothic',
        'fontTimes' => 'Times New Roman',
        'fontCalibri' => 'Calibri',
        'fontCourier' => 'Courier'
    ];

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    protected function getCart(): Cart
    {
        return Cart::find($this->cartId);
    }

    protected function getSelectedReceipt(): Receipt
    {
        if ($adjustmentRequestReceipt = Receipt::where('receipts.receipt_type', AdjustmentRequest::class)
            ->where('receipts.receipt_id', $this->selectedAdjustmentRequestId)
            ->where('receipts.receipt_id', '!=', null)
            ->first()
        ) {
            return $adjustmentRequestReceipt;
        }
        return Receipt::where('cart_id', $this->cartId)
            ->orderByDesc('id')->first();
    }

    protected function getReceiptItems()
    {
        if ($selectedReceipt = $this->getSelectedReceipt()) {
            return $selectedReceipt->receiptItems()
                ->selectRaw("
                    DISTINCT
                        receipt_id,
                        booking_item_id,
                        item_id,
                        item_variant_id,
                        size_quantity,
                        quantity,
                        unit_of_measurement,
                        cost,
                        price,
                        final_price,
                        gross_profit,
                        item_discount,
                        is_item_discount_percentage,
                        cost_of_sales,
                        discount,
                        total_amount,
                        state,
                        receipt_date
                ")->get();
        }
        return collect();
    }

    protected function getAdjustmentRequests()
    {
        return AdjustmentRequest::select('id', 'amount')
            ->selectRaw("CONCAT(DATE_FORMAT(created_at, '%M %d, %Y'), ' (', document_type, ')') AS label")
            ->where(
                'adjustment_id',
                Adjustment::select('id')
                    ->where('transaction_type', Cart::class)
                    ->where('transaction_id', $this->cartId)
                    ->pluck('id')
                    ->first()
            )->where('is_done', true)->get();
    }

    protected function getSelectedFont()
    {
        return Cookie::get('selectedFont') ?? 'DefaultClass';
    }

    public function selectAdjustmentRequest(?int $adjustmentRequestId = null)
    {
        $this->selectedAdjustmentRequestId = $adjustmentRequestId;
        $this->selectedFontId = $this->getSelectedFont();
    }

    public function selectFont(string $fontId)
    {
        $this->selectedFontId = $fontId;
        Cookie::queue('selectedFont', $fontId, time() + (10 * 365 * 24 * 60 * 60));
        $this->dispatchBrowserEvent('set-font-class', ['fontId' => $fontId]);
    }

    public function mount(int $cartId, int $perPageChargeReceipt)
    {
        $this->cartId = $cartId;
        $this->perPageChargeReceipt = $perPageChargeReceipt ?? 19;
    }

    public function render()
    {
        $cart = $this->getCart();
        $receipt = $this->getSelectedReceipt();
        $receiptItems = $this->getReceiptItems();
        $receiptLogo = File::select('url')
            ->where('file_type', CompanyDetail::class)
            ->pluck('url')
            ->first();

        $subquery = DB::table('receipt_items')
            ->select(DB::raw('@cumulative_count := @cumulative_count + CEIL(CHAR_LENGTH(name) / 60) AS cumulative_count'))
            ->crossJoin(DB::raw('(SELECT @cumulative_count := 0) AS init'))
            ->join('items', 'items.id', 'receipt_items.item_id')
            ->whereIn(
                'receipt_items.id',
                ReceiptItem::selectRaw('MIN(id) AS id')
                    ->groupBy('item_id', 'size_quantity', 'unit_of_measurement')
                    ->where('receipt_id', $receipt->id)
                    ->pluck('id')
            );

        $totalReceiptItemsCount = (float) DB::table(
            DB::raw("({$subquery->toSql()}) as subquery")
        )
            ->mergeBindings($subquery)
            ->orderByDesc('cumulative_count')
            ->pluck('cumulative_count')
            ->first();

        $quotient = ceil($totalReceiptItemsCount / $this->perPageChargeReceipt);
        $range = range(1, $quotient);
        $receiptItemPages = collect($range);
        $receiptItemPages->all();
        $adjustmentRequests = $this->getAdjustmentRequests();

        return view('livewire.cart.receipt-detail', compact(
            'adjustmentRequests',
            'cart',
            'receipt',
            'receiptItems',
            'receiptLogo',
            'totalReceiptItemsCount',
            'receiptItemPages'
        ));
    }
}
