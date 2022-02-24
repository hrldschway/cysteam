<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerCategoryRequest;
use App\Models\CustomerCategory;
use Illuminate\Http\Request;

class CustomerCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customerCategories = CustomerCategory::searchCustomerCategories($request->get('searchCustomerCategory'))->latest()->paginate(15);

        $customerCategories->appends(['searchCustomerCategory' => $request->get('searchCustomerCategory')]);

        return view('customer_category.index', compact('customerCategories'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Http\Response
     */
    public function show(CustomerCategory $customerCategory)
    {
        return view('customer_category.show', compact('customerCategory'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy(CustomerCategory $customerCategory)
    {
        $customerCategory->delete();

        return redirect()->route('customerCategories.index')->withStatus('The customer category was deleted.');
    }
}
