<!--begin::Aside-->
<div class="aside aside-left  aside-fixed  d-flex flex-column flex-row-auto" id="kt_aside">
    <!--begin::Brand-->
    <div class="brand flex-column-auto " id="kt_brand">
        <!--begin::Logo-->
        <a href="{{ route('dashboard') }}" class="brand-logo">
            <img src="{{ env('APP_LOGO') }}" style="height: 80px"alt="">
        </a>
        <!--end::Logo-->


    </div>
    <!--end::Brand-->

    <!--begin::Aside Menu-->
    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">

        <!--begin::Menu Container-->
        <div id="kt_aside_menu" class="aside-menu my-4 " data-menu-vertical="1" data-menu-scroll="1"
            data-menu-dropdown-timeout="500">
            <!--begin::Menu Nav-->
            <ul class="menu-nav ">
                <li class="menu-item @route('dashboard') menu-item-active @endroute" aria-haspopup="true">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
                {{-- Main Application --}}
                <li class="menu-section ">
                    <h4 class="menu-text">Main Application</h4>
                    <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                </li>

                {{-- POS --}}
                <li class="menu-item menu-item-submenu @route('pos.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('pos.index') }}" class="menu-link">
                        <span class="menu-text">POS</span>
                    </a>
                </li>
                {{-- POS --}}

                {{-- Reports --}}
                <li class="menu-item menu-item-submenu @route('reports.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Reports</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.receipts') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.receipts') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Receipts</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.receivables') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.receivables', 'All') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Receivables</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.salesByItem') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesByItem') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Item</span>
                                </a>
                            </li>
                        </ul>
                        {{-- <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.salesByLabel') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesByLabel') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Label</span>
                                </a>
                            </li>
                        </ul> --}}
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.salesByEmployee') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesByEmployee') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Employee</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.discounts') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.discounts') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Discounts</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('reports.taxes') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.taxes') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Taxes</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('reports.expenses') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.expenses') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Expenses</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Report --}}

                {{-- Collection --}}

                <li class="menu-item menu-item-submenu @route('collections.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('collections.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Collection</span>
                    </a>
                </li>

                {{-- Collection --}}

                {{-- Inventory --}}
                <li class="menu-item menu-item-submenu @route('truckings.*') menu-item-active menu-item-open @endroute @route('inventories.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Inventory</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('inventories.index') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Index</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('inventories.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.create') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Add New Inventory</span>
                                </a>
                            </li>

                            {{-- <li class="menu-item menu-item-submenu @route('stockAdjustments.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('stockAdjustments.index', strtolower(str_replace(' ', '-', $stockAdjustmentTransactions['ALL']))) }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Stock Adjustment</span>
                                </a>
                            </li> --}}

                            <li class="menu-item menu-item-submenu @route('inventories.valuation') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.valuation') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Valuation</span>
                                </a>
                            </li>

                            {{-- Trucking --}}
                            <li class="menu-item menu-item-submenu @route('truckings.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('truckings.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Trucking</span>
                                </a>
                            </li>
                            {{-- Trucking --}}
                        </ul>
                    </div>
                </li>
                {{-- Inventory --}}

                {{-- <li class="menu-item menu-item-submenu @route('purchaseRequests.*') menu-item-active menu-item-open @endroute @route('purchaseOrders.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Purchases</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('purchaseRequests.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('purchaseRequests.index', strtolower(str_replace(' ', '-', $purchaseRequestStates['ALL']))) }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Purchase Request</span>
                                </a>
                            </li>
                            <li class="menu-item menu-item-submenu @route('purchaseOrders.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('purchaseOrders.index', strtolower(str_replace(' ', '-', $purchaseOrderStates['ALL']))) }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Purchase Order</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                <li class="menu-item menu-item-submenu @route('suppliers.*') menu-item-active menu-item-open @endroute @route('customers.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">CRM & SRM</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <ul class="menu-subnav">
                            <i class="menu-arrow"></i>
                            {{-- Customer --}}
                            <li class="menu-item menu-item-submenu @route('customers.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('customers.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Customer</span>
                                </a>
                            </li>
                            {{-- Customer --}}

                            {{-- Supplier --}}
                            <li class="menu-item menu-item-submenu @route('suppliers.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('suppliers.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Supplier</span>
                                </a>
                            </li>
                            {{-- Supplier --}}
                        </ul>
                    </div>
                </li>

                {{-- Medicine --}}
                <li class="menu-item menu-item-submenu @route('medicines.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('medicines.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Product</span>
                    </a>
                </li>
                {{-- Medicine --}}
                
                {{-- Expense --}}
                <li class="menu-item menu-item-submenu @route('expenses.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('expenses.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Expenses</span>
                    </a>
                </li>
                {{-- Expense --}}

                {{-- Main Application --}}

                {{-- Settings --}}
                <li class="menu-section ">
                    <h4 class="menu-text">Settings</h4>
                    <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                </li>

                {{-- Municipality --}}
                {{-- <li class="menu-item menu-item-submenu @route('municipalities.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('municipalities.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Municipality</span>
                    </a>
                </li> --}}
                {{-- Municipality --}}

                {{-- User --}}
                <li class="menu-item menu-item-submenu @route('users.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('users.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">User</span>
                    </a>
                </li>
                {{-- User --}}

                {{-- Settings --}}
            </ul>
            <!--end::Menu Nav-->
        </div>
        <!--end::Menu Container-->
    </div>
    <!--end::Aside Menu-->
</div>
<!--end::Aside-->
