@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('content')
{{-- Items table --}}
<x-items-table :items="$purchaseOrders" :modelName="'PurchaseOrder'" :columns="['name', 'description']"/>
{{-- Items table --}}
@endsection
