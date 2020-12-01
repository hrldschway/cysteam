<?php

namespace App\Http\Controllers;

use App\Enums\StockAdjustmentTransaction;
use App\Enums\TradeType;
use App\Enums\Warehouse;
use App\Http\Requests\StockAdjustmentRequest;
use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\StockAdjustment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $transaction = 'all')
    {
        $this->authorize('viewAny', StockAdjustment::class);

        $transaction = ucwords(str_replace('-', ' ', $transaction));

        $stockAdjustmentTransactions = StockAdjustmentTransaction::getValues();

        $stockAdjustments = StockAdjustment::stockAdjustments($transaction, $request->get('searchStockAdjustment'))->paginate(15);

        $stockAdjustments->appends(['transaction' => $transaction, 'searchStockAdjustment' => $request->get('searchStockAdjustment')]);

        return view('stock_adjustment.index', compact('stockAdjustments', 'transaction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', StockAdjustment::class);

        $transactions = StockAdjustmentTransaction::getValues();

        $medicines = Medicine::all('id', 'name');

        return view('stock_adjustment.create', compact('transactions', 'medicines'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StockAdjustmentRequest $request)
    {
        $this->authorize('create', StockAdjustment::class);

        $stockAdjustment = new StockAdjustment($request->validated());

        $medicine = $stockAdjustment->medicine;

        $inventories = $medicine->inventories;

        if ($stockAdjustment->transaction == StockAdjustmentTransaction::RETURN || $stockAdjustment->transaction == StockAdjustmentTransaction::TRUCKING) {
            $inventory = new Inventory;
            $inventory->medicine_id = $request->medicine_id;
            $inventory->purchase_price = 0;
            $inventory->cost_price = 0;
            $inventory->trade_type = TradeType::WHOLESALE;
            $inventory->quantity = $request->quantity;
            $inventory->warehouse = Warehouse::PUERTO_PRINCESA;
            $inventory->purchase_date = Carbon::now();
            $inventory->user()->associate($request->user())->save();
        } elseif (($stockAdjustment->transaction == StockAdjustmentTransaction::DAMAGE || $stockAdjustment->transaction == StockAdjustmentTransaction::LOSS)) {
            $quantity = $stockAdjustment->quantity;

            foreach ($inventories as $inventory) {
                if ($inventory->quantity >= $quantity) {
                    $removeQuantity = $inventory->quantity - $quantity;
                    $quantity = 0;
                } else {
                    $removeQuantity = 0;
                    $quantity = $quantity - $inventory->quantity;
                }

                $inventory->quantity = $removeQuantity;
                $inventory->save();

                if ($quantity === 0) {
                    continue;
                }
            }
        }

        $stockAdjustment->save();

        return redirect()->route('stockAdjustments.index', 'all')->withStatus('Stock Adjustment was saved!');
    }
}
