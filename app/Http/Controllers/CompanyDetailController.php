<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Models\CompanyDetail;
use App\Http\Requests\CompanyDetailRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $companyDetailTypes = CompanyDetailType::getValues();

        return view('companyDetail.index', compact('companyDetailTypes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($type = null)
    {
        return view('companyDetail.create', compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CompanyDetailRequest $request, $type)
    {
        $type = ucwords(str_replace('-', ' ', $type));
        $requestName = Str::slug($type);

        $companyDetail = new CompanyDetail();
        $companyDetail->type = CompanyDetailType::getValue(Str::upper(str_replace(' ', '_', $type)));
        $companyDetail->content = $request->{$requestName};

        if($type == CompanyDetailType::LOGO() && $request->hasFile($requestName)) {
            $image = 'data:image/' . $request->file($requestName)->clientExtension() . ';base64,'
                . base64_encode(file_get_contents($request->file($requestName)));
            $companyDetail->content = $image;
        }

        $companyDetail->save();

        return redirect()->route('companyDetails.index')->withStatus('Company ' . ucwords($type) . ' was created.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CompanyDetail  $companyDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(CompanyDetail $companyDetail, $type)
    {
        if(Str::slug($companyDetail->type) != $type) {
            return redirect()->route('companyDetails.index')->withError('Invalid company detail type.');
        }

        return view('companyDetail.edit', compact('companyDetail', 'type'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CompanyDetailRequest $request, CompanyDetail $companyDetail, $type = null)
    {
        $type = ucwords(str_replace('-', ' ', $type));

        $requestName = Str::slug($type);

        $companyDetail->content = $request->{$requestName};
        
        if($type == CompanyDetailType::LOGO() && $request->hasFile($requestName)) {
            $image = 'data:image/' . $request->file($requestName)->clientExtension() . ';base64,'
            . base64_encode(file_get_contents($request->file($requestName)));
            $companyDetail->content = $image;
        }
        
        $companyDetail->save();
        
        $type = strtolower(str_replace('-', ' ', $type));

        return redirect()->route('companyDetails.index')->withStatus('The company ' . $type . ' was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CompanyDetail $companyDetail)
    {
        $type = $companyDetail->type;

        $companyDetail->delete();

        return redirect()->route('companyDetails.index')->withStatus('The company ' . strtolower($type) . ' was deleted.');
    }
}
