@extends('layouts.admin')

@section('title', 'Add Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">
            Upload Lending Database
        </a>
    </li>
@endsection

@section('content')
    @livewire('lending.database-uploader', key('lending-database-uploader'))
@endsection
