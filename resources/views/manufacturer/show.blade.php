@extends('layouts.admin')

@section('title', 'Show Manufacturer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('manufacturers.index') }}" class="text-muted">Manufacturers</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Manufacturer Details</a>
    </li>
@endsection

@section('content')
    <!--begin::Card-->
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Manufacturer Details
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('manufacturers.edit', $manufacturer->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-pencil" text-success mr-5></i>
                </a>

                <form class="d-inline" action="{{ route('manufacturers.destroy', $manufacturer->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger font-weight-bolder m-2"
                        type="submit">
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
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Name</span>
                                    </td>
                                    <td>
                                        {{ $manufacturer->name }}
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
    <!--end::Card-->

    <div class="row">
        <div class="col-sm-12">
            {{-- Items Table --}}
            <x-items-table
                :items="$items"
                :modelName="'Item'"
                :columns="['name', 'generic_name', 'effects', 'price']"
                :actionLinks="['show', 'destroy']"
                :header="[
                    'routeName' => 'manufacturers.attachItemForm',
                    'routeParameters' => $manufacturer->id,
                    'routeText' => 'Attach Item']"
                :detachParameters="[$manufacturer->id]" />
            {{-- Items Table --}}
        </div>
    </div>
@endsection
