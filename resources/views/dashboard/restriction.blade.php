@extends('layouts.admin_blank')

@section('title', 'Restriction')

@section('content')
    <div class="d-flex flex-col justify-content-center align-items-center h-100">
        @if(companyDetails('subscription') == 'Deactivated')
            <div class="w-100 d-flex flex-col align-items-center mb-5">
                <i class="flaticon2-warning text-danger icon-5x"></i>
                <span class="text-3xl font-weight-bolder -mt-5">
                    ACTION NEEDED: SUBSCRIPTION
                </span>
            </div>
            <span class="font-weight-bold text-center">
                To regain full access, please make a payment towards your outstanding balance. <br/>
                Once your payment is confirmed, your subscription will be reactivated.
            </span>
        @else
            <div class="w-100 d-flex flex-col align-items-center mb-2">
                <i class="la la-check-circle text-success icon-9x"></i>
                <span class="text-3xl font-weight-bolder">
                    SUBSCRIPTION ACTIVATED
                </span>
            </div>
            <span class="font-weight-bold text-center">
                Welcome back! Your dashboard awaits. <br/>
                Click the button below to access your dashboard.
            </span>
            <div class="d-flex flex-col mt-5">
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary px-5">
                    Go to Dashboard
                </a>
            </div>
        @endif
    </div>
@endsection