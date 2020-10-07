@extends('layouts.admin')

@section('title', 'Create Supplier')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$suppliers" :modelName="'Supplier'"/>
{{-- Items Table --}}
@endsection


