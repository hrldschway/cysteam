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
    public function index(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::whereNull('parent_id')->searchChartOfAccounts($request->get('searchChartOfAccount'))->paginate(15);

        $chartOfAccounts->appends(['searchChartOfAccount' => $request->get('searchChartOfAccount')]);

        return view('chart_of_account.index', compact('chartOfAccounts'));
    }

    public function treeView(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::whereNull('parent_id')->get();
        $tree ='<ul id="browser" class="filetree">
                    <li class="tree-view"></li>';
                    foreach ($chartOfAccounts as $chartOfAccount) {
                        $tree .="<li class='tree-view closed'>
                                    <a href='/chart-of-accounts/$chartOfAccount->id' class='tree-name'>$chartOfAccount->name</a>";
                        if(count($chartOfAccount->childrens)) {
                            $tree .=$this->childView($chartOfAccount);
                        }
                    }
        $tree .='<ul>';

        return view('chart_of_account.tree_view', compact('tree'));
    }

    public function childView($chartOfAccount){                 
            $html ='<ul>';
            foreach ($chartOfAccount->childrens as $arr) {
                if(count($arr->childrens)){
                $html .="<li class='tree-view closed'>
                            <a href='/chart-of-accounts/$arr->id' class='tree-name'>$arr->name</a>";
                        $html.= $this->childView($arr);
                    }else{
                        $html .="<li class='tree-view'><a href='/chart-of-accounts/$arr->id' class='tree-name'>$arr->name</a></li>";
                    }             
            }
            
            $html .="</ul>";
            return $html;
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
    public function show(Request $request,ChartOfAccount $chartOfAccount)
    {
        $accountTitles = ChartOfAccount::whereNotNull('parent_id')
                                    ->where('parent_id', $chartOfAccount->id)
                                    ->searchChartOfAccounts($request->get('searchAccountTitle'))
                                    ->paginate(15);

        $accountTitles->appends(['searchAccountTitle' => $request->get('searchAccountTitle')]);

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

        return redirect()->route('chartOfAccounts.show', $chartOfAccount->id)->withStatus('Chart Of Account was updated!');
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

    public function accountTitleCreate(ChartOfAccount $chartOfAccount)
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

    public function accountTitleEdit(ChartOfAccount $chartOfAccount, ChartOfAccount $accountTitle)
    {
        return view('chart_of_account.account_title.edit', compact('chartOfAccount', 'accountTitle'));
    }

    public function accountTitleUpdate(ChartOfAccountRequest $request, ChartOfAccount $chartOfAccount, ChartOfAccount $accountTitle)
    {
        $accountTitle->fill($request->validated());
        $accountTitle->parent_id = $chartOfAccount->id;
        $accountTitle->save();

        return redirect()->route('chartOfAccounts.show', $chartOfAccount->id)->withStatus('Account Title was updated!');
    }

    public function deleteAccountTitle(ChartOfAccount $chartOfAccount, ChartOfAccount $accountTitle)
    {
        $accountTitle->delete();

        return redirect()->route('chartOfAccounts.show', $chartOfAccount->id)->withStatus('Account Title was deleted!');
    }
}
