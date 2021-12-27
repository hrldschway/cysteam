<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReasonRequest;
use App\Models\Reason;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReasonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('reason.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('reason.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ReasonRequest $request)
    {
        $this->validateReasonTitle($request);

        $reason = new Reason($request->validated());
        $reason->save();

        return redirect()->route('reasons.index')->withStatus('Reason was added!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Http\Response
     */
    public function edit(Reason $reason)
    {
        return view('reason.edit', compact('reason'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Http\Response
     */
    public function update(ReasonRequest $request, Reason $reason)
    {
        $this->validateReasonTitle($request);

        $reason->fill($request->validated())->save();

        return redirect()->route('reasons.index')->withStatus('Reason was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Reason  $reason
     * @return \Illuminate\Http\Response
     */
    public function destroy(Reason $reason)
    {
        $reason->delete();
        
        return redirect()->route('reasons.index')->withStatus('Reason was deleted!');
    }

    private function validateReasonTitle($request)
    {
        Validator::make($request->all(), [
            'title' => ['required', $request->_method == 'PUT' 
                        ? 'unique:reasons,title,' . $request->reason->id
                        : 'unique:reasons,title'],
        ])->validate();
    }
}
