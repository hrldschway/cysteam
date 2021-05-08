@extends('layouts.admin')

@section('title', 'Show Adjustment Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.index') }}" class="text-primary">Adjustments</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.show', $adjustment->id) }}" class="text-primary">Adjustment Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Adjustment Request Details</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Adjustment Request Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <form class="d-inline" action="{{ route('adjustmentRequests.destroy', [$adjustment->id, $adjustmentRequest->id]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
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
                                                <span class="text-muted">Document Type</span>
                                            </td>
                                            <td>
                                                {{ $adjustmentRequest->document_type }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Amount</span>
                                            </td>
                                            <td>
                                                @money($adjustmentRequest->adjustmentRequestItems->sum('amount') ?? 0, 'PHP')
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

        <div class="col-md-12">
            @include('adjustment_request.adjustment_request_item')
        </div>
    </div>
@endsection

