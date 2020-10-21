<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Enums\Waybill as EnumsWaybill;
use App\Http\Requests\WaybillRequest;
use App\Models\Waybill;
use Illuminate\Http\Request;
use Optix\Media\MediaUploader;

class WaybillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $waybills = Waybill::searchWaybills($request->get('searchWaybill'))->paginate(15);

        $waybills->appends(['searchWaybill' => $request->get('searchWaybill')]);

        return view('waybill.index', compact('waybills'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $locations = array_values(EnumsWaybill::asArray());

        $modeOfPayments = array_values(ModeOfPayment::asArray());

        return view('waybill.create', compact('locations', 'modeOfPayments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(WaybillRequest $request)
    {
        $waybill = new Waybill($request->validated());

        $waybill->save();

        $file = $request->file('image');

        // Default usage
        $media = MediaUploader::fromFile($file)->upload();
        // To the default group
        $waybill->attachMedia($media);

        return redirect()->route('waybills.index')->withStatus('Waybill was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Waybill $waybill)
    {
        $medias = $waybill->medias()->get();

        $packages = $waybill->packages($request->get('searchPackage'))->paginate(15);

        $packages->appends(['searchPackage' => $request->get('searchPackage')]);

        return view('waybill.show', compact('waybill', 'packages', 'medias'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function edit(Waybill $waybill)
    {
        $locations = array_values(EnumsWaybill::asArray());

        $modeOfPayments = array_values(ModeOfPayment::asArray());

        return view('waybill.edit', compact('waybill', 'locations', 'modeOfPayments'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function update(WaybillRequest $request, Waybill $waybill)
    {
        $waybill->fill($request->validated())->save();

        $file = $request->file('image');
        // Default usage
        $media = MediaUploader::fromFile($file)->upload();
        // To the default group
        $waybill->attachMedia($media);

        return redirect()->route('waybills.show', compact('waybill'))->withStatus('Waybill was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function destroy(Waybill $waybill)
    {
        $waybill->delete();

        return redirect()->route('waybills.index')->withStatus('Waybill was deleted!');
    }
    
    public function attachDocumentForm(Waybill $waybill)
    {
        return view('waybill.document', compact('waybill'));
    }
    
    public function attachDocumentStore(Request $request, Waybill $waybill)
    {
        $file = $request->file('image');

        // Default usage
        $media = MediaUploader::fromFile($file)->upload();
        // To the default group
        $waybill->attachMedia($media);

        return redirect()->route('waybills.show', compact('waybill'))->withStatus('Document was attached to waybill!');
    }

    public function detachDocument(Waybill $waybill, $document)
    {
        $waybill->detachMedia($document);
        
        return redirect()->route('waybills.show', compact('waybill'))->withStatus('Document was detached to waybill!');
    }
}
