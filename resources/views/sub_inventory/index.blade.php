@extends('layouts.admin')

@section('title', 'Create Subinventory')

@section('content')

{{-- Items table --}}
<x-items-table :items="$subInventories" :modelName="'SubInventory'" :columns="['name', 'customer:personnel_name']" />
{{-- Items table --}}

@endsection
