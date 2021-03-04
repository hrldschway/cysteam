<?php

namespace App\Http\Controllers;

use App\Enums\GeneralInventoryType;
use App\Enums\TransactionType;
use App\Http\Requests\LossesBrokerageRequest;
use App\Models\Item;
use App\Models\LossesBrokerage;
use App\Traits\GeneralInventorable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LossesBrokerageController extends Controller
{
    use GeneralInventorable;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lossesBrokerages = LossesBrokerage::orderBy('date', 'desc')->searchLossesBrokerages($request->get('searchLossesBrokerage'))->paginate(15);

        $lossesBrokerages->appends(['searchLossesBrokerage' => $request->get('searchLossesBrokerage')]);

        return view('losses_brokerage.index', compact('lossesBrokerages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $transactionTypes = TransactionType::getValues();

        $items = Item::all('id', 'name');

        return view('losses_brokerage.create', compact('transactionTypes', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LossesBrokerageRequest $request)
    {
        $lossesBrokerage = new LossesBrokerage($request->validated());

        $lossesBrokerage->date = Carbon::createFromFormat('m/d/Y', $request->date);

        $lossesBrokerage->user_id = auth()->user()->id;

        $lossesBrokerage->save();

        $this->generateGeneralInventory($lossesBrokerage, GeneralInventoryType::CREDIT());

        return redirect()->route('lossesBrokerages.index')->withStatus('Losses and Brokerage was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function show(LossesBrokerage $lossesBrokerage)
    {
        return view('losses_brokerage.show', compact('lossesBrokerage'));
    }
}
