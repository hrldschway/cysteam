@extends('layouts.admin')

@section('title', 'Add Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collaterals.index') }}" class="text-primary">Overview</a>
    </li>
    @if(App\Models\Borrower::whereId(request()->borrowerId)->exists())
        <li class="breadcrumb-item">
            <a href="{{ route('borrowers.show', request()->borrowerId) }}" class="text-primary">
                {{ App\Models\Borrower::find(request()->borrowerId)->customer->name }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a class="text-muted">Create Collateral</a>
    </li>
@endsection

@section('content')
	@livewire('borrowers.collateral-form', ['borrowerId' => $borrower->id])
@endsection

