@extends('layouts.admin')

@section('title', 'Deduction')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('deductions.index') }}" class="text-primary">Deductions</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Customer Detaiils</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Customer</span>
                                </td>
                                <td>
                                    <a href="">
                                        {{ $customer->company }} 
                                        @if (!empty($customer->personnel_name))
                                            - ({{ $customer->personnel_name }}) 
                                        @elseif (!empty($customer->extension_name))
                                            - ({{ $customer->extension_name }})
                                        @endif
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Total Deductions</span>
                                </td>
                                <td>
                                    @money($customer->deductions->sum('amount') ?? 0, 'PHP')
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title d-flex justify-content-between">
            <h3 class="card-label">
                Deductions
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('deductions.create', ['from' => url()->current(), 'customerId' => $customer->id]) }}" class="btn btn-sm btn-primary mr-3">
                <i class="icon-xl la la-plus"></i>Add Deduction
            </a>
        </div> 
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th class="text-left text-nowrap">Deduction Type</th>
                                <th class="text-left">Description</th>
                                <th class="text-right">Amount</th>
                                {{-- <th></th> --}}
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($deductions as $deduction)
                                <tr>
                                    <td class="text-left">
                                        {{ $deduction->deduction_type }}
                                    </td>

                                    <td class="text-left">
                                        {{ $deduction->description }}
                                    </td>

                                    <td class="text-right">
                                        @money($deduction->amount ?? 0, 'PHP')
                                    </td>

                                    {{-- <td>
                                        <div class="d-inline-flex">
                                            <a href="{{ route('deductions.edit', [$customer->id, $deduction->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
    
                                            <form class="d-inline" action="{{ route('deductions.destroy', [$deduction->id, $customer->id]) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($deductions, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $deductions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
