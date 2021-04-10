@extends('layouts.admin')

@section('title', 'Trucking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Truckings</a>
</li>
@endsection

@section('content')
@livewire('trucking.index')
@endsection
