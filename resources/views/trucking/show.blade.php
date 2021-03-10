@extends('layouts.admin')

@section('title', 'Show Trucking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('truckings.index') }}" class="text-muted">Truckings</a>
</li>
<li class="breadcrumb-item">
    <a class="text-primary">Trucking Details</a>
</li>
@endsection

@section('content')
<div class="row">
    {{-- Total Total Trucking Items --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $trucking->total_trucking_items }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Trucking Items
                </span>
            </div>
        </div>
    </div>
    {{-- Total Total Trucking Items --}}
    {{-- Total Value of Items --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($trucking->value_of_items
                    ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Trucking Items Value
                </span>
            </div>
        </div>
    </div>
    {{-- Total Value of Items --}}
    {{-- Total Trucking Items --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($trucking->purchase_price
                    ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Cost of Trucking
                </span>
            </div>
        </div>
    </div>
    {{-- Total Trucking Items --}}
    {{-- Potential Profit --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($trucking->potential_profit
                    ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Potential Profit
                </span>
            </div>
        </div>
    </div>
    {{-- Potential Profit --}}
</div>
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Trucking Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('truckings.endingInventory', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                Generate Ending Inventory
            </a>

            <a href="{{ route('truckings.edit', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i>
            </a>

            <form class="d-inline" action="{{ route('truckings.destroy', $trucking->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Name</span>
                                </td>
                                <td>
                                    {{ $trucking->name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Details</span>
                                </td>
                                <td>
                                    {{ $trucking->details }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Start Date</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">End Date</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }}
                                </td>
                            </tr>

                        </tbody>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

<div class="row">
    <div class="col-md-12">
        @include('trucking.trucking_item')
    </div>
    <div class="col-md-12">
        @include('trucking.agent')
    </div>
</div>

@endsection

