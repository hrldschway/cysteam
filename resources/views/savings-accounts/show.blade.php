@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column-fluid">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @livewire('savings-accounts.savings-account-details', ['accountId' => $savingsAccount->id])
            </div>
        </div>
    </div>
</div>

@livewire('savings-accounts.savings-account-deposit')
@livewire('savings-accounts.savings-account-withdrawal')
@endsection
