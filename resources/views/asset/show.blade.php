@extends('layouts.admin')

@section('title', 'Show Asset')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('assets.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Asset Details</span>
    </li>
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Asset Details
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
                                        {{ $asset->name }} 
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Description</span>
                                    </td>
                                    <td>
                                        {{ $asset->description ?? '' }} 
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Asset Category</span>
                                    </td>
                                    <td>
                                        @if($asset->assetCategory)
                                            <a href="{{ route('assets.categoryDetails', $asset->assetCategory->id) }}" target="_blank">
                                                {{ $asset->assetCategory->name }}
                                            </a> 
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Asset Location</span>
                                    </td>
                                    <td>
                                        @if($asset->assetLocation)
                                            <a href="{{ route('assets.locationDetails', $asset->assetLocation->id) }}" target="_blank">
                                                {{ $asset->assetLocation->name }}
                                            </a> 
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Assign To</span>
                                    </td>
                                    <td>
                                        @php
                                            $employee = App\Models\Employee::find($asset->assign_to);
                                        @endphp
                                        @if($employee)
                                            <a href="{{ route('employees.show', $asset->assign_to) }}" target="_blank">
                                                {{ $employee->full_name }} 
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Purchase Date</span>
                                    </td>
                                    <td>
                                        {{ date('F j, Y', strtotime($asset->purchase_date)) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Purchase Price</span>
                                    </td>
                                    <td>
                                        @money($asset->purchase_price, 'PHP')
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Tag</span>
                                    </td>
                                    <td>
                                        {{ $asset->tag ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Serial Number</span>
                                    </td>
                                    <td>
                                        {{ $asset->serial_number ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Manufacturer</span>
                                    </td>
                                    <td>
                                        {{ $asset->manufacturer ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Model</span>
                                    </td>
                                    <td>
                                        {{ $asset->model ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Status</span>
                                    </td>
                                    <td>
                                        {{ $asset->status }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> 
    </div>
    @livewire('assets.maintenances.index', ['assetId' => $asset->id])
    @livewire('supporting-files.index', ['fileId' => $asset->id, 'fileType' => get_class($asset)])
    @livewire('comments.index', ['modelId' => $asset->id, 'modelType' => get_class($asset)])
@endsection
