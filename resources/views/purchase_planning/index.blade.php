@extends('layouts.admin')

@section('title', 'Purchase Planning')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('purchase-planning.index')

@endsection


