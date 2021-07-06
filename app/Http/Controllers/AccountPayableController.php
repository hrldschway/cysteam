<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountPayableRequest;
use App\Models\AccountPayable;
use App\Models\Payable;
use App\Models\Supplier;
use App\Models\Vendor;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class AccountPayableController extends Controller
{
    use PayableTransactionTrait;
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $payable = Payable::find($request->payableId);

        $partner = null;

        if($payable) {
            switch ($payable->partner_type) {
                case Vendor::class:
                    $vendor = Vendor::find($payable->partner_id);
                    $vendor->id_with_class = $vendor->id . '-' . get_class($vendor);
                    $vendor->text = $vendor->name . ' (' . class_basename($vendor) . ')';
                    $partner = $vendor;
                    break;
                case Supplier::class:
                    $supplier = Supplier::find($payable->partner_id);
                    $supplier->id_with_class = $supplier->id . '-' . get_class($supplier);
                    $supplier->text = $supplier->name . ' (' . class_basename($supplier) . ')';
                    $partner = $supplier;
                    break;
            }
        }

        return view('account_payable.create', compact('payable', 'partner'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AccountPayableRequest $request)
    {
        $validated = collect($request->validated())->merge([
            'partner_type' => Str::of($request->partner_id)->after('-'),
            'partner_id' => Str::of($request->partner_id)->before('-'),
            'due_date_at' => Carbon::createFromFormat('m/d/Y', $request->validated()['due_date_at']),
        ]);

        $accountPayable = new AccountPayable($validated->toArray());

        $accountPayable->save();

        $payable = AccountPayable::find($accountPayable->id);

        $this->createPayableTransaction($payable, $payable->partner->payable->id, $payable->amount, 
            $payable->due_date_at, $payable->remarks);
        
        return redirect()->route('payables.transactions', $payable->partner->payable->id)
            ->withStatus('The account payable was created.');
    }

    public function getPartners(Request $request)
    {
        $suppliers = Supplier::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $vendors = Vendor::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $partners = collect();

        foreach($suppliers as $supplier) {
            $partners->push([
                'id' => $supplier->id . '-' . get_class($supplier),
                'text' => $supplier->name . ' (' . class_basename($supplier) . ')',
            ]);
        }

        foreach($vendors as $vendor) {
            $partners->push([
                'id' => $vendor->id . '-' . get_class($vendor),
                'text' => $vendor->name . ' (' . class_basename($vendor) . ')',
            ]);
        }

        $partners = $partners->paginate(5);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }
}
