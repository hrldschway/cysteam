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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('customer_category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CustomerCategoryRequest $request)
    {
        $customerCategory = new CustomerCategory($request->validated());

        $customerCategory->save();

        return $request->from
            ? redirect($request->from . '?customerCategoryId='. $customerCategory->id)->with(['status' => 'Customer category was created.', 'customerCategoryId' => $customerCategory->id])
            : redirect()->route('customerCategories.index')->withStatus('Customer category was added!');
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
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(CustomerCategory $customerCategory)
    {
        return view('customer_category.edit', compact('customerCategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CustomerCategory  $customerCategory
     * @return \Illuminate\Http\Response
     */
    public function update(CustomerCategoryRequest $request, CustomerCategory $customerCategory)
    {
        $customerCategory->fill($request->validated())->save();

        return redirect()->route('customerCategories.show', compact('customerCategory'))->withStatus('The customer category was updated.');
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
