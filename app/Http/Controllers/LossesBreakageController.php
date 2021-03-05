<?php

namespace App\Http\Controllers;

use App\Enums\GeneralInventoryType;
use App\Enums\TransactionType;
use App\Http\Requests\LossesBreakageRequest;
use App\Models\Item;
use App\Models\LossesBreakage;
use App\Traits\GeneralInventorable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LossesBreakageController extends Controller
{
    use GeneralInventorable;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lossesBreakages = LossesBreakage::orderBy('date', 'desc')->searchLossesBreakages($request->get('searchLossesBreakage'))->paginate(15);

        $lossesBreakages->appends(['searchLossesBreakage' => $request->get('searchLossesBreakage')]);

        return view('losses_breakage.index', compact('lossesBreakages'));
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

        return view('losses_breakage.create', compact('transactionTypes', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LossesBreakageRequest $request)
    {
        $lossesBreakage = new LossesBreakage($request->validated());

        $lossesBreakage->date = Carbon::createFromFormat('m/d/Y', $request->date);

        $lossesBreakage->user_id = auth()->user()->id;

        $lossesBreakage->save();

        $this->generateGeneralInventory($lossesBreakage, GeneralInventoryType::CREDIT());

        return redirect()->route('lossesBreakages.index')->withStatus('Losses and Breakage was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LossesBreakage  $lossesBreakage
     * @return \Illuminate\Http\Response
     */
    public function show(LossesBreakage $lossesBreakage)
    {
        return view('losses_breakage.show', compact('lossesBreakage'));
    }
}
