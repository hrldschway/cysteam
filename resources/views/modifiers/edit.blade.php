@extends('layouts.admin')

@section('title', 'Edit Modifier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.show', $modifier->id) }}" class="text-primary">Modifiers Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Modifier</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Modifier</h3>
                </div>
                <div class="card-body">
                    @livewire('modifiers.form', ['modifierId' => $modifier->id])
                </div>
            </div>
        </div>
    </div>
@endsection
