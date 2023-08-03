@extends('layouts.admin')

@section('title', 'Show Muncipality')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('municipalities.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Municipality Details</span>
    </li>
@endsection

@section('content')
<div class="card card-custom gutter-b">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Municipality/City Details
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
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Municipality/City</span>
                                </td>
                                <td>
                                    {{ $municipality->name }}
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
@livewire('municipality.barangays.index', ['municipalityId' => $municipality->id])
@endsection
