@extends('layouts.admin')

@section('title', 'Add Batch Delivery')

@section('content')

    @livewire('batch-deliveries.form', key($user->id))

@endsection
