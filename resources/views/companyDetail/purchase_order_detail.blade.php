@extends('layouts.admin')

@section('title', 'Company Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Order Details
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            @foreach($purchaseOrderDetails as $purchaseOrderDetail)
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> {{ $purchaseOrderDetail }}:</span>
                                    </td>
                                    <td style="width: 63%">
                                        @php $companyDetail = App\Models\CompanyDetail::where('type', $purchaseOrderDetail)->first() @endphp
                                        @if(($companyDetail && $companyDetail->type) && ($companyDetail->type == $purchaseOrderDetail))
                                            @if(strpos($companyDetail->content, ':') !== false)
                                                @php $content = explode(':', $companyDetail->content) @endphp
                                                {{ $content[0] }} - ({{ $content[1] }})
                                            @else
                                                {{ $companyDetail->content }}
                                            @endif
                                        @endif
                                    </td>
                                    <td width="width: 12%" class="d-flex justify-content-end">
                                        @if($companyDetail)
                                            <a class="btn btn-sm btn-primary mr-4" href="{{ route('companyDetails.edit', [$companyDetail->id, Str::slug($purchaseOrderDetail)]) }}">
                                                <i class="la la-pencil"></i>
                                            </a>

                                            <form class="d-inline" action="{{ route('companyDetails.destroy', $companyDetail->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="la la-trash"></i></button>
                                            </form>
                                        @else
                                            <a class="btn btn-sm btn-primary" href="{{ route('companyDetails.create', Str::slug($purchaseOrderDetail)) }}">
                                                <i class="la la-plus"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->
@endsection