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
     * Display the specified resource.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function show(Brand $brand, Request $request)
    {
        $filter = $request->filter;

        $items = $brand->items()->searchItems($request->get('searchItem'))->paginate(15);

        $items->appends(['searchItem' => $request->get('searchItem')]);
        
        return view('brand.show', compact('brand', 'items', 'filter'));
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
