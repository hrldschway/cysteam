@extends('layouts.admin')

@section('title', 'Show Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Customer Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                    @money($customer->wallet->balance ?? 0, 'PHP')
                    @if ($customer->wallet->balance > 0)
                        <a href="{{ route('customers.wallet', $customer->id) }}" class="btn btn-lg float-right">
                            <i class="las la-eye text-warning icon-2x" data-toggle="tooltip"
                            data-title="Wallet Transaction"></i>
                        </a>
                    @endif
                </span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Wallet
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b">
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
    <div class="col-md-12">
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
                        @livewire('upload-image.upload-image', ['imageId' => $customer->id, 'model' => App\Models\Customer::class])
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $customer->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Company</span>
                                        </td>
                                        <td>
                                            @if($customer->company)
                                                {{ $customer->company }}
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Personnel Name</span>
                                        </td>
                                        <td>
                                            @if($customer->personne_name)
                                                {{ $customer->personne_name }}
                                            @endif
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
                                             <span class="text-muted"> Birthday</span>
                                         </td>
                                         <td>
                                            @if ($customer->date_of_birth)
                                                {{ Carbon\Carbon::parse($customer->date_of_birth)->format('F j, Y') }}
                                            @endif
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
                                            <span class="text-muted"> Key Account</span>
                                        </td>
                                        <td>
                                            @if ($customer->is_key_account == 1)
                                                Yes
                                            @else
                                                No
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Latitude</span>
                                        </td>
                                        <td>
                                            {{ $customer->latitude }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Longitude</span>
                                        </td>
                                        <td>
                                            {{ $customer->longitude }}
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
                                    
                                    <tr>
                                    </tr>
                                </tbody>

                            </table>
                            <!--end: Datatable-->
                            @livewire('customer.salesman.button', ['customerId' => $customer->id])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@livewire('customer.customer-discount', ['customerId' => $customer->id], key('customer-discounts-{{ $customer->id }}'))
@livewire('customer.transaction', ['customerId' => $customer->id])

@endsection

