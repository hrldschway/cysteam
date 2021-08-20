@extends('layouts.admin')

@section('title', 'Boking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="">Overview</a>
</li>
@endsection

@section('content')

@livewire('booking.index')

@endsection
