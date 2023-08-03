<?php

namespace App\Http\Controllers;

use App\Enums\ChartOfAccountModule;
use App\Http\Requests\ChartOfAccountRequest;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChartOfAccountController extends Controller
{
    // Todo: check this implementation https://stackoverflow.com/questions/24811611/build-tree-from-parent-id-id-table-structure
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::all();

        return $chartOfAccounts->isEmpty() ? view('chart_of_account.empty') : view('chart_of_account.index'); 
    }

    public function overview()
    {
        return view('accounting.chart-of-accounts.index');
    }

    public function treeView(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::whereNull('parent_id')->get();
        $tree ='<ul id="browser" class="filetree">';

        foreach ($chartOfAccounts as $chartOfAccount) {
            $tree .="<li class='tree-view'>
                                    <a href='/chart-of-accounts/$chartOfAccount->id' class='tree-name'>
										$chartOfAccount->code - $chartOfAccount->name
									</a>";
            if (count($chartOfAccount->children)) {
                $tree .=$this->childView($chartOfAccount);
            }
        }

        $tree .='<ul>';

        return view('chart_of_account.tree_view', compact('tree'));
    }

    public function childView($chartOfAccount)
    {
        $html ='<ul>';
        foreach ($chartOfAccount->children as $arr) {
            if (count($arr->children)) {
                $html .= "<li class='tree-view'>
								<a href='/chart-of-accounts/$arr->id' class='tree-name'> 
									$arr->code - $arr->name
								</a>
							</li>";
                $html .= $this->childView($arr);
            } else {
                $html .= "<li class='tree-view'>
								<a href='/chart-of-accounts/$arr->id' class='tree-name'>
									$arr->code - $arr->name
								</a>
							</li>";
            }
        }
        $html .= "</ul>";

        return $html;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $modules = ChartOfAccountModule::getValues();

        return view('chart_of_account.create', compact('modules'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ChartOfAccountRequest $request)
    {
        $this->validateModule($request);

        $previousCoa = ChartOfAccount::where('parent_id', null)->latest()->first();
        
        $chartOfAccount = new ChartOfAccount($request->validated());
        $chartOfAccount->code = str_pad(1, 2, '0', STR_PAD_LEFT);
        
        if ($previousCoa) {
            $chartOfAccount->code = str_pad($previousCoa->code + 1, 2, '0', STR_PAD_LEFT);
        }

        $chartOfAccount->save();

        return redirect()->route('chartOfAccounts.show', $chartOfAccount->id)->withStatus('Chart Of Account was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, ChartOfAccount $chartOfAccount)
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
        $modules = ChartOfAccountModule::getValues();

        return view('chart_of_account.edit', compact('chartOfAccount', 'modules'));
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
        $this->validateModule($request);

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
        $modules = ChartOfAccountModule::getValues();

        return view('chart_of_account.account_title.create', compact('chartOfAccount', 'modules'));
    }

    public function accountTitleStore(ChartOfAccountRequest $request, ChartOfAccount $chartOfAccount)
    {
        $this->validateModule($request);

        $accountTitle = new ChartOfAccount($request->validated());
        $accountTitle->parent_id = $chartOfAccount->id;
        $accountTitle->code = $chartOfAccount->code . '-' . str_pad(1, 2, '0', STR_PAD_LEFT);

        if ($chartOfAccount->children->isNotEmpty()) {
            $previousAccountTitle = $chartOfAccount->children()->latest()->first();
            $code = explode('-', $previousAccountTitle->code);
            
            $accountTitle->code = $chartOfAccount->code . '-' . str_pad(intval(last($code)) + 1, 2, '0', STR_PAD_LEFT);
        }

        $accountTitle->save();

        return redirect()->route('chartOfAccounts.show', $chartOfAccount->id)->withStatus('Account Title was added!');
    }

    public function accountTitleEdit(ChartOfAccount $chartOfAccount, ChartOfAccount $accountTitle)
    {
        $modules = ChartOfAccountModule::getValues();

        return view('chart_of_account.account_title.edit', compact('chartOfAccount', 'accountTitle', 'modules'));
    }

    public function accountTitleUpdate(ChartOfAccountRequest $request, ChartOfAccount $chartOfAccount, ChartOfAccount $accountTitle)
    {
        $this->validateModule($request);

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

    public function validateModule($request)
    {
        if ($request->module == ChartOfAccountModule::PURCHASE_ORDER) {
            $chart = ChartOfAccount::where('module', ChartOfAccountModule::PURCHASE_ORDER)->count();
            
            if ($chart) {
                Validator::make($request->all(), [
                    'module' => ['bail', 'required', $request->_method == 'PUT' 
                                ? 'unique:chart_of_accounts,module,' . $request->chartOfAccount->id
                                : 'unique:chart_of_accounts,module'],
                ])->validate();
            }
        }
    }

    public function parentChartOfAccounts(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
            ->orWhere('is_archived', 0);
    
        $chartOfAccounts->select('id')
            ->selectRaw("CONCAT(code, ' ', name) AS text");
    
        if ($request->search) {
            $chartOfAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }
    
        $chartOfAccounts = $chartOfAccounts->paginate(5);
    
        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function childlessChartOfAccounts(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::where('is_archived', 0)
            ->whereDoesntHave('children');
    
        $chartOfAccounts->select('id')
            ->selectRaw('name as text');
    
        if ($request->search) {
            $chartOfAccounts->where('name', 'LIKE', '%' . $request->search . '%');
        }
    
        $chartOfAccounts = $chartOfAccounts->paginate(5);
    
        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }
}
