@extends('layouts.admin')

@section('title', 'Salesperson Target Sales Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersonTargetSales.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Salesperson Target Sale Details</span>
    </li>
@endsection

@section('content')
<div class="card card-custom gutter-b">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $salespersonTargetSale->salesperson->user->name }} Target Sale
            </h3>
        </div>
    </div>
    <div class="card-body pt-0">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                    <tbody>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Month</span>
                            </td>
                            <td>
                                {{ date('F, Y', strtotime($salespersonTargetSale->month)) }} 
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Target Amount</span>
                            </td>
                            <td>
                                @money($salespersonTargetSale->target_amount, 'PHP')
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Actual Amount</span>
                            </td>
                            <td>
                                @money($salespersonTargetSale->actual_amount, 'PHP')
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@livewire('comments.index', ['modelId' => $salespersonTargetSale->id, 'modelType' => App\Models\SalespersonTargetSale::class])
@endsection
