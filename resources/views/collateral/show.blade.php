@extends('layouts.admin')

@section('title', 'Show Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('loans.show', $loan->id) }}" class="text-primary">
            Loan Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Collateral Details
        </a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Collateral Details
                        </h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Borrower
                                                </span>
                                            </td>
                                            <td>
                                                <a
                                                    href="{{ route('customers.show', $collateral->loan->borrower->customer_id) }}">
                                                    {{ $collateral->customer }}
                                                </a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Collateral Type
                                                </span>
                                            </td>
                                            <td>
                                                {{ $collateral->collateral_type }}
                                            </td>
                                        </tr>

                                        @switch($collateral->source_type)
                                            @case(App\Models\CollateralLandTitle::class)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Owner
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->owner }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Title Number
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->title_number }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Lot Area
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->lot_area }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Location
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->location }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Zonal Valuation
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->zonal_valuation }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Value
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @money($collateral->value ?? 0, 'PHP')
                                                    </td>
                                                </tr>
                                            @break

                                            @case(App\Models\CollateralAtm::class)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Bank
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->bank }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Account Name
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->account_name }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Account Number
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->account_number }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Account Type
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->account_type }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Card Number
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->card_number }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Expiration Date
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ date('F j, Y', strtotime($collateral->source->expiration_date)) }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            PIN
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->pin }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Value
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @money($collateral->value ?? 0, 'PHP')
                                                    </td>
                                                </tr>
                                            @break

                                            @case(App\Models\CollateralPdc::class)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Bank
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->bank }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Account Name
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->account_name }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Account Number
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->account_number }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Check Number
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->source->check_number }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Value
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @money($collateral->value ?? 0, 'PHP')
                                                    </td>
                                                </tr>
                                            @break

                                            @default
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Product Name
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->product_name }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Value
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->value }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Serial Number
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->serial_number }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Model Name
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->model_name }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Model Number
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->model_number }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Manufactured Date
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->manufactured_date }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted"> Condition</span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->condition }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted">
                                                            Description
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $collateral->description }}
                                                    </td>
                                                </tr>
                                            @break
                                        @endswitch
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
