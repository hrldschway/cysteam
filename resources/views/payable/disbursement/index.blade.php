@extends('layouts.admin')

@section('title', 'Disbursements')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('disbursement.index')
@endsection

