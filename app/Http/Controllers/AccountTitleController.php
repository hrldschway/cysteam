<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountTitleRequest;
use App\Models\AccountTitle;
use Illuminate\Http\Request;

class AccountTitleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $accountTitles = AccountTitle::searchAccountTitles($request->get('accountTitle'))->latest()->paginate(15);

        $accountTitles->appends(['accountTitle' => $request->get('accountTitle')]);

        return view('account_title.index', compact('accountTitles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('account_title.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AccountTitleRequest $request)
    {
        $accountTitle = new AccountTitle($request->validated());

        $accountTitle->save();

        return redirect()->route('accountTitles.index')->withStatus('Account Title was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Http\Response
     */
    public function show(AccountTitle $accountTitle)
    {
        return view('account_title.show', compact('accountTitle'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Http\Response
     */
    public function edit(AccountTitle $accountTitle)
    {
        return view('account_title.edit', compact('accountTitle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Http\Response
     */
    public function update(AccountTitleRequest $request, AccountTitle $accountTitle)
    {
        $accountTitle->fill($request->validated());

        $accountTitle->save();

        return redirect()->route('accountTitles.index')->withStatus('Account Title was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return \Illuminate\Http\Response
     */
    public function destroy(AccountTitle $accountTitle)
    {
        $accountTitle->delete();

        return redirect()->route('accountTitles.index')->withStatus('Account Title was deleted!');
    }
}
