@extends('layouts.admin')

@section('title', 'Medicines')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$medicines" :modelName="'Medicine'" :columns="['name', 'generic_name', 'item_price', 'effects', 'costing_method', 'is_prescribed', 'reorder_point']"/>
{{-- Items Table --}}

@endsection
