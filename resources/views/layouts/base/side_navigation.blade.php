<!--begin::Aside-->
<div class="aside aside-left  aside-fixed  d-flex flex-column flex-row-auto" id="kt_aside">
    <!--begin::Brand-->
    <div class="brand flex justify-content-start " id="kt_brand">
        <!--begin::Logo-->
        <a href="{{ route('dashboard') }}" class="brand-logo">
            <img src="{{ asset('/images/logo/SD/CYSTEAM-Logo-200-55.png') }}" style="height: 35px">
        </a>
        <!--end::Logo-->
    </div>
    <!--end::Brand-->

    <!--begin::Aside Menu-->
    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">

        <!--begin::Menu Container-->
        <div id="kt_aside_menu" class="aside-menu my-4 " data-menu-vertical="1"
            data-menu-scroll="1"data-menu-dropdown-timeout="500">
            <!--begin::Menu Nav-->
            <ul class="menu-nav ">
                @if (auth()->user() &&
                        !auth()->user()->hasExactRoles('Agent'))
                    <li class="menu-item @route(['dashboard', 'lendingDashboards.*']) menu-item-active @endroute"
                        aria-haspopup="true">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <span class="menu-text">Dashboard</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user() &&
                        auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser', 'Accountant']))
                    {{-- Main Application --}}
                    <li class="menu-section ">
                        <h4 class="menu-text">Main Application</h4>
                        <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                    </li>
                    {{-- Main Application --}}

                    {{-- POS --}}
                    {{-- To do: to remove --}}
                    @if (ENV('MODULE_POS'))
                        @can('carts_access')
                            <li class="menu-item menu-item-submenu @route('pos.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('pos.index') }}" class="menu-link">
                                    <span class="menu-text">POS</span>
                                </a>
                            </li>
                        @endcan
                    @endif
                    {{-- POS --}}

                    {{-- Bookings --}}
                    @if (ENV('BOOKING'))
                        @can('bookings_access')
                            <li class="menu-item menu-item-submenu
                                @route(['bookings.*', 'bookingItems.*']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('bookings.index') }}" class="menu-link menu-toggle d-flex align-items-center">
                                    <span class="menu-text">Booking</span>
                                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Approver']) && env('BOOKING_APPROVAL'))
                                        @livewire('bookings.red-dot-notification')
                                    @endif
                                </a>
                            </li>
                        @endcan
                    @endif
                    {{-- Bookings --}}
                @endif

                {{-- Lending --}}
                @if (ENV('LENDING'))
                    <li class="menu-item menu-item-submenu
                        @route([
                                'borrowers.*',
                                'loans.*',
                                'customerDivisions.*',
                                'collaterals.*',
                                'collateralTypes.*',
                                'borrowerGroups.*',
                                'loanFunds.*',
                            ])
                            menu-item-active menu-item-open
                        @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="javascript:;" class="menu-link menu-toggle">
                            <span class="menu-text">Lending</span>
                            <i class="menu-arrow"></i>
                        </a>
						<div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route(['loans.allAmortizationSchedules']) menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('loans.allAmortizationSchedules') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">All Amortizations</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route(['borrowers.index', 'borrowers.show', 'loans.show']) menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('borrowers.index') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Borrower Overview</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route('borrowers.borrowerApplications') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('borrowers.borrowerApplications') }}"
                                        class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Borrower Applications</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

						@if (ENV('LOAN_FUND'))
							<div class="menu-submenu ">
								<i class="menu-arrow"></i>
								<ul class="menu-subnav">
									<li class="menu-item menu-item-submenu
										@route('loanFunds.*') menu-item-active @endroute"
										aria-haspopup="true" data-menu-toggle="hover">
										<a href="{{ route('loanFunds.index') }}" class="menu-link menu-toggle">
											<i class="menu-bullet menu-bullet-line">
												<span></span>
											</i>
											<span class="menu-text">Loan Funds</span>
										</a>
									</li>
								</ul>
							</div>
						@endif

                        <div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route('loans.loanDisbursements') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('loans.loanDisbursements') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Loan Disbursements</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

						<div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route('loans.pendingCharges') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('loans.pendingCharges') }}" class="menu-link menu-toggle d-flex align-items-center">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Pending Charges</span>
                                        @livewire('loans.pending-charges.dot-notification')
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route('loans.loanCalculator') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('loans.loanCalculator') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Loan Calculator</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

						<div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route('borrowerGroups.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('borrowerGroups.index') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Borrower Groups</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif
                {{-- Lending --}}

                @if (ENV('SAVINGS_ACCOUNTS'))
                    <li class="menu-item menu-item-submenu
                        @route([
                                'savings-accounts.*',
                                'savingsAccountTypes.*'
                            ])
                            menu-item-active menu-item-open
                        @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="javascript:;" class="menu-link menu-toggle">
                            <span class="menu-text">Savings Accounts</span>
                            <i class="menu-arrow"></i>
                        </a>
						<div class="menu-submenu ">
                            <i class="menu-arrow"></i>
                            <ul class="menu-subnav">
                                <li class="menu-item menu-item-submenu
                                    @route(['savings-accounts.*']) menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('savings-accounts.index') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Overview</span>
                                    </a>
                                </li>
                                <li class="menu-item menu-item-submenu
                                    @route(['savingsAccountTypes.*']) menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('savingsAccountTypes.index') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Savings Account Types</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                @if (auth()->user())
                    {{-- Inventory --}}
                    @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser', 'Accountant']) && env('INVENTORY'))
                        <li class="menu-item menu-item-submenu 
                            @route([
                                    'inventories.*',
                                    'expiredInventories.*',
                                    'truckingItems.*',
                                    'inventoryAdjustments.*',
                                    'generalInventories.*',
                                    'endingInventories.*',
                                    'inventoryCountDiscrepancies.*',
                                    'inventoryWithdrawals.*',
                                    'inventoryWithdrawalGroups.*',
                                    'floatingInventories.*',
                                    'badOrders.*',
                                    'salesReturns.*'
                                ])
                                menu-item-active menu-item-open
                            @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="menu-text">Inventory</span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu ">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    {{-- Inventory Index --}}
                                    @can('inventories_access')
                                        <li class="menu-item menu-item-submenu
                                            @route(['inventories.index', 'inventories.item', 'inventories.show']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('inventories.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Overview</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Inventory Index --}}

                                    {{-- Valuation --}}
                                    @can('inventory_valuation_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('inventories.valuation') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('inventories.valuation') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Valuation</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Valuation --}}

                                    {{-- Expired Inventory --}}
                                    @can('expired_inventories_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('inventories.expiryWatcher*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('inventories.expiryWatcher') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Expiry Watcher</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Expired Inventory --}}

                                    {{-- General Inventories --}}
                                    @can('general_inventories_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('generalInventories.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('generalInventories.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">General Inventory</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- General Inventories --}}

                                    {{-- Ending Inventories --}}
                                    @can('ending_inventories_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('endingInventories.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('endingInventories.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Ending Inventory</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Ending Inventories --}}

                                    {{-- Inventory Adjustment --}}
                                    @can('inventory_adjustments_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('inventoryAdjustments.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('inventoryAdjustments.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Inventory Adjustment</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Inventory Adjustment --}}

                                    {{-- Inventory Count Discrepancy --}}
                                    @can('inventory_count_discrepancy_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('inventoryCountDiscrepancies.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('inventoryCountDiscrepancies.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Inventory Count Discrepancy</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Inventory Count Discrepancy --}}

                                    {{-- Request Withdrawal --}}
                                    @can('inventory_withdrawals_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('inventoryWithdrawals.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('inventoryWithdrawals.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Request Withdrawal</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Request Withdrawal --}}

                                    {{-- Floating Inventory --}}
                                    @can('floating_inventories_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('floatingInventories.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('floatingInventories.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Floating Inventory</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Floating Inventory --}}

                                    {{-- Bad Order --}}
                                    @can('bad_orders_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('badOrders.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('badOrders.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Bad Order</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Bad Order --}}

                                    {{-- Sales Return --}}
                                    @can('bad_orders_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('salesReturns.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('salesReturns.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Sales Return</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Sales Return --}}

                                    {{-- Stocking Level Monitoring --}}
                                    <li class="menu-item menu-item-submenu
                                        @route('inventories.reorderPoint') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('inventories.reorderPoint') }}"
                                            class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Reorder Point</span>
                                        </a>
                                    </li>
                                    {{-- Stocking Level Monitoring --}}

                                    {{-- Stocking Level Monitoring --}}
                                    <li class="menu-item menu-item-submenu
                                        @route('inventories.stockingLevelMonitoring') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('inventories.stockingLevelMonitoring') }}"
                                            class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Stocking Level Monitoring</span>
                                        </a>
                                    </li>
                                    {{-- Stocking Level Monitoring --}}
                                </ul>
                            </div>
                        </li>
                    @endif
                    {{-- Inventory --}}

                    {{-- Items --}}
                    @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser']) && env('ITEMS'))
                        <li class="menu-item menu-item-submenu
                            @route([
                                    'items.*',
                                    'sizes.*',
                                    'pricings.*',
                                    'variants.*',
                                    'modifiers.*',
                                    'categories.*',
                                    'brands.*',
                                    'sections.*',
                                    'manufacturers.*'
                                ])
                                menu-item-active menu-item-open
                            @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="menu-text">Items</span>
                                <i class="menu-arrow"></i>
                            </a>
                            <div class="menu-submenu ">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    {{-- Item --}}
                                    @can('items_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('items.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('items.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Overview</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Item --}}

                                    {{-- Categories --}}
                                    @can('categories_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('categories.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('categories.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Categories</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Categories --}}

                                    {{-- Brands --}}
                                    @can('brands_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('brands.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('brands.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Brands</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Brands --}}

                                    {{-- Sizes --}}
                                    @can('sizes_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('sizes.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('sizes.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Sizes</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Sizes --}}

                                    {{-- Pricings --}}
                                    @can('pricings_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('pricings.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('pricings.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Pricing</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- Pricings --}}

                                    @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin']))
                                        {{-- Variants --}}
                                        <li class="menu-item menu-item-submenu
                                            @route('variants.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('variants.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Variants</span>
                                            </a>
                                        </li>
                                        {{-- Variants --}}

                                        {{-- Modifiers --}}
                                        <li class="menu-item menu-item-submenu
                                            @route('modifiers.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('modifiers.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Modifiers</span>
                                            </a>
                                        </li>
                                        {{-- Modifiers --}}

                                        {{-- Not Served Items --}}
                                        <li class="menu-item menu-item-submenu
                                            @route('items.notServedItems') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('items.notServedItems') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Not Served Items</span>
                                            </a>
                                        </li>
                                        {{-- Not Served Items --}}

                                        {{-- Item Inventory Movements --}}
                                        <li class="menu-item menu-item-submenu
                                            @route('items.itemInventoryMovements') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('items.itemInventoryMovements') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Item Inventory Movements</span>
                                            </a>
                                        </li>
                                        {{-- Item Inventory Movements --}}

                                        {{-- Item Placement --}}
                                        <li class="menu-item menu-item-submenu @route('items.itemPlacement') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('items.itemPlacement') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Item Placement</span>
                                            </a>
                                        </li>
                                        {{-- Item Placement --}}
                                    @endif
                                    
                                    <li class="menu-item menu-item-submenu
                                        @route('items.deletedItems') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('items.deletedItems') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Deleted Items</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    {{-- Items --}}

                    {{-- Assets --}}
                    @if(env('ASSETS_MODULE'))
                        <li class="menu-item menu-item-submenu @route('assets.*')
                            menu-item-active
                            @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="{{ route('assets.index') }}" class="menu-link menu-toggle">
                                <span class="menu-text">Assets</span>
                            </a>
                        </li>
                    @endif
                    {{-- Assets --}}

                    @if (ENV('PURCHASE_MODULE'))
                        {{-- Purchases --}}
                        @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser']))
                            <li class="menu-item menu-item-submenu
                                @route([
                                    'purchaseQuotations.*',
                                    'purchaseRequests.*',
                                    'purchaseOrders.*',
                                    'purchaseRequestItems.*',
                                    'purchaseOrderItems.*',
                                    'receiptEntries.*',
                                    'purchasePlannings.*',
                                    'purchasePlannings.*',
                                    'purchaseDashboards.*',
                                    'materialReceivingReports.*'
                                ])
                                    menu-item-active menu-item-open
                                @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="javascript:;" class="menu-link menu-toggle">
                                    <span class="menu-text">Purchases</span>
                                    <i class="menu-arrow"></i>
                                </a>

                                <div class="menu-submenu ">
                                    <i class="menu-arrow"></i>
                                    <ul class="menu-subnav">
                                        @can('purchase_requests_access')
                                            <li class="menu-item menu-item-submenu
                                                @route([
                                                    'purchaseDashboards.*'
                                                ])
                                                    menu-item-active
                                                @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('purchaseDashboards.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Dashboard</span>
                                                </a>
                                            </li>
                                        @endcan

                                        <li class="menu-item menu-item-submenu
                                            @route(['purchaseRequests.*', 'purchaseRequestItems.*']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('purchaseRequests.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Purchase Request</span>
                                            </a>
                                        </li>

                                        <li class="menu-item menu-item-submenu
                                            @route(['purchaseOrders.*', 'purchaseOrderItems.*']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('purchaseOrders.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Purchase Order</span>
                                            </a>
                                        </li>

                                        <li class="menu-item menu-item-submenu
                                            @route(['receiptEntries.*']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('receiptEntries.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Receipt Entry</span>
                                            </a>
                                        </li>

                                        <li class="menu-item menu-item-submenu
                                            @route(['materialReceivingReports.*']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('materialReceivingReports.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Material Receiving Report</span>
                                            </a>
                                        </li>

                                        @can('purchase_plannings_access')
                                            <li class="menu-item menu-item-submenu
                                                @route(['purchasePlannings.*']) menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('purchasePlannings.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Purchase Planning</span>
                                                </a>
                                            </li>
                                        @endcan

                                        <li class="menu-item menu-item-submenu
                                            @route(['purchaseQuotations.*']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('purchaseQuotations.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">
                                                    Purchase Quotations
                                                </span>
                                            </a>
                                        </li>

                                        <li class="menu-item menu-item-submenu
                                            @route(['purchaseOrderItems.index']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('purchaseOrderItems.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">
                                                    Purchase Order Items Summary
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif
                        {{-- Purchases --}}
                    @endif

                    {{-- Collection --}}
                    @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']) && env('RECEIVABLES'))
                        <li class="menu-item menu-item-submenu
                            @route(['collections.*']) menu-item-active menu-item-open @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="menu-text">Receivables</span>
                                <i class="menu-arrow"></i>
                            </a>

                            <div class="menu-submenu ">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    @can('customers_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('collections.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('collections.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Overview</span>
                                            </a>
                                        </li>
                                    @endcan
                                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
                                        <li class="menu-item menu-item-submenu
                                            @route('collections.getCancelledTransactions') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('collections.getCancelledTransactions') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Cancelled Transactions</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </li>
                    @endif
                    {{-- Collection --}}

                    {{-- Payable --}}
                    @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin']) && env('PAYABLES'))
                        <li class="menu-item menu-item-submenu
                            @route([
                                'payables.*',
                                'expenses.*',
                                'expenseDistributions.*',
                                'disbursements.*',
                                'pettyCashes.*',
                                'pettyCashDisbursements.*',
                                'payableVouchers.*'
                            ])
                                menu-item-active menu-item-open
                            @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="menu-text">Payables</span>
                                <i class="menu-arrow"></i>
                            </a>

                            <div class="menu-submenu ">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    @can('payables_access')
                                        <li class="menu-item menu-item-submenu
                                            @route('payables.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('payables.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Overview</span>
                                            </a>
                                        </li>
                                    @endcan

                                    @can('disbursements_create')
                                        <li class="menu-item menu-item-submenu
                                            @route('disbursements.createLivewire') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('disbursements.createLivewire') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Create Disbursement</span>
                                            </a>
                                        </li>
                                    @endcan

                                    <li class="menu-item menu-item-submenu
                                        @route('disbursements.index') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('disbursements.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Disbursements</span>
                                        </a>
                                    </li>

                                    @can('expenses_access')
                                        <li class="menu-item menu-item-submenu
                                            @route(['expenses.*', 'expenseDistributions.*']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('expenses.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Expenses</span>
                                            </a>
                                        </li>
                                    @endcan

                                    <li class="menu-item menu-item-submenu
                                        @route(['payableVouchers.*']) menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('payableVouchers.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Payable Vouchers</span>
                                        </a>
                                    </li>

                                    @can('petty_cashes_access')
                                        <li class="menu-item menu-item-submenu
                                            @route(['pettyCashes.*', 'pettyCashDisbursements.*']) menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('pettyCashes.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Petty Cash</span>
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                    @endif
                    {{-- Payable --}}

                    @if (ENV('DELIVERY_MODULE'))
                        {{-- Deliveries --}}
                        @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']))
                            <li class="menu-item menu-item-submenu
                                @route(['deliveries.*', 'batchDeliveries.*'])
                                    menu-item-active menu-item-open
                                @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="javascript:;" class="menu-link menu-toggle">
                                    <span class="menu-text">Deliveries</span>
                                    <i class="menu-arrow"></i>
                                </a>

                                <div class="menu-submenu ">
                                    <i class="menu-arrow"></i>
                                    <ul class="menu-subnav">
                                        @can('deliveries_access')
                                            <li class="menu-item menu-item-submenu
                                                @route('deliveries.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('deliveries.index') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Overview</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('batch_deliveries_access')
                                            <li class="menu-item menu-item-submenu
                                                @route('batchDeliveries.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('batchDeliveries.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Batch Deliveries</span>
                                                </a>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </li>
                        @endif
                        {{-- Deliveries --}}
                    @endif

                    @if (ENV('REPORT_MODULE'))

                        {{-- Reports --}}
                        @if (auth()->user()->hasAnyRole('Super Admin', 'Manager', 'Accountant', 'Cashier'))
                            <li class="menu-item menu-item-submenu
                                @route('reports.*') menu-item-active menu-item-open @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="javascript:;" class="menu-link menu-toggle">
                                    <span class="menu-text">Reports</span>
                                    <i class="menu-arrow"></i>
                                </a>

                                <div class="menu-submenu ">
                                    <i class="menu-arrow"></i>
                                    <ul class="menu-subnav">
                                        @can('carts_access')
                                            @if (auth()->user()->hasAnyRole('Super Admin', 'Manager', 'Accountant'))
                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.summaryReport') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.summaryReport') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Summary Report</span>
                                                    </a>
                                                </li>
                                            @endif

                                            <li class="menu-item menu-item-submenu
                                                @route('reports.itemRanking') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('reports.itemRanking') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Item Ranking</span>
                                                </a>
                                            </li>

                                            @if (auth()->user()->hasAnyRole('Super Admin', 'Manager', 'Accountant', 'Cashier'))
                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.salesByItem') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.salesByItem') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Sales By Item</span>
                                                    </a>
                                                </li>
                                            @endif

                                            <li class="menu-item menu-item-submenu
                                                @route('reports.supplierItemSales') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('reports.supplierItemSales') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Supplier Item Sales</span>
                                                </a>
                                            </li>

                                            {{-- <li class="menu-item menu-item-submenu @route('reports.salesByEmployee') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('reports.salesByEmployee') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Sales By Employee</span>
                                            </a>
                                        </li> --}}
                                            @if (auth()->user()->hasAnyRole('Super Admin', 'Manager', 'Accountant'))
                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.salesBySalesperson') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.salesBySalesperson') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Sales By Salesperson</span>
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.salesByPrincipal') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.salesByPrincipal') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Sales By Principal</span>
                                                    </a>
                                                </li>

                                                {{-- Sales By Customer Category --}}
                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.salesByCustomerCategory') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.salesByCustomerCategory') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Sales By Customer Category</span>
                                                    </a>
                                                </li>
                                                {{-- Sales By Customer Category --}}

                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.discounts') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.discounts') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Discounts</span>
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.taxes') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.taxes') }}" class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Taxes</span>
                                                    </a>
                                                </li>
                                            @endif
                                        @endcan

                                        @can('expenses_report_acccess')
                                            <li class="menu-item menu-item-submenu
                                                @route('reports.expenses') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('reports.expenses') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Expenses</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @if (auth()->user()->hasAnyRole('Super Admin', 'Manager', 'Accountant'))
                                            @can('truckings_report_access')
                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.truckingSales') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.truckingSales') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Trucking Sales</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('carts_access')
                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.refunds') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.refunds') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Refunds</span>
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.badOrders') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.badOrders') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Bad Orders</span>
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-submenu
                                                    @route('reports.badOrderItems') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.badOrderItems') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Bad Order Items</span>
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-submenu 
                                                    @route('reports.customersReport') menu-item-active @endroute"
                                                    aria-haspopup="true" data-menu-toggle="hover">
                                                    <a href="{{ route('reports.customersReport') }}"
                                                        class="menu-link menu-toggle">
                                                        <i class="menu-bullet menu-bullet-line">
                                                            <span></span>
                                                        </i>
                                                        <span class="menu-text">Customer Report</span>
                                                    </a>
                                                </li>
                                            @endcan
                                            

                                            <li class="menu-item menu-item-submenu 
                                                @route(['reports.payments', 'reports.paymentDetails']) menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('reports.payments') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Payment Reports</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                        @endif
                        {{-- Report --}}
                    @endif

                    {{-- Partners --}}
                    @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser', 'Cashier']) && env('PARTNERS'))
                        <li class="menu-item menu-item-submenu 
                            @route([
                                'suppliers.*',
                                'customers.*',
                                'adjustments.*',
                                'adjustmentRequests.*',
                                'adjustmentRequestItems.*',
                                'deductions.*',
                                'employees.*',
                                'employeeRates.*',
                                'employeeBenefitTypes.*',
                                'employeeBenefits.*',
                                'departments.*',
                                'employeeJobs.*',
                                'payrolls.*',
                                'customerCategories.*'
                            ])
                                menu-item-active menu-item-open
                            @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="menu-text">Partners</span>
                                <i class="menu-arrow"></i>
                            </a>

                            <div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    {{-- Customer --}}
                                    @if(env('CUSTOMERS'))
                                        @can('customers_access')
                                            <li class="menu-item menu-item-submenu
                                                @route([
                                                    'customers.*',
                                                    'adjustments.*',
                                                    'adjustmentRequests.*',
                                                    'adjustmentRequestItems.*',
                                                    'deductions.*',
                                                    'customerCategories.*'
                                                ])
                                                    menu-item-active
                                                @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('customers.index') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Customer</span>
                                                </a>
                                            </li>
                                        @endcan
                                    @endif
                                    {{-- Customer --}}

                                    {{-- Supplier --}}
                                    @if(env('SUPPLIERS'))
                                        @can('suppliers_access')
                                            <li class="menu-item menu-item-submenu
                                                @route('suppliers.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('suppliers.index') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Supplier</span>
                                                </a>
                                            </li>
                                        @endcan
                                    @endif
                                    {{-- Supplier --}}

                                    {{-- Employee --}}
                                    @if(env('EMPLOYEES'))
                                        @can('employees_access')
                                            <li class="menu-item menu-item-submenu
                                                @route('employees.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('employees.index') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Employee</span>
                                                </a>
                                            </li>
                                        @endcan
                                    @endif
                                    {{-- Employee --}}
                                </ul>
                            </div>
                        </li>
                    @endif
                    {{-- Partners --}}

                    {{-- Sales --}}
                    @if (ENV('SALES_MODULE'))
                        @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Purchaser', 'Cashier']))
                            <li class="menu-item menu-item-submenu
                                @route([
                                    'comparativeSales.*',
                                    'salespersons.*',
                                    'merchandisers.*',
                                    'receipts.*',
                                    'networkFlowOperations.index'
                                    ])
                                    menu-item-active menu-item-open
                                @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="javascript:;" class="menu-link menu-toggle">
                                    <span class="menu-text">Sales</span>
                                    <i class="menu-arrow"></i>
                                </a>

                                <div class="menu-submenu ">
                                    <ul class="menu-subnav">
                                        <i class="menu-arrow"></i>

                                        {{-- Receipts --}}
                                        @if (env('REPORT_MODULE'))
                                            <li class="menu-item menu-item-submenu
                                                @route(['receipts.*', 'networkFlowOperations.index']) menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('receipts.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Receipts</span>
                                                </a>
                                            </li>
                                        @endif
                                        {{-- Receipts --}}

                                         <li class="menu-item menu-item-submenu
                                            @route('receiptNumberLogs.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('receiptNumberLogs.index') }}"
                                                class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Receipt Number Logs</span>
                                            </a>
                                        </li>

                                        {{-- Comparative Sales --}}
                                        @if (env('COMPARATIVE_SALES_MODULE'))
                                            <li class="menu-item menu-item-submenu
                                                @route(['comparativeSales.*']) menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('comparativeSales.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Comparative Sales</span>
                                                </a>
                                            </li>
                                        @endif
                                        {{-- Comparative Sales --}}

                                        {{-- Salesperson --}}
                                        @if (env('SALESPERSONS_MODULE'))
                                            <li class="menu-item menu-item-submenu
                                                @route(['salespersons.*']) menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('salespersons.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Salesperson</span>
                                                </a>
                                            </li>
                                        @endif
                                        {{-- Salesperson --}}

                                        {{-- Merchandiser --}}
                                        @if (env('MERCHANDISERS_MODULE'))
                                            <li class="menu-item menu-item-submenu 
                                                @route(['merchandisers.*']) menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('merchandisers.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Merchandiser</span>
                                                </a>
                                            </li>
                                        @endif
                                        {{-- Merchandiser --}}
                                    </ul>
                                </div>
                            </li>
                        @endif
                    @endif
                    {{-- Sales --}}

                    @if(env('PAYROLL'))
                        <li class="menu-item menu-item-submenu @route('payrolls.*') menu-item-active @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="{{ route('payrolls.index') }}" class="menu-link menu-toggle">
                                <span class="menu-text">Payroll</span>
                            </a>
                        </li>
                    @endif

                    @if(env('EMPLOYEE_MODULE'))
                        <li class="menu-item menu-item-submenu
                            @route(['employeeDashboards.*', 'cashAdvances.*', 'employeeLoans.*']) menu-item-active @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="{{ route('employeeDashboards.index') }}" class="menu-link menu-toggle">
                                <span class="menu-text">Employee</span>
                            </a>
                        </li>
                    @endif

                    {{-- Accounting --}}
                    @if (env('ACCOUNTING') &&
                            auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Manager', 'Accountant']))
                        <li class="menu-item menu-item-submenu 
                            @route([
                                'chartOfAccounts.*',
                                'claimTypes.*',
                                'claims.*',
                                'accountTitles.*',
                                'wallets.*',
                                'manualJournals.*',
                                'banks.*',
								'accounting.*'
                            ])
                                menu-item-active menu-item-open
                            @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="javascript:;" class="menu-link menu-toggle">
                                <span class="menu-text">Accounting</span>
                                <i class="menu-arrow"></i>
                            </a>

                            <div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    <li class="menu-item menu-item-submenu 
                                        @route('chartOfAccounts.overview') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('chartOfAccounts.overview') }}"
                                            class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Chart Of Accounts</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    <li class="menu-item menu-item-submenu
                                        @route('manualJournals.index') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('manualJournals.index') }}"
                                            class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Manual Journals</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="menu-submenu ">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-submenu
                                        @route('banks.*') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('bankTransactions.transactions') }}"
                                            class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Bank Accounts</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="menu-submenu ">
                                <i class="menu-arrow"></i>
                                <ul class="menu-subnav">
                                    <li class="menu-item menu-item-submenu
                                        @route('cashFlows.*') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('cashFlows.index') }}"
                                            class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Cash Flow</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>

							<div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    <li class="menu-item menu-item-submenu
                                        @route('accounting.monthlyReports') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('accounting.monthlyReports') }}"
                                            class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Profit And Loss</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            @can('account_titles_access')
                                <div class="menu-submenu ">
                                    <ul class="menu-subnav">
                                        <i class="menu-arrow"></i>
                                        <li class="menu-item menu-item-submenu
                                            @route('accountTitles.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('accountTitles.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Account Title</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            @endcan

                            @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']))
                                @can('claims_access')
                                    <div class="menu-submenu ">
                                        <ul class="menu-subnav">
                                            <i class="menu-arrow"></i>
                                            <li class="menu-item menu-item-submenu
                                                @route('claims.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('claims.index') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Claims</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                @endcan
                            @endif

                            <div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    <li class="menu-item menu-item-submenu
                                        @route('wallets.*') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('wallets.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Wallet</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    {{-- Accounting --}}

                    {{-- Trucking --}}
                    @if (env('TRUCKING'))
                        @can('truckings_access')
                            <li class="menu-item menu-item-submenu
                                @route(['truckings.*', 'truckingItems.*']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('truckings.index') }}" class="menu-link menu-toggle">
                                    <span class="menu-text">Trucking</span>
                                </a>
                            </li>
                        @endcan
                    @endif
                    {{-- Trucking --}}

                    @if (ENV('TOOLS_MODULE'))
                        {{-- Tools --}}
                        @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier']))
                            <li class="menu-item menu-item-submenu
                                @route(['tools.*', 'supplierReports.*', 'tables.*', 'reasons.*', 'tasks.*'])
                                    menu-item-active menu-item-open
                                @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="javascript:;" class="menu-link menu-toggle">
                                    <span class="menu-text">Tools</span>
                                    <i class="menu-arrow"></i>
                                </a>

                                @can('carts_access')
                                    <div class="menu-submenu ">
                                        <ul class="menu-subnav">
                                            <i class="menu-arrow"></i>
                                            <li class="menu-item menu-item-submenu
                                                @route('tools.receiptSummary') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('tools.receiptSummary') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Receipt Summary</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                @endcan

                                @can('supplier_reports_access')
                                    <div class="menu-submenu ">
                                        <ul class="menu-subnav">
                                            <i class="menu-arrow"></i>
                                            <li class="menu-item menu-item-submenu
                                                @route('supplierReports.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('supplierReports.index') }}"
                                                    class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Supplier Reports</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                @endcan

                                @can('tables_access')
                                    <div class="menu-submenu ">
                                        <ul class="menu-subnav">
                                            <i class="menu-arrow"></i>
                                            <li class="menu-item menu-item-submenu
                                                @route('tables.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('tables.index') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Tables List</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                @endcan

                                @can('reasons_access')
                                    <div class="menu-submenu ">
                                        <ul class="menu-subnav">
                                            <i class="menu-arrow"></i>
                                            <li class="menu-item menu-item-submenu 
                                                @route('reasons.*') menu-item-active @endroute"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="{{ route('reasons.index') }}" class="menu-link menu-toggle">
                                                    <i class="menu-bullet menu-bullet-line">
                                                        <span></span>
                                                    </i>
                                                    <span class="menu-text">Reasons List</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                @endcan

                                <div class="menu-submenu ">
                                    <ul class="menu-subnav">
                                        <i class="menu-arrow"></i>
                                        <li class="menu-item menu-item-submenu 
                                            @route('tasks.*') menu-item-active @endroute"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ route('tasks.index') }}" class="menu-link menu-toggle">
                                                <i class="menu-bullet menu-bullet-line">
                                                    <span></span>
                                                </i>
                                                <span class="menu-text">Task List</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif
                        {{-- Tools --}}
                    @endif
                @endif

                {{-- Settings --}}
                @if (auth()->user() && auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
                    <li class="menu-section ">
                        <h4 class="menu-text">Settings</h4>
                        <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                    </li>

                    {{-- User --}}
                    @can('users_access')
                        <li class="menu-item menu-item-submenu @route('users.*') menu-item-active @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="{{ route('users.index') }}" class="menu-link menu-toggle">
                                <span class="menu-text">User</span>
                            </a>
                        </li>
                    @endcan
                    {{-- User --}}

                    {{-- Settings --}}
                    <li class="menu-item menu-item-submenu 
                        @route(['appDiscounts.*', 'companyDetails.*', 'serviceCharges.*', 'managerCodes.*', 'managerCodeUsages.*'])
                            menu-item-active menu-item-open
                        @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="javascript:;" class="menu-link menu-toggle">
                            <span class="menu-text">Settings</span>
                            <i class="menu-arrow"></i>
                        </a>

                        <div class="menu-submenu ">
                            <ul class="menu-subnav">
                                <i class="menu-arrow"></i>
                                <li class="menu-item menu-item-submenu
                                    @route('managerCodes.*', 'managerCodeUsages.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('managerCodes.index') }}"
                                        class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Manager Codes</span>
                                    </a>
                                </li>
                                {{-- App Discount --}}
                                @can('app_discounts_access')
                                    <li class="menu-item menu-item-submenu 
                                        @route(['appDiscounts.*']) menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('appDiscounts.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">App Discount</span>
                                        </a>
                                    </li>
                                @endcan
                                {{-- App Discount --}}

                                {{-- Service Charge --}}
                                @can('app_discounts_access')
                                    <li class="menu-item menu-item-submenu 
                                        @route(['serviceCharges.*']) menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('serviceCharges.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Service Charge</span>
                                        </a>
                                    </li>
                                @endcan
                                {{-- Service Charge --}}

                                {{-- Company Details --}}
                                @can('company_details_access')
                                    <li class="menu-item menu-item-submenu
                                        @route('companyDetails.*') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('companyDetails.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Company Details</span>
                                        </a>
                                    </li>
                                @endcan
                                {{-- Company Details --}}

                                {{-- Areas --}}
                                <li class="menu-item menu-item-submenu
                                    @route('areas.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('areas.index') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Areas</span>
                                    </a>
                                </li>
                                {{-- Areas --}}
                            </ul>
                        </div>
                    </li>
                    {{-- Settings --}}

                    {{-- Admin --}}
                    <li class="menu-item menu-item-submenu
                        @route('admin.*') menu-item-active menu-item-open @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="javascript:;" class="menu-link menu-toggle">
                            <span class="menu-text">Admin</span>
                            <i class="menu-arrow"></i>
                        </a>

                        @can('roles_access')
                            <div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    <li class="menu-item menu-item-submenu
                                        @route('admin.roles.*') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('admin.roles.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Roles</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endcan

                        @can('permissions_access')
                            <div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    <li class="menu-item menu-item-submenu
                                        @route('admin.permissions.*') menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ route('admin.permissions.index') }}" class="menu-link menu-toggle">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">Permissions</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endcan

                        @if (auth()->user()->hasRole('Super Admin'))
                            <div class="menu-submenu ">
                                <ul class="menu-subnav">
                                    <i class="menu-arrow"></i>
                                    <li class="menu-item menu-item-submenu
                                        @route(config('user-activity.route_path')) menu-item-active @endroute"
                                        aria-haspopup="true" data-menu-toggle="hover">
                                        <a href="{{ config('user-activity.route_path') }}"
                                            class="menu-link menu-toggle" target="_blank">
                                            <i class="menu-bullet menu-bullet-line">
                                                <span></span>
                                            </i>
                                            <span class="menu-text">User Activity</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    </li>
                    {{-- Admin --}}
                @endif
                {{-- Settings --}}
            </ul>
            <!--end::Menu Nav-->
        </div>
    </div>
</div>
