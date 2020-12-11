@extends('layouts.admin')

@section('title', 'Show Medicine')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Medicine Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i>
            </a>

            <form class="d-inline" action="{{ route('medicines.destroy', $medicine->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Name</span>
                                </td>
                                <td>
                                    {{ $medicine->name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Generic Name</span>
                                </td>
                                <td>
                                    {{ $medicine->generic_name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Effects</span>
                                </td>
                                <td>
                                    {{ $medicine->effects }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Item Price</span>
                                </td>
                                <td>
                                    {{ $medicine->item_price }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Costing Method</span>
                                </td>
                                <td>
                                    {{ $medicine->costing_method }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Prescribed</span>
                                </td>
                                <td>
                                    @if($medicine->is_prescribed)
                                        <i class="la la-check text-success"></i>
                                    @else
                                        <i class="la la-remove text-danger"></i>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Reorder Point</span>
                                </td>
                                <td>
                                    {{ $medicine->reorder_point }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Category</span>
                                </td>
                                <td>
                                    {{ $medicine->category }}
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <span class="text-muted"> Brand</span>
                                </td>
                                <td>
                                    @if ($medicine->brand)
                                        <a href="{{ route('brands.show', $medicine->brand->id) }}">{{ $medicine->brand->name }}</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Documents: </span>
                                </td>
                                <td>
                                    <a href="{{ route('medias.show', ['medicines', $medicine->id]) }}" class="btn-link"> View Supporting Documents </a>
                                </td>
                            </tr>
                            </tr>
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

{{-- Items Table --}}
@include('medicine.inventories')
{{-- Items Table --}}

<div class="row">
    <div class="col-sm-4 table-responsive">
        <x-items-table :items="$labels" :modelName="'Label'" :columns="['name']" :header="['routeText' => 'Attach Label', 'routeName' => 'medicines.attachLabelForm', 'routeParameters' => $medicine->id]" :actionLinks="['show', 'destroy']" :detachParameters="[$medicine->id]" />
    </div>
    <div class="col-sm-4 table-responsive">
        <x-items-table :items="$suppliers" :modelName="'Supplier'" :columns="['name']" :header="['routeText' => 'Attach Supplier', 'routeName' => 'medicines.attachSupplierForm', 'routeParameters' => $medicine->id]" :actionLinks="['show', 'destroy']" :detachParameters="[$medicine->id]"/>
    </div>
    <div class="col-sm-4 table-responsive">
        <x-items-table :items="$manufacturers" :modelName="'Manufacturer'" :columns="['name']" :header="['routeText' => 'Attach Manufacturer', 'routeName' => 'medicines.attachManufacturerForm', 'routeParameters' => $medicine->id]" :actionLinks="['show', 'destroy']" :detachParameters="[$medicine->id]"/>
    </div>
</div>

@endsection
