@extends('layouts.admin')

@section('title', 'Create Package')

@section('content')

{{-- Items table --}}
<x-items-table 
    :items="$packages" 
    :modelName="'Package'" 
    :columns="['waybill:transaction_number', 'type', 'quantity', 'measurement', 'description', 'remarks']"
/>
{{-- Items table --}}

@endsection


