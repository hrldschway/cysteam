@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column-fluid">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Savings Account Summary Dashboard -->
                @livewire('savings-accounts.savings-account-summary', [
                    'borrowerId' => $borrowerId ?? null, 
                    'period' => $period ?? '6months'
                ])
                <!-- Other content... -->
            </div>
        </div>
    </div>
</div>
@endsection
