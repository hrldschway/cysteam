@extends('layouts.admin')

@section('title', 'Create Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Categories</a>
    </li>
@endsection

@section('content')

@livewire('category.index')

@endsection
