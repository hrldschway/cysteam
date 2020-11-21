@extends('layouts.admin')

@section('title', 'Sales By Label')

@section('content')

<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filter</h5>
            <!--end::Page Title-->

            <!--begin::Action-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

        </div>
        <!--end::Info-->

        <x-date-filter :filter="$filter"/>
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Sales By Label
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchLabel" value="{{ request()->searchLabel }}" placeholder="Search for..."/>

                            <input type="hidden" name="filter" value="{{ $filter }}">

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if($labels->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Label</th>
                                    <th>Gross Profit</th>
                                    <th>Cost of Sales</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($labels as $label)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if (isset($label->medias) && $label->medias->isNotEmpty())
                                                    <img src="{{ Storage::url('/' . $label->medias()->first()->id . '/' . $label->medias()->first()->file_name) }}" class="img-thumbnail text-center"  style="height: 60px" alt="">
                                                @else
                                                    <div class="symbol symbol-60 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($label->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        {{ $label->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        PHP {{ number_format($label->gross_profit, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        PHP {{ number_format($label->sum_cost_of_sales, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <a href="{{ route('reports.salesByLabelDetails', $label->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($labels, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $labels->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
