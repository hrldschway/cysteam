@extends('layouts.admin')

@section('title', 'Company Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Company Details</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Company Details
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    @php $companyLogo = App\Models\CompanyDetail::where('type', App\Enums\CompanyDetailType::LOGO())->first() @endphp
                    @if($companyLogo && $companyLogo->content)
                        <img src="{{ $companyLogo->content }}" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">

                        <div class="col-4 offset-4 d-flex justify-content-center">
                            <a href="{{ route('companyDetails.edit', [$companyLogo->id, Str::slug(App\Enums\CompanyDetailType::LOGO())]) }}" class="btn btn-sm btn-primary mr-4">
                                <i class="icon-xl la la-pencil"></i>
                            </a>

                            <form class="d-inline" action="{{ route('companyDetails.destroy', $companyLogo->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="icon-xl la la-trash"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <img src="{{ asset('images/avatar.jpg') }}" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">

                        <div class="col-4 offset-4 d-flex justify-content-around">
                            <a href="{{ route('companyDetails.create', Str::slug(App\Enums\CompanyDetailType::LOGO())) }}" class="btn btn-sm btn-primary"><i class="icon-xl la la-plus"></i>Upload</a>
                        </div>
                    @endif
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            @foreach($companyDetailTypes as $companyDetailType)
                                @if($companyDetailType != App\Enums\CompanyDetailType::LOGO())
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> {{ $companyDetailType }}:</span>
                                        </td>
                                        <td style="width: 63%">
                                            @php $companyDetail = App\Models\CompanyDetail::where('type', $companyDetailType)->first() @endphp
                                            @if(($companyDetail && $companyDetail->type) && ($companyDetail->type == $companyDetailType))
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
                                                <a class="btn btn-sm btn-primary mr-4" href="{{ route('companyDetails.edit', [$companyDetail->id, Str::slug($companyDetailType)]) }}">
                                                    <i class="la la-pencil"></i>
                                                </a>

                                                <form class="d-inline" action="{{ route('companyDetails.destroy', $companyDetail->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"><i class="la la-trash"></i></button>
                                                </form>
                                            @else
                                                <a class="btn btn-sm btn-primary" href="{{ route('companyDetails.create', Str::slug($companyDetailType)) }}">
                                                    <i class="la la-plus"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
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