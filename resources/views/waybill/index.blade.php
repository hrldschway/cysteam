@extends('layouts.admin')

@section('title', 'Create Waybill')

@section('content')

{{-- Waybills Items Table --}}
<x-items-table 
    :items="$waybills" 
    :modelName="'Waybill'" 
    :columns="['transaction_number', 'voy_no', 'carrier', 'shipper', 'consignee', 'origin', 'destination']"
/>
{{-- Waybills Items Table --}}

@endsection


