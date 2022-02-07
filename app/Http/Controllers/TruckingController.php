<?php

namespace App\Http\Controllers;

use App\Enums\JobDescription;
use App\Exports\TruckingEndingExport;
use App\Http\Requests\TruckingRequest;
use App\Models\BatchDelivery;
use App\Models\Cart;
use App\Models\Employee;
use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TruckingController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the truckings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $truckings = Trucking::searchTruckings($request->get('searchTrucking'))->paginate(15);

        $truckings->appends(['searchTrucking' => $request->get('searchTrucking')]);

        return $truckings->isEmpty() ? view('trucking.empty') : view('trucking.index', compact('truckings')); 
        // return view('trucking.index', compact('truckings'));
    }

    public function create(Request $request)
    {
        return view('trucking.create', ['from' => $request->from]);
    }

    public function store(TruckingRequest $request)
    {
        $trucking = new Trucking($request->validated());
        $trucking->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $trucking->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
        $trucking->save();

        if($request->from) {
            return redirect(request()->from)->withStatus('Trucking was added.');
        }

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Trucking was added!');
    }

    public function edit(Trucking $trucking)
    {
        return view('trucking.edit', compact('trucking'));
    }

    public function update(TruckingRequest $request, Trucking $trucking)
    {
        $trucking->fill($request->validated());
        $trucking->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $trucking->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
        $trucking->save();

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Trucking was updated!');
    }

    /**
     * Display the specified trucking.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function show(Trucking $trucking)
    {
        return view('trucking.show', compact('trucking'));
    }

    public function destroy(Trucking $trucking)
    {
        $trucking->delete();

        return redirect()->route('truckings.index')->withStatus('Trucking was deleted!');
    }

    public function endingInventory(Trucking $trucking)
    {
        return view('trucking.ending_inventory', compact('trucking'));
    }

    public function attachBatchDeliveryForm(Trucking $trucking)
    {
        $batchDeliveries = BatchDelivery::all('id', 'name');
        
        if ($batchDeliveries->isEmpty()) return redirect()->route('batchDeliveries.create')->withStatus('Create a batch delivery first!');

        return view('trucking.attach_batch_delivery', compact('trucking', 'batchDeliveries'));
    }

    public function attachBatchDeliveryStore(Request $request, Trucking $trucking)
    {
        $this->attach($request, $trucking, 'batchDelivery', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'truckings.show' : 'truckings.attachBatchDeliveryForm'), compact('trucking'))->withStatus('Batch delivery was attached to the trucking!');
    }

    public function detachBatchDelivery(Trucking $trucking, BatchDelivery $batchDelivery)
    {
        $this->detach($trucking, $batchDelivery);

        return redirect()->route('truckings.show', compact('trucking'))->withStatus('Batch delivery was detached to the trucking!');
    }

    public function cart(Request $request, Trucking $trucking, Cart $cart)
    {
        $cartItems = $cart->cartItems($request->get('searchQuery'))->paginate();

        $cartItems->appends(['searchQuery' => $request->get('searchQuery')]);

        return view('trucking.cartItems', compact('trucking', 'cart', 'cartItems'));
    }

    public function truckingReport(Trucking $trucking, TruckingItem $truckingItem)
    {
        return view('trucking.trucking_report', compact('trucking', 'truckingItem'));
    }

    public function endingInventoryReport(Trucking $trucking)
    {
        return view('trucking.ending_inventory_report', compact('trucking'));
    }

    public function attachEmployeeForm(Trucking $trucking)
    {
        $employees = Employee::all();

        if ($trucking->employees) {
            $employeeIds = $trucking->employees()->pluck('id');

            $employees = Employee::whereNotIn('id', $employeeIds)->get();
        }
        
        $jobDescriptions = JobDescription::getValues();

        return view('trucking.attach_employee.create', compact('trucking', 'employees', 'jobDescriptions'));
    }

    public function attachEmployeeStore(Request $request, Trucking $trucking)
    {
        $employee = Employee::find($request->employee_id);

        // Todo: check if you can attach once 
        $trucking->employees()->attach($employee, ['job_description' => $request->job_description]);

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Agent was added!');
    }

    public function export(Trucking $trucking)
    {
        return new TruckingEndingExport($trucking);
    }
}
