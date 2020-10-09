@extends('layouts.admin')

@section('title', 'Medicines')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$medicines" :columns="['name', 'generic_name', 'item_price', 'effects', 'is_prescribed']"/>
{{-- Items Table --}}

@endsection
