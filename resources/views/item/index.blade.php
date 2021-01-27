@extends('layouts.admin')

@section('title', 'Items')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('items.export') }}">
            <i class="icon-xl la la-download"></i> Export
        </a>

        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('items.importForm') }}">
            <i class="icon-xl la la-upload"></i> Import
        </a>
    </div>
</div>

{{-- Items Table --}}
<x-items-table :items="$items" :modelName="'Item'" :columns="['category:name', 'brand:name', 'section:name', 'name', 'price', 'costing_method', 'reorder_point']"/>
{{-- Items Table --}}

@endsection
