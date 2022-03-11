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
