@extends('layouts.admin')

@section('title', 'Deductions')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Deductions</a>
    </li>
@endsection

@section('content')

    @livewire('deduction.index')

@endsection