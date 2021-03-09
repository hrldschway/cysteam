@extends('layouts.admin_blank')

@section('content')
<div class="container4">
    <div class="kitchen">
        <div class="kitchen__header d-flex align-self-start">
            <div class="ml-8 kitchen__header-logo">
                <a href="{{ route('dashboard') }}" class="text-secondary pos__header-logo--name">
                    <img src="{{ asset('images/logo/sd-logo-blue.png') }}" alt="" class="h-30 w-80">
                </a>
            </div>
        </div>
    </div>
    <div class="receipt d-flex justify-content-center">
        <div class="receipt__form d-flex flex-col align-items-center justify-content-center  d-flex justify-self-center align-self-start">
            <svg class="receipt__form-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            <span class="receipt__form-change">Change: ₱30.00</span>
            <div class="receipt__form-email d-flex align-items-center justify-content-center">
                <input type="email" class="receipt__form-email--field" placeholder="Enter email">
                <svg class="receipt__form-email--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                  </svg>
            </div>
            <div class="receipt__form-print d-flex align-items-center justify-content-center">
                <a href="#" class="receipt__form-print--label"><u>Print Receipt</u></a>
                <svg class="receipt__form-print--icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
                  </svg>
            </div>
            <button class="receipt__form-btn">CONTINUE</button>
        </div>
    </div>
</div>
@endsection