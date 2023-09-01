@extends('layouts.admin')

@section('title', 'Show Asset Maintenances')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('assets.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('assets.show', [$asset->id, 'selectedNav' => 'maintenances']) }}" class="text-muted">
            {{ $asset->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Asset Maintenance Details</span>
    </li>
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Asset Maintenance Details
                </h3>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Description</span>
                                    </td>
                                    <td>
                                        {{ $assetMaintenance->description ?? '' }} 
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Start Date</span>
                                    </td>
                                    <td>
                                        {{ date('F j, Y', strtotime($assetMaintenance->start_date)) }} 
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> End Date</span>
                                    </td>
                                    <td>
                                        {{ date('F j, Y', strtotime($assetMaintenance->end_date)) }} 
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Cost</span>
                                    </td>
                                    <td>
                                        @money($assetMaintenance->cost, 'PHP')
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Is Submitted</span>
                                    </td>
                                    <td>
                                        @if($assetMaintenance->is_submitted)
                                            <i class="la la-check text-success"></i>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @livewire('supporting-files.index', ['fileId' => $assetMaintenance->id, 'fileType' => get_class($assetMaintenance)])
    @livewire('comments.index', ['modelId' => $assetMaintenance->id, 'modelType' => get_class($assetMaintenance)])
@endsection
