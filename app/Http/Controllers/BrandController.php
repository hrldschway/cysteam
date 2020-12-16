<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $brands = Brand::searchBrands($request->get('searchBrand'))->orderBy('name')->paginate(15);

        $brands->appends(['searchBrand' => $request->get('searchBrand')]);

        return view('brand.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('brand.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BrandRequest $request)
    {
        $brand = new Brand($request->validated());

        $brand->save();

        if($request->from) {
            return redirect($request->from)->with(['active' => $brand->id, 'status' => 'Brand was added!']);
        }

        return redirect()->route('brands.index')->withStatus('Brand was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function show(Brand $brand, Request $request)
    {
        $filter = $request->filter;

        $medicines = $brand->medicines()->searchMedicines($request->get('searchMedicine'))->paginate(15);

        $medicines->appends(['searchMedicine' => $request->get('searchMedicine')]);
        
        return view('brand.show', compact('brand', 'medicines', 'filter'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function edit(Brand $brand)
    {
        return view('brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function update(BrandRequest $request, Brand $brand)
    {
        $brand->fill($request->validated())->save();

        return redirect()->route('brands.show', compact('brand'))->withStatus('Brand was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()->route('brands.index')->withStatus('Brand was deleted!');
    }
}
