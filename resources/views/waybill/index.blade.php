@extends('layouts.admin')

@section('title', 'Create Waybill')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Waybills</a>
    </li>
@endsection

@section('content')
    @livewire('waybills.index')
@endsection


