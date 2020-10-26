@extends('layouts.admin')

@section('title', 'Purchase Requests')

@section('content')

{{-- Purchase Requests Items table --}}
<x-items-table 
    :items="$purchaseRequests"
    :modelName="'PurchaseRequest'"
    :columns="['name', 'description', 'state']"
    :actionLinks="['show', 'edit', 'destroy']"
/>
{{-- Purchase Requests Items table --}}

@endsection
