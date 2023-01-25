@extends('layouts.admin')

@section('title', 'Loans')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">
            Overview
        </a>
    </li>
@endsection

@section('content')
    @livewire('loans.loan-index')
@endsection
