@extends('layouts.admin')

@section('title', 'Show Purchase Quotation')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseQuotations.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Purchase Quotation Details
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
                            Purchase Quotation Details
                        </h3>
                    </div>
                    <div class="card-toolbar">

                        <div class="dropdown dropdown-inline">
                            <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Quick Actions
                            </a>
                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                                <ul class="navi navi-hover">
                                    <li class="navi-header pb-1">
                                        <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                            Select Action:
                                        </span>
                                    </li>

                                    <li class="navi-item">
                                        <a href="{{ route('purchaseQuotations.print', $purchaseQuotation->id) }}"
                                            class="navi-link cursor-pointer" target="_blank">
                                            <span class="navi-icon">
                                                <i class="la la-print"></i>
                                            </span>
                                            <span class="navi-text">
                                                Generate Printable Version
                                            </span>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        @isset($purchaseQuotation->supplier)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted">
                                                        Supplier
                                                    </span>
                                                </td>

                                                <td>
                                                    <a href="{{ route('suppliers.show', $purchaseQuotation->supplier_id) }}">
                                                        {{ $purchaseQuotation->supplier->name }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endisset

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Item Count
                                                </span>
                                            </td>
                                            <td>
                                                {{ $purchaseQuotation->purchase_quotation_items_count }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Created Date
                                                </span>
                                            </td>
                                            <td>
                                                {{ $purchaseQuotation->created_at->format('F j, Y') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('purchase-quotation-items.purchase-quotation-item-index', ['purchaseQuotationId' => $purchaseQuotation->id], key('purchase-quotation-items-' . $purchaseQuotation->id))
@endsection
