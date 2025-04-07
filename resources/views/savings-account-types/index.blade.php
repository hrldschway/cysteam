@extends('layouts.admin')

@section('title', 'Savings Account Types')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">
        <a href="#" class="text-dark">Savings Account Types</a>
    </li>
@endsection

@section('content')
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">
                            <span class="d-block text-dark font-weight-bolder">Savings Account Types</span>
                            <span class="d-block text-muted mt-2 font-size-sm">Manage account types offered to customers</span>
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!-- Change to use Livewire's openModal method -->
                        <button type="button" class="btn btn-primary font-weight-bold" onclick="Livewire.emit('openCreateAccountTypeModal')">
                            <i class="flaticon-add icon-md"></i>
                            New Account Type
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @livewire('savings-account.types.index')
                </div>
            </div>
        </div>
    </div>
@endsection