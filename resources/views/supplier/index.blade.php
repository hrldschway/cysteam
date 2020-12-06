@extends('layouts.admin')

@section('title', 'Create Supplier')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$suppliers" :columns="['name','email','address','contacts', 'tin', 'mode_of_payment']"/>
{{-- Items Table --}}
@endsection


