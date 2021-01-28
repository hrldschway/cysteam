@extends('layouts.admin')

@section('title', 'Create Brand')

@section('content')

{{-- Items table --}}
<x-items-table :items="$subInventories" :modeName="'SubInventory'" :columns="['name']" />
{{-- Items table --}}

@endsection
