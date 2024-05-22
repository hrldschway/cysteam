@extends('layouts.admin_blank')

@section('title', 'Restriction')

@section('content')
    <div class="d-flex flex-col justify-content-center align-items-center h-100">
        <div class="w-100 d-flex flex-col align-items-center mb-5">
            <i class="flaticon2-warning text-danger icon-5x"></i>
            <span class="text-3xl font-weight-bolder -mt-5">
                Account Restricted!
            </span>
        </div>
        <span class="font-weight-bold text-center">
            To regain full access, please settle your outstanding payments. <br/>
            Once your payment is confirmed, your account restrictions will be lifted.
        </span>
        @if(!env('RESTRICTED'))
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary mt-5">
                Refresh
            </a>
        @endif
    </div>
@endsection