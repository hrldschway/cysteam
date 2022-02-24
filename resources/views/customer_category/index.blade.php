@extends('layouts.admin')

@section('title', 'Create Customer Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
@livewire('customer-category.index')
@endsection
