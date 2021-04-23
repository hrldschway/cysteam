@extends('layouts.admin')

@section('title', 'Create Municipality')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Municipality</a>
    </li>
@endsection

@section('content')

@livewire('municipality.index')

@endsection


