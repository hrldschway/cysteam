@extends('layouts.admin')

@section('title', 'Create Agency')

@section('content')

{{-- Agencies Items Table --}}
<x-items-table 
    :items="$agencies" 
    :modelName="'Agency'" 
    :columns="['municipality:name', 'name', 'address']"
/>
{{-- Agencies Items Table --}}

@endsection


