@extends('layouts.admin_blank')

@section('title', 'Under Maintenance')

@section('content')
    <div class="d-flex flex-col justify-content-center align-items-center h-100 w-100">
        @if (companyDetails('maintenance') == 'On')
            <img src="{{ asset('images/svg/under-maintenance.png') }}" class="h-250px gutter-b" alt="Under maintenance image.">
            <div class="w-100 d-flex flex-col align-items-center mb-5">
                <span class="text-3xl font-weight-bolder -mt-5">
                    We're Under Maintenance!
                </span>
            </div>
            <span class="font-weight-bold text-center">
                Our website is taking a quick nap for some maintenance. <br/>
                We'll be back up and running shortly, better than ever!
            </span>
        @else
            <div class="w-100 d-flex flex-col align-items-center mb-2">
                <img src="{{ asset('images/svg/done-maintenance.png') }}" class="h-250px mb-5" alt="Done maintenance image.">
                <span class="text-3xl font-weight-bolder">
                    We're Back!
                </span>
            </div>
            <span class="font-weight-bold text-center">
                We're sorry for the brief interruption.  <br/>
                The CYSTEAM is now fully functional again!
            </span>
            <div class="d-flex flex-col mt-5">
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary px-5">
                    Go to Dashboard
                </a>
            </div>
        @endif
    </div>
@endsection