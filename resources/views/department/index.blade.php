@extends('layouts.admin')

@section('title', 'Department')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Department</a>
</li>
@endsection

@section('content')

@livewire('department.index')

@endsection
