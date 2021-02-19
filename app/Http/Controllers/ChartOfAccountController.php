<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChartOfAccountRequest;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $chartOfAccounts = ChartOfAccount::whereNull('parent_id')->get();

        return view('chart_of_account.index', compact('chartOfAccounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('chart_of_account.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ChartOfAccountRequest $request)
    {
        $chartOfAccount = new ChartOfAccount($request->validated());
        $chartOfAccount->save();

        return redirect()->route('chartOfAccounts.index')->withStatus('Chart Of Account was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function show(ChartOfAccount $chartOfAccount)
    {
        $accountTitles = ChartOfAccount::whereNotNull('parent_id')
                                    ->where('parent_id', $chartOfAccount->id)
                                    ->paginate(15);

        return view('chart_of_account.show', compact('chartOfAccount', 'accountTitles'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function edit(ChartOfAccount $chartOfAccount)
    {
        return view('chart_of_account.edit', compact('chartOfAccount'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function update(ChartOfAccountRequest $request, ChartOfAccount $chartOfAccount)
    {
        $chartOfAccount->fill($request->validated())->save();

        return redirect()->route('chartOfAccounts.show', compact('chartOfAccount'))->withStatus('Chart Of Account was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function destroy(ChartOfAccount $chartOfAccount)
    {
        $chartOfAccount->delete();

        return redirect()->route('chartOfAccounts.index')->withStatus('Chart Of Account was deleted!');
    }

    public function accountTitleForm(ChartOfAccount $chartOfAccount)
    {
        return view('chart_of_account.account_title.create', compact('chartOfAccount'));
    }

    public function accountTitleStore(ChartOfAccountRequest $request, ChartOfAccount $chartOfAccount)
    {
        $accountTitle = new ChartOfAccount($request->validated());
        $accountTitle->parent_id = $chartOfAccount->id;
        $accountTitle->save();

        return redirect()->route('chartOfAccounts.show', $chartOfAccount->id)->withStatus('Account Title was added!');
    }
}
