@extends('layouts.admin')

@section('title', 'Create Inventory')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$inventories" :exceptColumns="['medicine_id', 'user_id']" :relatedModels="['medicine']"/>
{{-- Items Table --}}

@endsection


