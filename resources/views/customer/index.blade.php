@extends('layouts.admin')

@section('title', 'Create Customer')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$customers" :modelName="'Customer'" :columns="['personnel_name', 'company', 'details', 'address', 'contact_number', 'email', 'mode_of_payment', 'credit_limit']"/>
{{-- Items Table --}}
@endsection
