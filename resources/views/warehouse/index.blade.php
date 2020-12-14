@extends('layouts.admin')

@section('title', 'Create Warehouse')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$warehouses" :modelName="'Warehouse'" :columns="['name']"/>
{{-- Items Table --}}
@endsection


