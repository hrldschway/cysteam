@extends('layouts.admin')

@section('title', 'Create Customer')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$customers" :modelName="'Customer'"/>
{{-- Items Table --}}
@endsection
