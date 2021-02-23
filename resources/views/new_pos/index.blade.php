@extends('layouts.admin_blank')

<div class="container1 d-flex justify-content-between">
    <div class="left-side">
        <div class="pos__header d-flex justify-content-between bg-blue align-items-center">
            <div class="ml-8">
                <a href="{{ route('dashboard') }}" class="text-secondary"><h2>Sprinty<span class="font-bold">Digital</span></h2></a>
            </div>
            <div class="search m-8 d-flex align-items-center">
                <input type="text" class="search__field input-group h-10 p-5" placeholder="Search Item">
                <svg class="search__icon h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
        <div class="menu d-flex justify-content-start align-items-center">
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">All Items</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Food</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Alcohol</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Cold Drinks</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Appliances</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Essentials</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Kitchenomics</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Hardware</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Beverages</a>
            <a href="#" class="menu__item text-secondary mr-8 text-nowrap">Tea</a>
        </div>
        <div class="items d-flex justify-content-evenly justify-self-center flex-wrap ml-20 pr-5">
            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a>  

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a>
            
            <a href="#" class="items__item d-flex flex-col justify-content-between mr-8 mt-8">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col">
                        <span class="items__item-info-title--name text-secondary">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end text-danger">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 
        </div>
    </div>
    <div class="right-side">
        <div class="transaction p-5">
            <div class="transaction__header d-flex justify-content-between">
                <span class="transaction__header--1">Transaction</span>
                <div class="transaction__header-2 d-flex align-items-center">
                    <svg class="transaction__header-2--icon h-9 w-10 mr-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <button type="submit" class="transaction__header-2--btn">Clear all</button>
                </div>
            </div>
            <div class="transaction__customer d-flex align-items-center">
                <input type="text" class="transaction__customer-field" placeholder="Customer">
                <svg class="transaction__customer-icon h-10 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
            </div>
        </div>
    </div>
</div>
