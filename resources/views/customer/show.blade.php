@extends('layouts.admin')

@section('title', 'Show Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.index') }}" class="text-primary">Customers</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Customer Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalAmount ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Available Credits 
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($carts->sum('total_sales') ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales 
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Customer Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-primary font-weight-bolder btn-sm">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    {{-- <form class="d-inline" action="{{ route('customers.destroy', $customer->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2"
                            type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form> --}}
                    <!--end::Button-->
                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Company</span>
                                        </td>
                                        <td>
                                            {{ $customer->company }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Personnel Name</span>
                                        </td>
                                        <td>
                                            {{ $customer->personnel_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Extension Name</span>
                                        </td>
                                        <td>
                                            {{ $customer->extension_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Customer Category</span>
                                        </td>
                                        <td>
                                            @if ($customer->customerCategory)
                                            <a href="{{ route('customerCategories.show', $customer->customerCategory->id) }}">{{ $customer->customerCategory->category }}</a>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Details</span>
                                        </td>
                                        <td>
                                            {{ $customer->details }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Municipality/City</span>
                                        </td>
                                        <td>
                                            @if ($customer->municipality)
                                                <a href="{{ route('customerCategories.show', $customer->municipality->id) }}">
                                                    {{ $customer->municipality->name }}
                                                </a>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Barangay</span>
                                        </td>
                                        <td>
                                            @if ($customer->barangay)
                                                <a href="{{ route('customerCategories.show', $customer->barangay->id) }}">
                                                    {{ $customer->barangay->name }}
                                                </a>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Street</span>
                                        </td>
                                        <td>
                                            {{ $customer->street }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Contact Number</span>
                                        </td>
                                        <td>
                                            {{ $customer->contact_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Email</span>
                                        </td>
                                        <td>
                                            {{ $customer->email }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> TIN</span>
                                        </td>
                                        <td>
                                            {{ $customer->tin }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Mode of Payment</span>
                                        </td>
                                        <td>
                                            {{ $customer->mode_of_payment }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Payment Terms</span>
                                        </td>
                                        <td>
                                            {{ $customer->payment_terms }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Credit Limit</span>
                                        </td>
                                        <td>
                                            @money($customer->credit_limit ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Documents: </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('medias.show', ['customers', $customer->id]) }}" class="btn-link"> View Supporting Documents </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Pricing: </span>
                                        </td>
                                        <td>
                                            @if($customer->pricing)
                                                <div class="row justify-content-between">
                                                    <a href="{{ route('pricings.show', $customer->pricing->id) }}"
                                                        class="ml-4 mt-2 btn-link">
                                                        {{ $customer->pricing->name }}
                                                    </a>

                                                    <div class="mr-4">
                                                        <a href="{{ route('customers.attachPricingForm', $customer->id) }}"
                                                            class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                            data-title="Change Pricing">
                                                            <i class="la la-edit"></i>
                                                        </a>

                                                        <form class="d-inline" action="{{ route('customers.detachPricing', 
                                                            [$customer->id, $customer->pricing_id]) }}" method="post">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button class="btn btn-sm btn-danger btn-icon" data-toggle="tooltip"
                                                                data-title="Remove Pricing" type="submit">
                                                                <i class="la la-trash mr-1"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="row justify-content-end mr-3">
                                                    <a href="{{ route('customers.attachPricingForm', $customer->id) }}"
                                                        class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                        data-title="Attach Pricing">
                                                        <i class="la la-plus"></i>
                                                    </a>
                                                </div>
                                            @endif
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

        <div class="card card-body mb-10">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12  table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Receipt no.</th>
                                    <th>Total Sales</th>
                                    <th>Payment Type</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($carts as $cart)
                                <tr>
                                    <td title="{{ $cart->created_at }}">{{ Carbon\Carbon::parse($cart->created_at)->format('F j, Y') }}</td>
                                    <td>{{ $cart->reference_number }}</td>
                                    <td>@money($cart->total_sales ?? 0, 'PHP')</td>
                                    <td>{{ $cart->payment_type }}</td>
                                    <td nowrap="">
                                        <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                            <i class="la la-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                        <!--end: Datatable-->

                        @if(method_exists($carts, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $carts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->
<div class="card card-body mb-10">
    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
        <div class="row">
            <div class="col-sm-12  table-responsive">
                <!--begin: Datatable-->
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                    <thead>
                        <tr>
                            <th>Receipt no.</th>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>Total Sales</th>
                            <th>Payment Type</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($carts as $cart)
                        <tr>
                            <td>{{ $cart->reference_number }}</td>
                            <td>{{ Carbon\Carbon::parse($cart->created_at)->format('F j, Y') }}</td>
                            <td><a href="{{ route('users.show', $cart->user->id) }}">{{ $cart->user->name }}</a></td>
                            <td>@money($cart->total_sales ?? 0, 'PHP')</td>
                            <td>{{ $cart->payment_type }}</td>
                            <td nowrap="">
                                <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                    <i class="la la-eye"></i>
                                </a>
                            </td>
                            <td>
                                @if (!$cart->adjustment)
                                    <a href="{{ route('adjustments.create', [$customer->id, $cart->id]) }}" class="btn btn-sm btn-clean btn-icon" title="Adjust cart">
                                        <button class="btn btn-success font-weight-bolder text-nowrap">Adjust Cart</button>
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
                <!--end: Datatable-->

                @if(method_exists($carts, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $carts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

