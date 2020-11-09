@extends('layouts.admin')

@section('title', 'Truckings')

@section('content')

{{-- Truckings Items table --}}
<x-items-table 
    :items="$truckings"
    :modelName="'Trucking'"
    :columns="['trucking_id', 'medicine:name', 'quantity', 'gross_sales', 'vatable_sales', 'vat_amount', 'trucking_state']"
    :actionLinks="['show']"
    :hideCardToolbar="true"
/>
{{-- Truckings Items table --}}

@endsection
