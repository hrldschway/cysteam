@extends('layouts.admin')

@section('title', 'Users')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Users</a>
    </li>
@endsection

@section('content')

{{-- Users Items Table --}}
<x-items-table 
    :items="$users" 
    :modelName="'User'" 
    :columns="['name', 'email']"
/>
{{-- Users Items Table --}}

@endsection
