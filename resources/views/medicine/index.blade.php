@extends('layouts.admin')

@section('title', 'Medicines')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('medicines.export') }}">
            <i class="icon-xl la la-download"></i> Export
        </a>

        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('medicines.importForm') }}">
            <i class="icon-xl la la-upload"></i> Import
        </a>
    </div>
</div>

{{-- Items Table --}}
<x-items-table :items="$medicines" :modelName="'Medicine'" :columns="['name', 'generic_name', 'item_price', 'effects', 'costing_method', 'is_prescribed', 'reorder_point', 'brand:name']"/>
{{-- Items Table --}}

@endsection
