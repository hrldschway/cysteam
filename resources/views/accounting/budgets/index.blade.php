@extends('layouts.admin')

@section('title', 'Create Budget')

@section('content')
<div class="container">
    <h1>Budgets</h1>
    <a href="{{ route('budgets.create') }}" class="btn btn-primary mb-3">Create Budget</a>
    <div class="card">
        <div class="card-body">
            <livewire:accounting.budgets />
        </div>
    </div>
</div>
  @endsection