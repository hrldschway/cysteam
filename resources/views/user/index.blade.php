@extends('layouts.admin')

@section('title', 'Create User')

@section('content')

{{-- Users Items Table --}}
<x-items-table 
    :items="$users" 
    :modelName="'User'" 
    :columns="['name', 'email']"
/>
{{-- Users Items Table --}}

@endsection
