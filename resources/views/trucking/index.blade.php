@extends('layouts.admin')

@section('title', 'Trucking')

@section('showDateFilterNoTime', true)

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
@livewire('trucking.index')
@endsection
