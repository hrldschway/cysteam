<?php

namespace App\Http\Controllers;

use App\Models\AgencyProject;
use App\Models\Agency;
use App\Models\Municipality;
use App\Models\PurchaseOrder;
use App\Enums\ProjectState;
use App\Enums\ModeOfPayment;
use App\Http\Requests\AgencyProjectRequest;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class AgencyProjectController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $agencyProjects = AgencyProject::whereHas('agency', function ($query) use ($request) {
            $query->where('name', 'LIKE', '%' . $request->get('searchAgencyProject') . '%');
        })->orWhere('name', 'LIKE', '%' . $request->get('searchAgencyProject') . '%')
            ->orWhere('contact_person', 'LIKE', '%' . $request->get('searchAgencyProject') . '%')
            ->orWhere('contact_number', 'LIKE', '%' . $request->get('searchAgencyProject') . '%')->paginate(15);

        $agencyProjects->appends(['searchAgencyProject' => $request->get('searchAgencyProject')]);

        return view('agency_project.index', compact('agencyProjects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $municipalities = Municipality::all('id', 'name');

        $modeOfPayments = array_values(ModeOfPayment::asArray());

        $projectStates = array_values(ProjectState::asArray());

        return view('agency_project.create', compact('municipalities', 'projectStates', 'modeOfPayments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AgencyProjectRequest $request)
    {
        $agencyProject = new AgencyProject($request->validated());

        $agencyProject->save();

        return redirect()->route('agencyProjects.index')->withStatus('Agency Project was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, AgencyProject $agencyProject)
    {
        $searchQuery = $request->get('searchPurchaseOrder');

        $purchaseOrders = $agencyProject->purchaseOrders()
            ->where(function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('state', 'LIKE', '%' . $searchQuery . '%');
            })->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $searchQuery]);

        return view('agency_project.show', compact('agencyProject', 'purchaseOrders'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function edit(AgencyProject $agencyProject)
    {
        $municipalities = Municipalities::all('id', 'name');

        $modeOfPayments = array_values(ModeOfPayment::asArray());

        $projectStates = array_values(ProjectState::asArray());

        return view('agency_project.edit', compact('agencyProject', 'municipalities', 'modeOfPayments', 'projectStates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function update(AgencyProjectRequest $request, AgencyProject $agencyProject)
    {
        $agencyProject->fill($request->validated())->save();

        return redirect()->route('agencyProjects.show', compact('agencyProject'))->withStatus('Agency Project was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function destroy(AgencyProject $agencyProject)
    {
        $agencyProject->delete();

        return redirect()->route('agencyProjects.index')->withStatus('Agency Project was deleted!');
    }

    /**
     * Show the form for attaching purchase order.
     * 
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderForm(AgencyProject $agencyProject)
    {
        // Get all purchase order.
        $purchaseOrders = PurchaseOrder::all('id', 'name');

        return view('agency_project.purchase_order', compact('agencyProject', 'purchaseOrders'));
    }

    /**
     * Store the attached purchase order to the database.
     * 
     * @param  \Illuminate\Http\Request
     * @param  \App\Models\AgencyProject $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderStore(Request $request, AgencyProject $agencyProject)
    {
        $attached = $this->attach($request, $agencyProject, 'PurchaseOrder', 'multiple');

        return redirect()->route('agencyProjects.show', compact('agencyProject'))->withStatus('Purchase order was attached to the agency project!');
    }

    /**
     * Detach the purchase order to the agency project.
     * 
     * @param AgencyProject $agencyProject
     * @param PurchaseOrder $purchaseOrder
     * @return void
     */
    public function detachPurchaseOrder(AgencyProject $agencyProject, PurchaseOrder $purchaseOrder)
    {
        $this->detach($agencyProject, $purchaseOrder);

        return redirect()->route('agencyProjects.show', compact('agencyProject'))->withStatus('Purchase order was detached to the agency project!');
    }

    /**
     * Filter the agencies based on municipality selected.
     * 
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function filterAgencies(Request $request)
    {
        $agencies = Agency::select('id', 'name')->where('municipality_id', $request->get('municipality_id'))->get();

        return view('agency_project._agencies', compact('agencies'))->render();
    }
}
