<div>
    <div class="d-flex">
        <div class="col-xl-4">
            @include('reports.top_salesman')    
        </div>

        {{-- <div class="col-xl-3">
            @include('reports.sales_by_team')    
        </div> --}}
        
        <div class="col-xl-8">
            <div class="row">
                
                <div class="col-xl-4">
                    <div class="card card-custom  gutter-b">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="font-size-h3 font-weight-bolder">{{ number_format($salespersons->count()) }}</div>
                                    <div class="text-black-50 font-size-lg font-weight-bold">
                                        @if($salespersons->count() > 1) Salespersons @else Salesperson @endif
                                    </div>
                                </div>
                                <div class="d-flex align-items-end">
                                    <i class="fa fa-user text-primary icon-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4">
                    <div class="card card-custom  gutter-b">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="font-size-h3 font-weight-bolder">@money($salespersons->sum('carts_total_sales') ?? 0, 'PHP')</div>
                                    <div class="text-black-50 font-size-lg font-weight-bold">
                                        Total Sales
                                    </div>
                                </div>
                                <div class="d-flex align-items-end">
                                    <i class="fa fa-money-bill-wave text-success icon-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4">
                    <div class="card card-custom  gutter-b">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="font-size-h3 font-weight-bolder">@money($salespersons->sum('carts_cost_of_sales') ?? 0, 'PHP')</div>
                                    <div class="text-black-50 font-size-lg font-weight-bold">
                                        Cost of Sales
                                    </div>
                                </div>
                                <div class="d-flex align-items-end">
                                    <i class="fa fa-money-bill-wave text-success icon-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4">
                    <div class="card card-custom  gutter-b">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="font-size-h3 font-weight-bolder">@money($salespersons->sum('carts_gross_profit') ?? 0, 'PHP')</div>
                                    <div class="text-black-50 font-size-lg font-weight-bold">
                                        Gross Profit
                                    </div>
                                </div>
                                <div class="d-flex align-items-end">
                                    <i class="fa fa-money-bill-alt text-success icon-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4">
                    <div class="card card-custom  gutter-b">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="font-size-h3 font-weight-bolder">@money($salespersons->sum('carts_vatable_sales') ?? 0, 'PHP')</div>
                                    <div class="text-black-50 font-size-lg font-weight-bold">
                                        Vatable Sales
                                    </div>
                                </div>
                                <div class="d-flex align-items-end">
                                    <i class="fa fa-percentage text-danger icon-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4">
                    <div class="card card-custom  gutter-b">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="font-size-h3 font-weight-bolder">@money($salespersons->sum('carts_vat_amount') ?? 0, 'PHP')</div>
                                    <div class="text-black-50 font-size-lg font-weight-bold">
                                        Vat Amount
                                    </div>
                                </div>
                                <div class="d-flex align-items-end">
                                    <i class="fa fa-percentage text-warning icon-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--begin::Card-->
    <div class="card table-responsive card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Sales by Salesperson
                </h3>
            </div>
            <div class="card-toolbar">
                <a class="btn btn-sm btn-primary float-right" href="
                {{ route('reports.exportSalesBySalesperson', 
                    ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}
                    ">
                    <i class="icon-md la la-download"></i> Export
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>

                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th>Salesperson</th>
                                    <th>Total Sales</th>
                                    <th>Cost Sales</th>
                                    <th>Gross Profit</th>
                                    <th>Vatable Sales</th>
                                    <th>VAT Amount</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($salespersons as $salesperson)
                                    @php
                                        $salesman = App\Models\Salesperson::find($salesperson->id);
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $salesman->user->name }}
                                        </td>
                                        <td>@money($salesperson->carts_total_sales ?? 0, 'PHP')</td>
                                        <td>@money($salesperson->carts_cost_of_sales ?? 0, 'PHP')</td>
                                        <td>@money($salesperson->carts_gross_profit ?? 0, 'PHP')</td>
                                        <td>@money($salesperson->carts_vatable_sales ?? 0, 'PHP')</td>
                                        <td>@money($salesperson->carts_vat_amount ?? 0, 'PHP')</td>
                                        <td>
                                            <a href="{{ route('reports.salesBySalespersonDetails',[
                                                $salesperson->id, 'filter' => request()->filter, 
                                                'start' => request()->start, 'end' => request()->end]) }}" 
                                            class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                            
                        @if(method_exists($salespersons, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $salespersons->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
