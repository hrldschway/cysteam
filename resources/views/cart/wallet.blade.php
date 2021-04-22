@extends('layouts.admin')

@section('title', 'Wallet Confirmation')

@section('content')
<div class="wallet">
    <div class="wallet__balance d-flex flex-col">
        <span class="wallet__balance-value">
            ₱200
        </span>
        <span class="wallet__balance-label">
            Previous Balance
        </span>
    </div>
    <div class="wallet__addition d-flex align-items-center">
        <div class="wallet__addition-value d-flex flex-col">
            <span class="wallet__addition-value-money">
                ₱1000
            </span>
            <span class="wallet__addition-value-label">
                Added to your wallet
            </span>
        </div>
        <div class="wallet__addition-icon">
            <img src="{{ asset('images/logo/SD/arrow-right-2.gif') }}" alt="">
        </div>
        <div class="wallet__addition-total d-flex flex-col justify-content-center">
            <span class="wallet__addition-total-money">
                ₱1200
            </span>
            <span class="wallet__addition-total-label">
                Total Balance in your wallet
            </span>
           
        </div>
    </div>
    <div class="wallet__credit">
        <span class="wallet__credit-memo">
            Credit Memo
        </span>
    </div>
    <div class="wallet__button">
        <a href="#">Done</a>
    </div>
</div>
@endsection