<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryWithdrawalRequest;
use App\Models\Employee;
use App\Models\InventoryWithdrawal;
use App\Traits\InventoryWithdrawalItemTrait;
use Illuminate\Http\Request;

class InventoryWithdrawalController extends Controller
{
    use InventoryWithdrawalItemTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('inventory_withdrawal.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employees = Employee::all();

        return view('inventory_withdrawal.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InventoryWithdrawalRequest $request)
    {
        $inventoryWithdrawal = new InventoryWithdrawal($request->validated());
        $inventoryWithdrawal->save();

        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory withdrawal was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function show(InventoryWithdrawal $inventoryWithdrawal)
    {
        return view('inventory_withdrawal.show', compact('inventoryWithdrawal'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function edit(InventoryWithdrawal $inventoryWithdrawal)
    {
        $employees = Employee::all();

        return view('inventory_withdrawal.edit', compact('inventoryWithdrawal', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function update(InventoryWithdrawalRequest $request, InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventoryWithdrawal->fill($request->validated())->save();

        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory withdrawal was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function destroy(InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventoryWithdrawal->delete();

        return redirect()->route('inventoryWithdrawals.index')->withStatus('Inventory withdrawal was deleted!');
    }

    public function submit(InventoryWithdrawal $inventoryWithdrawal)
    {
        if ($inventoryWithdrawal->is_submitted) {
            return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('This was already submitted.');
        }

        // $this->createPayableTransaction($expense, $expense->supplier->payable->id, $expense->amount, 'add');

        // $this->withdrawItem($inventoryWithdrawal);

        
        $response = json_decode($this->withdrawItem($inventoryWithdrawal)->content(), true);
        
        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->with($response['type'], $response['message']);

        // $inventoryWithdrawal->is_submitted = 1;
        // $inventoryWithdrawal->save();

        // return redirect()->route('expenses.show', $expense->id)->withStatus('Success!');
    }
}
