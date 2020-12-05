@extends('layouts.admin')

@section('title', 'Create Customer')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$customers" :modelName="'Customer'" :columns="['personnel_name', 'municipality:name','company', 'address', 'contact_number', 'email', 'tin', 'mode_of_payment', 'credit_limit']"/>
{{-- Items Table --}}
@endsection
