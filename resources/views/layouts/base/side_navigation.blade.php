<!--begin::Aside-->
<div class="aside aside-left  aside-fixed  d-flex flex-column flex-row-auto" id="kt_aside">
    <!--begin::Brand-->
    <div class="brand flex justify-content-start " id="kt_brand">
        <!--begin::Logo-->
        <a href="{{ route('dashboard') }}" class="brand-logo">
            <img src="{{ asset('/images/logo/SD/cysteam_left.png') }}" class="w-172px h-45px">
        </a>
        <!--end::Logo-->
    </div>
    <!--end::Brand-->

    <!--begin::Aside Menu-->
    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">

        <!--begin::Menu Container-->
        <div id="kt_aside_menu" class="aside-menu my-4 " data-menu-vertical="1" data-menu-scroll="1"data-menu-dropdown-timeout="500">
            <!--begin::Menu Nav-->
            <ul class="menu-nav ">
                <li class="menu-item @route('dashboard') menu-item-active @endroute" aria-haspopup="true">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
                <li class="menu-item  @route(['announcements.*']) menu-item-active @endroute"
                aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('announcements.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Announcement</span>
                    </a>
                </li>
                {{-- Main Application --}}
                <li class="menu-section ">
                    <h4 class="menu-text">Main Application</h4>
                    <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                </li>
                {{-- Main Application --}}

                {{-- POS --}}
                @if (ENV('MODULE_POS'))
                <li class="menu-item menu-item-submenu @route('pos.*') menu-item-active @endroute" aria-haspopup="true"
                    data-menu-toggle="hover">
                    <a href="{{ route('pos.index') }}" class="menu-link">
                        <span class="menu-text">POS</span>
                    </a>
                </li>
                @endif
                {{-- POS --}}

                {{-- Bookings --}}
                <li class="menu-item menu-item-submenu @route(['bookings.*', 'bookingItems.*']) menu-item-active @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('bookings.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Booking</span>
                    </a>
                </li>
                {{-- Bookings --}}

                {{-- Inventory --}}
                <li class="menu-item menu-item-submenu @route(['inventories.*', 'expiredInventories.*', 'truckingItems.*', 'inventoryAdjustments.*', 'generalInventories.*', 'endingInventories.*',  'inventoryCountDiscrepancies.*', 'inventoryWithdrawals.*', 'floatingInventories.*', 'badOrders.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Inventory</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            {{-- Inventory Index --}}
                            <li class="menu-item menu-item-submenu @route('inventories.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Overview</span>
                                </a>
                            </li>
                            {{-- Inventory Index --}}

                            {{-- Valuation --}}
                            <li class="menu-item menu-item-submenu @route('inventories.valuation') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.valuation') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Valuation</span>
                                </a>
                            </li>
                            {{-- Valuation --}}

                            {{-- Expired Inventory --}}
                            <li class="menu-item menu-item-submenu @route('expiredInventories.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('expiredInventories.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Expired Inventory</span>
                                </a>
                            </li>
                            {{-- Expired Inventory --}}

                            {{-- General Inventories --}}
                            <li class="menu-item menu-item-submenu @route('generalInventories.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('generalInventories.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">General Inventory</span>
                                </a>
                            </li>
                            {{-- General Inventories --}}

                            {{-- Ending Inventories --}}
                            <li class="menu-item menu-item-submenu @route('endingInventories.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('endingInventories.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Ending Inventory</span>
                                </a>
                            </li>
                            {{-- Ending Inventories --}}

                            {{-- Inventory Adjustment --}}
                            <li class="menu-item menu-item-submenu @route('inventoryAdjustments.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventoryAdjustments.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Inventory Adjustment</span>
                                </a>
                            </li>
                            {{-- Inventory Adjustment --}}

                            {{-- Inventory Count Discrepancy --}}
                            <li class="menu-item menu-item-submenu @route('inventoryCountDiscrepancies.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventoryCountDiscrepancies.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Inventory Count Discrepancy</span>
                                </a>
                            </li>
                            {{-- Inventory Count Discrepancy --}}

                            {{-- Request Withdrawal --}}
                            <li class="menu-item menu-item-submenu @route('inventoryWithdrawals.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventoryWithdrawals.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Request Withdrawal</span>
                                </a>
                            </li>
                            {{-- Request Withdrawal --}}

                            {{-- Floating Inventory --}}
                            <li class="menu-item menu-item-submenu @route('floatingInventories.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('floatingInventories.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Floating Inventory</span>
                                </a>
                            </li>
                            {{-- Floating Inventory --}}

                            {{-- Bad Order --}}
                              <li class="menu-item menu-item-submenu @route('badOrders.*') menu-item-active @endroute"
                                  aria-haspopup="true" data-menu-toggle="hover">
                                  <a href="{{ route('badOrders.index') }}" class="menu-link menu-toggle">
                                      <i class="menu-bullet menu-bullet-line">
                                          <span></span>
                                      </i>
                                      <span class="menu-text">Bad Order</span>
                                  </a>
                              </li>
                            {{-- Bad Order --}}
                        </ul>
                    </div>
                </li>
                {{-- Inventory --}}

                {{-- Items --}}
                <li class="menu-item menu-item-submenu @route(['items.*', 'sizes.*', 'pricings.*', 'variants.*', 'modifiers.*', 'categories.*', 'brands.*', 'sections.*', 'manufacturers.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Items</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            {{-- Item --}}
                            <li class="menu-item menu-item-submenu @route('items.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('items.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Overview</span>
                                </a>
                            </li>
                            {{-- Item --}}
                            {{-- Categories --}}
                            <li class="menu-item menu-item-submenu @route('categories.*') menu-item-active @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="{{ route('categories.index') }}" class="menu-link menu-toggle">
                                <i class="menu-bullet menu-bullet-line">
                                    <span></span>
                                </i>
                                <span class="menu-text">Categories</span>
                            </a>
                            {{-- Categories --}}
                            {{-- Brands --}}
                            <li class="menu-item menu-item-submenu @route('brands.*') menu-item-active @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="{{ route('brands.index') }}" class="menu-link menu-toggle">
                                <i class="menu-bullet menu-bullet-line">
                                    <span></span>
                                </i>
                                <span class="menu-text">Brands</span>
                            </a>
                            {{-- Brands --}}
                            {{-- Sizes --}}
                            <li class="menu-item menu-item-submenu @route('sizes.*') menu-item-active @endroute"
                            aria-haspopup="true" data-menu-toggle="hover">
                            <a href="{{ route('sizes.index') }}" class="menu-link menu-toggle">
                                <i class="menu-bullet menu-bullet-line">
                                    <span></span>
                                </i>
                                <span class="menu-text">Sizes</span>
                            </a>
                            {{-- Sizes --}}
                            {{-- Pricings --}}
                            <li class="menu-item menu-item-submenu @route('pricings.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('pricings.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Pricing</span>
                                </a>
                            </li>
                            {{-- Pricings --}}
                            {{-- Variants --}}
                            <li class="menu-item menu-item-submenu @route('variants.*') menu-item-active @endroute"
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
                            <li class="menu-item menu-item-submenu @route('modifiers.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('modifiers.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Modifiers</span>
                                </a>
                            </li>
                            {{-- Modifiers --}}
                        </ul>
                    </div>
                </li>
                {{-- Items --}}
                {{-- Purchases --}}
                <li class="menu-item menu-item-submenu @route(['purchaseRequests.*', 'purchaseOrders.*', 'purchaseRequestItems.*', 'purchaseOrderItems.*', 'receiptEntries.*', 'purchasePlannings.*', 'purchasePlannings.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Purchases</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route(['purchaseRequests.*', 'purchaseRequestItems.*', 'purchaseOrders.*', 'purchaseOrderItems.*']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('purchaseRequests.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Purchase Order</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route(['purchasePlannings.*']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('purchasePlannings.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Purchase Planning</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Purchases --}}
                <li class="menu-item menu-item-submenu @route('expenses.*', 'expenseDistributions.*') menu-item-active @endroute" aria-haspopup="true"
                    data-menu-toggle="hover">
                    <a href="{{ route('expenses.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Expenses</span>
                    </a>
                 </li>
                {{-- Collection --}}
                <li class="menu-item menu-item-submenu @route(['collections.*', 'debts.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Collections</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('collections.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('collections.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Overview</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('debts.create') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('debts.create') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Add Debt</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Collection --}}

                {{-- Payable --}}
                <li class="menu-item menu-item-submenu @route(['payables.*', 'disbursements.*', 'pettyCashes.*', 'pettyCashDisbursements.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Payables</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <ul class="menu-subnav">
                            <i class="menu-arrow"></i>

                            <li class="menu-item menu-item-submenu @route('payables.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('payables.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Overview</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('disbursements.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('disbursements.create') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Create Disbursement</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route(['pettyCashes.*', 'pettyCashDisbursements.*']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('pettyCashes.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Petty Cash</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Payable --}}

                {{-- Deliveries --}}
                <li class="menu-item menu-item-submenu @route(['deliveries.*', 'batchDeliveries.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Deliveries</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('deliveries.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('deliveries.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Overview</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('batchDeliveries.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('batchDeliveries.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Batch Deliveries</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Deliveries --}}

                 {{-- Receipt --}}
                 <li class="menu-item menu-item-submenu @route('receipts.*') menu-item-active @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('receipts.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Receipts</span>
                    </a>
                </li>
                {{-- Receipt --}}

                {{-- Reports --}}
                <li class="menu-item menu-item-submenu @route('reports.*') menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Reports</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.summaryReport') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.summaryReport') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Summary Report</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route(['reports.salesByItem', 'reports.salesByItemDetails']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesByItem') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Item</span>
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
                            <li class="menu-item menu-item-submenu @route(['reports.salesBySalesperson', 'reports.salesBySalespersonDetails']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesBySalesperson') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Salesperson</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('reports.salesByPrincipal') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesByPrincipal') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Principal</span>
                                </a>
                            </li>

                            {{-- Sales By Customer Category --}}
                            <li class="menu-item menu-item-submenu @route('reports.salesByCustomerCategory')
                                menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesByCustomerCategory') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Customer Category</span>
                                </a>
                            </li>
                            {{-- Sales By Customer Category --}}

                            <li class="menu-item menu-item-submenu @route('reports.discounts') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.discounts') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Discounts</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('reports.taxes') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.taxes') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Taxes</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('reports.expenses') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.expenses') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Expenses</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route(['reports.truckingSales', 'reports.truckingSalesDetails']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.truckingSales') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Trucking Sales</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route(['reports.refunds', 'reports.refundShow']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.refunds') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Refunds</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('reports.badOrders') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.badOrders') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Bad Orders</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('reports.customersReport') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.customersReport') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Customer Report</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Report --}}

                {{-- Partners --}}
                <li class="menu-item menu-item-submenu @route(['suppliers.*', 'customers.*', 'adjustments.*', 'adjustmentRequests.*', 'adjustmentRequestItems.*', 'deductions.*', 'employees.*', 'employeeRates.*', 'employeeBenefitTypes.*', 'employeeBenefits.*', 'departments.*', 'employeeJobs.*', 'payrolls.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Partners</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <ul class="menu-subnav">
                            <i class="menu-arrow"></i>
                            {{-- Customer --}}
                            <li class="menu-item menu-item-submenu @route(['customers.*', 'adjustments.*', 'adjustmentRequests.*', 'adjustmentRequestItems.*', 'deductions.*']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('customers.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Customer</span>
                                </a>
                            </li>
                            {{-- Customer --}}

                            {{-- Supplier --}}
                            <li class="menu-item menu-item-submenu @route('suppliers.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('suppliers.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Supplier</span>
                                </a>
                            </li>
                            {{-- Supplier --}}

                            {{-- Employee --}}
                            <li class="menu-item menu-item-submenu @route('employees.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('employees.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Employee</span>
                                </a>
                            </li>
                            {{-- Employee --}}
                        </ul>
                    </div>
                </li>
                {{-- Partners --}}

                {{-- Accounting --}}
                @if(env("ACCOUNTING"))
                    <li class="menu-item menu-item-submenu @route(['chartOfAccounts.*', 'claimTypes.*', 'claims.*', 'accountTitles.*']) menu-item-active menu-item-open @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="javascript:;" class="menu-link menu-toggle">
                            <span class="menu-text">Accounting</span>
                            <i class="menu-arrow"></i>
                        </a>

                        <div class="menu-submenu ">
                            <ul class="menu-subnav">
                                <i class="menu-arrow"></i>
                                <li class="menu-item menu-item-submenu @route('accountTitles.*') menu-item-active @endroute"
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
                        @if(env("ACCOUNTING_MENU"))
                        <div class="menu-submenu ">
                            <ul class="menu-subnav">
                                <i class="menu-arrow"></i>
                                <li class="menu-item menu-item-submenu @route('chartOfAccounts.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('chartOfAccounts.index') }}" class="menu-link menu-toggle">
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
                                <li class="menu-item menu-item-submenu @route('claimTypes.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('claimTypes.index') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Claim Type</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="menu-submenu ">
                            <ul class="menu-subnav">
                                <i class="menu-arrow"></i>
                                <li class="menu-item menu-item-submenu @route('claims.*') menu-item-active @endroute"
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
                        @endif
                    </li>
                @endif
                {{-- Accounting --}}

                {{-- Trucking --}}
                @if(env("TRUCKING"))
                    <li class="menu-item menu-item-submenu @route(['truckings.*', 'truckingItems.*']) menu-item-active @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="{{ route('truckings.index') }}" class="menu-link menu-toggle">
                            <span class="menu-text">Trucking</span>
                        </a>
                    </li>
                @endif
                {{-- Trucking --}}

                {{-- Tools --}}
                <li class="menu-item menu-item-submenu @route('tools.*') menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Tools</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <ul class="menu-subnav">
                            <i class="menu-arrow"></i>
                            <li class="menu-item menu-item-submenu @route('tools.receiptSummary') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('tools.receiptSummary') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Receipt Summary</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="menu-submenu ">
                        <ul class="menu-subnav">
                            <i class="menu-arrow"></i>
                            <li class="menu-item menu-item-submenu @route('supplierReports.index') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('supplierReports.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Supplier Reports</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Tools --}}

                {{-- Settings --}}
                <li class="menu-section ">
                    <h4 class="menu-text">Settings</h4>
                    <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                </li>

                {{-- User --}}
                <li class="menu-item menu-item-submenu @route('users.*') menu-item-active @endroute" aria-haspopup="true"
                    data-menu-toggle="hover">
                    <a href="{{ route('users.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">User</span>
                    </a>
                </li>
                {{-- User --}}

                {{-- Settings --}}
                <li class="menu-item menu-item-submenu @route(['appDiscounts.*', 'companyDetails.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Settings</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <ul class="menu-subnav">
                            <i class="menu-arrow"></i>
                            {{-- App Discount --}}
                            <li class="menu-item menu-item-submenu @route(['appDiscounts.*']) menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('appDiscounts.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">App Discount</span>
                                </a>
                            </li>
                            {{-- App Discount --}}

                            {{-- Company Details --}}
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isManager())
                                <li class="menu-item menu-item-submenu @route('companyDetails.*') menu-item-active @endroute"
                                    aria-haspopup="true" data-menu-toggle="hover">
                                    <a href="{{ route('companyDetails.index') }}" class="menu-link menu-toggle">
                                        <i class="menu-bullet menu-bullet-line">
                                            <span></span>
                                        </i>
                                        <span class="menu-text">Company Details</span>
                                    </a>
                                </li>
                            @endif
                            {{-- Company Details --}}
                        </ul>
                    </div>
                </li>
                {{-- Settings --}}
            </ul>
            <!--end::Menu Nav-->
        </div>
    </div>
</div>
