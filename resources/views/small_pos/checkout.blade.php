@extends('layouts.admin_blank')

@section('content')
<div class="container3">
    <div class="kitchen">
        <div class="kitchen__header d-flex align-self-start">
            <div class="ml-8 kitchen__header-logo">
                <a href="{{ route('dashboard') }}" class="text-secondary pos__header-logo--name">
                    {{-- <span class="kitchen__header-logo--name-fine">
                        sprinty<span class="kitchen__header-logo--name-bold">digital
                        </span>
                    </span> --}}
                    <img src="{{ asset('images/logo/sd-logo-blue.png') }}" alt="" class="h-30 w-80">
                </a>
            </div>
        </div>
    </div>
    <div class="sub-container d-flex align-items-center">
        <div class="payment">
            <h2 class="payment__label text-center">
                Payment
            </h2>
            <div class="payment__transaction d-flex justify-content-between flex-col">
                <div class="d-flex justify-content-start flex-col">
                    <div class="payment__transaction-header d-flex justify-content-around align-items-center">
                        <span class="payment__transaction-header--order">Order# 1</span>
                        <span class="payment__transaction-header--customer">Chloe Grace Moretz</span>
                    </div>
                    <div class="payment__transaction-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Items</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Discount</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">Coca-cola</th>
                                    <td>2</td>
                                    <td>
                                        <input type="text" class="table-input" placeholder="Enter discount">
                                    </td>
                                    <td>₱20.00</td>
                                    <td>₱40.00</td>
                                </tr>
        
                                <tr>
                                    <th scope="row">Coca-cola</th>
                                    <td>2</td>
                                    <td>
                                        <input type="text" class="table-input" placeholder="Enter discount">
                                    </td>
                                    <td>₱20.00</td>
                                    <td>₱40.00</td>
                                </tr>
        
                                <tr>
                                    <th scope="row">Coca-cola</th>
                                    <td>2</td>
                                    <td>
                                        <input type="text" class="table-input" placeholder="Enter discount">
                                    </td>
                                    <td>₱20.00</td>
                                    <td>₱40.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>    
                </div>
                <div class="payment__transaction-total d-flex justify-content-end">
                    <span class="payment__transaction-total--label">Total Payable:</span>
                    <span class="payment__transaction-total--value">₱120.00</span>
                </div>
            </div>
        </div>
        <div class="charge d-flex flex-col align-self-center align-items-center justify-content-center justify-self-center">
            <div class="charge__total d-flex justify-content-between">
                <span class="charge__total--label">Total Payable:</span>
                <span class="charge__total--value">₱120.00</span>
            </div>
            <div class="charge__amount d-flex justify-content-between">
                <span class="charge__amount--label">Total Amount:</span>
                <input type="text" class="charge__amount--field text-right" placeholder="Enter amount">
            </div>
            <a href="{{ route('small_pos.receipt') }}" class="charge__btn text-center">CHARGE</a>
        </div>
    </div>
</div>
@endsection
