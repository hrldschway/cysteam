@extends('layouts.admin_blank')

<div class="container1 d-flex justify-content-between">
    <div class="left-side">
        <div class="pos__header d-flex justify-content-between align-items-start my-5">
            <div class="ml-8 pos__header-logo">
                <a href="{{ route('dashboard') }}" class="text-secondary pos__header-logo--name">
                    <span class="pos__header-logo--name-fine">
                        Sprinty<span class="pos__header-logo--name-bold">Digital
                        </span>
                    </span>
                </a>
            </div>
            <div class="search mr-8 d-flex align-items-center">
                <input type="text" class="search__field input-group h-10 p-5" placeholder="Search Item">
                <svg class="search__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
        <div class="menu">
            <div class="menu__items d-flex justify-content-start align-items-center">
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">All Items</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Food</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Alcohol</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Cold Drinks</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Appliances</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Essentials</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Kitchenomics</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Hardware</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Beverages</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Tea</a>
            </div>
        </div>
        <div class="items d-flex justify-content-start align-items-start flex-wrap">
            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-colaasdasdasdasdasd</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱200000.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱175.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-35 w-35 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a>  

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a> 

            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
                    <div class="items__item-info-pic d-flex align-self-end">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="h-30 w-30 d-flex align-self-center" alt="">
                    </div>
                </div>
            </a>
            
            <a href="#" class="items__item d-flex flex-col justify-content-between">
                <div class="items__item-info d-flex flex-col justify-content-between">
                    <div class="items__item-info-title d-flex flex-col justify-content-start">
                        <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                        <span class="items__item-info-title--desc">350ml</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="items__item-info-price d-flex align-self-end">₱20.00</span>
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
                    <a href="#">
                        <svg class="transaction__header-2--icon  mr-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </a>
                    <button type="submit" class="transaction__header-2--btn">Clear all</button>
                </div>
            </div>
            <div class="transaction__customer d-flex align-items-center">
                <input type="text" class="transaction__customer-field" placeholder="Customer">
            </div>
            <div class="transaction__items">
                <div class="transaction__items-item d-flex justify-content-between align-items-center">
                    <div class="transaction__items-item-label d-flex align-items-center col-4 justify-self-start">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="transaction__items-item-label--pic mr-2" alt="">
                        <div class="transaction__items-item-label-labels d-flex flex-col">
                            <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">Coca-colaasdasdasdasdas</span>
                            <span class="transaction__items-item-label-labels--desc">350ml</span>
                        </div>
                    </div>
                    <div class="transaction__items-item-quantity d-flex justify-content-center col-4 justify-self-center">
                        <a href="#" class="transaction__items-item-quantity-del text-danger">
                            <svg class="transaction__items-item-quantity-del--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                              </svg>
                        </a>
                        <input type="text" class="transaction__items-item-quantity-field mx-1" value="1">
                        <a href="#" class="transaction__items-item-quantity-add text-secondary">
                            <svg class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                              </svg>
                        </a>
                    </div>
                    <div class="transaction__items-item-price col-4">
                        <span class="transaction__items-item-price-label">₱200000.00</span>
                    </div>
                </div>
                
                <div class="transaction__items-item d-flex align-items-center">
                    <div class="transaction__items-item-label d-flex align-items-center col-4">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="transaction__items-item-label--pic mr-2" alt="">
                        <div class="transaction__items-item-label-labels d-flex flex-col">
                            <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                            <span class="transaction__items-item-label-labels--desc">350ml</span>
                        </div>
                    </div>
                    <div class="transaction__items-item-quantity d-flex justify-content-center col-4">
                        <a href="#" class="transaction__items-item-quantity-sub text-secondary">
                            <svg class="transaction__items-item-quantity-sub--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                              </svg>
                        </a>
                        <input type="text" class="transaction__items-item-quantity-field mx-1" value="2">
                        <a href="#" class="transaction__items-item-quantity-add text-secondary">
                            <svg class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                              </svg>
                        </a>
                    </div>
                    <div class="transaction__items-item-price col-4">
                        <span class="transaction__items-item-price-label">₱4540.00</span>
                    </div>
                </div>

                <div class="transaction__items-item d-flex align-items-center">
                    <div class="transaction__items-item-label d-flex align-items-center col-4">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="transaction__items-item-label--pic mr-2" alt="">
                        <div class="transaction__items-item-label-labels d-flex flex-col">
                            <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                            <span class="transaction__items-item-label-labels--desc">350ml</span>
                        </div>
                    </div>
                    <div class="transaction__items-item-quantity d-flex justify-content-center col-4">
                        <a href="#" class="transaction__items-item-quantity-sub text-secondary">
                            <svg class="transaction__items-item-quantity-sub--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                              </svg>
                        </a>
                        <input type="text" class="transaction__items-item-quantity-field mx-1" value="2">
                        <a href="#" class="transaction__items-item-quantity-add text-secondary">
                            <svg class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                              </svg>
                        </a>
                    </div>
                    <div class="transaction__items-item-price col-4">
                        <span class="transaction__items-item-price-label">₱4540.00</span>
                    </div>
                </div>

                <div class="transaction__items-item d-flex align-items-center">
                    <div class="transaction__items-item-label d-flex align-items-center col-4">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="transaction__items-item-label--pic mr-2" alt="">
                        <div class="transaction__items-item-label-labels d-flex flex-col">
                            <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                            <span class="transaction__items-item-label-labels--desc">350ml</span>
                        </div>
                    </div>
                    <div class="transaction__items-item-quantity d-flex justify-content-center col-4">
                        <a href="#" class="transaction__items-item-quantity-sub text-secondary">
                            <svg class="transaction__items-item-quantity-sub--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                              </svg>
                        </a>
                        <input type="text" class="transaction__items-item-quantity-field mx-1" value="2">
                        <a href="#" class="transaction__items-item-quantity-add text-secondary">
                            <svg class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                              </svg>
                        </a>
                    </div>
                    <div class="transaction__items-item-price col-4">
                        <span class="transaction__items-item-price-label">₱4540.00</span>
                    </div>
                </div>

                <div class="transaction__items-item d-flex align-items-center">
                    <div class="transaction__items-item-label d-flex align-items-center col-4">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="transaction__items-item-label--pic mr-2" alt="">
                        <div class="transaction__items-item-label-labels d-flex flex-col">
                            <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                            <span class="transaction__items-item-label-labels--desc">350ml</span>
                        </div>
                    </div>
                    <div class="transaction__items-item-quantity d-flex justify-content-center col-4">
                        <a href="#" class="transaction__items-item-quantity-sub text-secondary">
                            <svg class="transaction__items-item-quantity-sub--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                              </svg>
                        </a>
                        <input type="text" class="transaction__items-item-quantity-field mx-1" value="2">
                        <a href="#" class="transaction__items-item-quantity-add text-secondary">
                            <svg class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                              </svg>
                        </a>
                    </div>
                    <div class="transaction__items-item-price col-4">
                        <span class="transaction__items-item-price-label">₱4540.00</span>
                    </div>
                </div>

                <div class="transaction__items-item d-flex align-items-center">
                    <div class="transaction__items-item-label d-flex align-items-center col-4">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="transaction__items-item-label--pic mr-2" alt="">
                        <div class="transaction__items-item-label-labels d-flex flex-col">
                            <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                            <span class="transaction__items-item-label-labels--desc">350ml</span>
                        </div>
                    </div>
                    <div class="transaction__items-item-quantity d-flex justify-content-center col-4">
                        <a href="#" class="transaction__items-item-quantity-sub text-secondary">
                            <svg class="transaction__items-item-quantity-sub--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                              </svg>
                        </a>
                        <input type="text" class="transaction__items-item-quantity-field mx-1" value="2">
                        <a href="#" class="transaction__items-item-quantity-add text-secondary">
                            <svg class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                              </svg>
                        </a>
                    </div>
                    <div class="transaction__items-item-price col-4">
                        <span class="transaction__items-item-price-label">₱4540.00</span>
                    </div>
                </div>

                <div class="transaction__items-item d-flex align-items-center">
                    <div class="transaction__items-item-label d-flex align-items-center col-4">
                        <img src="{{ asset('/images/logo/coke.jpg') }}" class="transaction__items-item-label--pic mr-2" alt="">
                        <div class="transaction__items-item-label-labels d-flex flex-col">
                            <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">Coca-cola</span>
                            <span class="transaction__items-item-label-labels--desc">350ml</span>
                        </div>
                    </div>
                    <div class="transaction__items-item-quantity d-flex justify-content-center col-4">
                        <a href="#" class="transaction__items-item-quantity-sub text-secondary">
                            <svg class="transaction__items-item-quantity-sub--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                              </svg>
                        </a>
                        <input type="text" class="transaction__items-item-quantity-field mx-1" value="2">
                        <a href="#" class="transaction__items-item-quantity-add text-secondary">
                            <svg class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                              </svg>
                        </a>
                    </div>
                    <div class="transaction__items-item-price col-4">
                        <span class="transaction__items-item-price-label">₱45405.00</span>
                    </div>
                </div>
            </div>
            <div class="transaction__vat">
                <div class="transaction__vat-sales d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-sales--label label-text text-secondary">Vatable Sales:</span>
                    <span class="transaction__vat-sales--value label-text text-secondary">₱500.00</span>
                </div>
                <div class="transaction__vat-amount d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-amount--label label-text text-secondary">Vatable Amount:</span>
                    <span class="transaction__vat-amount--value label-text text-secondary">₱50.00</span>
                </div>
                <div class="transaction__vat-discount d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-discount--label label-text text-secondary">Discount:</span>
                    <span class="transaction__vat-discount--value label-text text-secondary">₱0.00</span>
                </div>
                <div class="transaction__vat-total d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-total--label total-text text-secondary">Total:</span>
                    <span class="transaction__vat-total--value total-text text-secondary">₱550.00</span>
                </div>
            </div>
            <div class="transaction__btn d-flex flex-col">
                <a href="#" class="transaction__btn-checkout text-white">CHECKOUT</a>
                <a href="#" class="transaction__btn-save text-white">SAVE</a>
            </div>
        </div>
    </div>
</div>
