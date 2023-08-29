@extends('layouts.admin')

@section('title', 'Show Asset Location')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('assets.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('assets.locations') }}" class="text-muted">Asset Locations Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Asset Location Details</span>
    </li>
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Asset Location Details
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
                                        <span class="text-muted"> Name</span>
                                    </td>
                                    <td>
                                        {{ $assetLocation->name }} 
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Description</span>
                                    </td>
                                    <td>
                                        {{ $assetLocation->description ?? '' }} 
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Department</span>
                                    </td>
                                    <td>
                                        @if($assetLocation->department)
                                            {{ $assetLocation->department->name }} 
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
    @livewire('supporting-files.index', ['fileId' => $assetLocation->id, 'fileType' => get_class($assetLocation)])
    @livewire('comments.index', ['modelId' => $assetLocation->id, 'modelType' => get_class($assetLocation)])
@endsection
