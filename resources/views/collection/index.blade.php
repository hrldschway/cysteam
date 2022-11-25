@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
	<li class="breadcrumb-item">
		<a class="text-muted" href="{{ route('collections.index') }}">Overview</a>
    </li>
    
    <li class="breadcrumb-item">
        <a href="{{ route('collections.statementOfAccounts') }}" class="text-dark">All Transactions</a>
    </li>

	<li class="breadcrumb-item">
        <a  href="{{ route('collections.collectionPerformance') }}" class="text-dark">Collection Performance</a>
    </li>
@endsection

@section('content')
    <div class="row">
        {{-- Total Outstanding Balance --}}
        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">@money($totalReceivables ?? 0, 'PHP')</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Receivables
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-coins text-success icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Total Outstanding Balance --}}

        {{-- Customers --}}
        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $totalCustomers }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Customers
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-users-1 text-primary icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Customers --}}
    </div>
    @livewire('collection.index')
@endsection