@extends('layouts.admin')

@section('title', 'Create Barangay')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('municipalities.index') }}" class="text-primary">Municipality</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Barangay</a>
    </li>
@endsection

@section('content')

@livewire('barangay.index')

@endsection


