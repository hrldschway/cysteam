@extends('layouts.admin_blank')

<div class="container2">
    <div class="kitchen d-flex flex-col">
        <div class="kitchen__header d-flex justify-content-between align-items-start">
            <div class="ml-8 kitchen__header-logo">
                <a href="{{ route('dashboard') }}" class="text-secondary pos__header-logo--name">
                    <span class="kitchen__header-logo--name-fine">
                        Sprinty<span class="kitchen__header-logo--name-bold">Digital
                        </span>
                    </span>
                </a>
            </div>
            <div class="kitchen__search mr-8 d-flex align-items-center">
                <input type="text" class="kitchen__search-field input-group h-10 p-5" placeholder="Search cart">
                <svg class="kitchen__search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
        <div class="kitchen__cart d-flex justify-content-start flex-nowrap">
            <div class="kitchen__cart-item">
                <div class="kitchen__cart-item-header d-flex justify-content-between">
                    <span class="kitchen__cart-item-header--number text-nowrap">Table# 1</span>
                    <span class="kitchen__cart-item-header--customer text-nowrap">Herald Jude</span>
                    <span class="kitchen__cart-item-header--status text-nowrap">Pending</span>
                </div>
                <div class="kitchen__cart-item-items">
                    <div class="kitchen__cart-item-items-head d-flex justify-content-between align-self-center">
                        <span class="kitchen__cart-item-items-head--item">Item</span>
                        <span class="kitchen__cart-item-items-head--quantity">Quantity</span>
                    </div>
                    <div class="kitchen__cart-item-items-body d-flex flex-col">
                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">233</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kitchen__cart-item">
                <div class="kitchen__cart-item-header d-flex justify-content-between">
                    <span class="kitchen__cart-item-header--number text-nowrap">Table# 2</span>
                    <span class="kitchen__cart-item-header--customer text-nowrap">Herald Jude</span>
                    <span class="kitchen__cart-item-header--done text-nowrap">Done</span>
                </div>
                <div class="kitchen__cart-item-items">
                    <div class="kitchen__cart-item-items-head d-flex justify-content-between align-self-center">
                        <span class="kitchen__cart-item-items-head--item">Item</span>
                        <span class="kitchen__cart-item-items-head--quantity">Quantity</span>
                    </div>
                    <div class="kitchen__cart-item-items-body d-flex flex-col">
                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">233</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kitchen__cart-item">
                <div class="kitchen__cart-item-header d-flex justify-content-between">
                    <span class="kitchen__cart-item-header--number text-nowrap">Table# 3</span>
                    <span class="kitchen__cart-item-header--customer text-nowrap">Herald Jude</span>
                    <span class="kitchen__cart-item-header--done text-nowrap">Done</span>
                </div>
                <div class="kitchen__cart-item-items">
                    <div class="kitchen__cart-item-items-head d-flex justify-content-between align-self-center">
                        <span class="kitchen__cart-item-items-head--item">Item</span>
                        <span class="kitchen__cart-item-items-head--quantity">Quantity</span>
                    </div>
                    <div class="kitchen__cart-item-items-body d-flex flex-col">
                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">233</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kitchen__cart-item">
                <div class="kitchen__cart-item-header d-flex justify-content-between">
                    <span class="kitchen__cart-item-header--number text-nowrap">Table# 4</span>
                    <span class="kitchen__cart-item-header--customer text-nowrap">Herald Jude</span>
                    <span class="kitchen__cart-item-header--done text-nowrap">Done</span>
                </div>
                <div class="kitchen__cart-item-items">
                    <div class="kitchen__cart-item-items-head d-flex justify-content-between align-self-center">
                        <span class="kitchen__cart-item-items-head--item">Item</span>
                        <span class="kitchen__cart-item-items-head--quantity">Quantity</span>
                    </div>
                    <div class="kitchen__cart-item-items-body d-flex flex-col">
                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">233</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kitchen__cart-item">
                <div class="kitchen__cart-item-header d-flex justify-content-between">
                    <span class="kitchen__cart-item-header--number text-nowrap">Table# 5</span>
                    <span class="kitchen__cart-item-header--customer text-nowrap">Herald Jude</span>
                    <span class="kitchen__cart-item-header--done text-nowrap">Done</span>
                </div>
                <div class="kitchen__cart-item-items">
                    <div class="kitchen__cart-item-items-head d-flex justify-content-between align-self-center">
                        <span class="kitchen__cart-item-items-head--item">Item</span>
                        <span class="kitchen__cart-item-items-head--quantity">Quantity</span>
                    </div>
                    <div class="kitchen__cart-item-items-body d-flex flex-col">
                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">233</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kitchen__cart-item">
                <div class="kitchen__cart-item-header d-flex justify-content-between">
                    <span class="kitchen__cart-item-header--number text-nowrap">Table# 6</span>
                    <span class="kitchen__cart-item-header--customer text-nowrap">Herald Jude</span>
                    <span class="kitchen__cart-item-header--done text-nowrap">Done</span>
                </div>
                <div class="kitchen__cart-item-items">
                    <div class="kitchen__cart-item-items-head d-flex justify-content-between align-self-center">
                        <span class="kitchen__cart-item-items-head--item">Item</span>
                        <span class="kitchen__cart-item-items-head--quantity">Quantity</span>
                    </div>
                    <div class="kitchen__cart-item-items-body d-flex flex-col">
                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">233</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kitchen__cart-item">
                <div class="kitchen__cart-item-header d-flex justify-content-between">
                    <span class="kitchen__cart-item-header--number text-nowrap">Table# 7</span>
                    <span class="kitchen__cart-item-header--customer text-nowrap">Arnold Schwarzenneger</span>
                    <span class="kitchen__cart-item-header--done text-nowrap">Done</span>
                </div>
                <div class="kitchen__cart-item-items">
                    <div class="kitchen__cart-item-items-head d-flex justify-content-between align-self-center">
                        <span class="kitchen__cart-item-items-head--item">Item</span>
                        <span class="kitchen__cart-item-items-head--quantity">Quantity</span>
                    </div>
                    <div class="kitchen__cart-item-items-body d-flex flex-col justify-content-start">
                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">233</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>

                        <div class="kitchen__cart-item-items-body-list d-flex justify-content-between align-items-center">
                            <div class="kitchen__cart-item-items-body-list-label d-flex justify-content-start">
                                <img class="kitchen__cart-item-items-body-list-label--pic" src="{{ asset('/images/logo/coke.jpg') }}" alt="">
                                <div class="kitchen__cart-item-items-body-list-label-labels d-flex flex-col">
                                    <span class="kitchen__cart-item-items-body-list-label-labels--name d-inline-block text-truncate">Coca-cola</span>
                                    <span class="kitchen__cart-item-items-body-list-label-labels--desc">350ml</span>
                                </div>
                            </div>
                            <span class="kitchen__cart-item-items-body-list-quantity">2</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>