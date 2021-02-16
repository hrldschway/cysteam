<!--begin::Aside-->
<div class="aside aside-left  aside-fixed  d-flex flex-column flex-row-auto" id="kt_aside">
    <!--begin::Brand-->
    <div class="brand flex-column-auto " id="kt_brand">
        <!--begin::Logo-->
        <a href="{{ route('dashboard') }}" class="brand-logo">
            <img src="{{ env("COMPANY_LOGO") }}" class="w-172px h-50px">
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
                <li class="menu-item menu-item-submenu @route('pos.*') menu-item-active @endroute" aria-haspopup="true"
                    data-menu-toggle="hover">
                    <a href="{{ route('pos.index') }}" class="menu-link">
                        <span class="menu-text">POS</span>
                    </a>
                </li>
                {{-- POS --}}

                {{-- Receipt --}}
                <li class="menu-item menu-item-submenu @route('pos.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('reports.receipts') }}" class="menu-link">
                        <span class="menu-text">Receipts</span>
                    </a>
                </li>
                {{-- Receipt --}}

                {{-- Reports --}}
                <li class="menu-item menu-item-submenu @route('reports.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Reports</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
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

                {{-- Inventory --}}
                <li class="menu-item menu-item-submenu @route(['truckings.*', 'subInventories.*', 'inventories.*']) menu-item-active menu-item-open @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Inventory</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('inventories.index') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Index</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('inventories.create') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.create') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Add New Inventory</span>
                                </a>
                            </li>
                            {{-- Item --}}
                            <li class="menu-item menu-item-submenu @route('items.*') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('items.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Item</span>
                                </a>
                            </li>
                            {{-- Item --}}

                            <li class="menu-item menu-item-submenu @route('inventories.valuation') menu-item-active @endroute"
                                aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.valuation') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Valuation</span>
                                </a>
                            </li>

                            {{-- Trucking --}}
                            {{-- <li class="menu-item menu-item-submenu @route('truckings.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                           <a href="{{ route('truckings.index') }}" class="menu-link menu-toggle">
                            <i class="menu-bullet menu-bullet-line">
                                <span></span>
                            </i>
                            <span class="menu-text">Trucking</span>
                            </a>
                </li> --}}
                {{-- Trucking --}}

                {{-- Subinventory --}}
                <li class="menu-item menu-item-submenu @route('subInventories.*') menu-item-active @endroute"
                    aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('subInventories.index') }}" class="menu-link menu-toggle">
                        <i class="menu-bullet menu-bullet-line">
                            <span></span>
                        </i>
                        <span class="menu-text">Subinventory</span>
                    </a>
                </li>
                {{-- Subinventory --}}
            </ul>
        </div>
        </li>
        {{-- Inventory --}}

        {{-- Purchases --}}
        <li class="menu-item menu-item-submenu @route('purchaseRequests.*') menu-item-active menu-item-open @endroute @route('purchaseOrders.*') menu-item-active menu-item-open @endroute"
            aria-haspopup="true" data-menu-toggle="hover">
            <a href="javascript:;" class="menu-link menu-toggle">
                <span class="menu-text">Purchases</span>
                <i class="menu-arrow"></i>
            </a>

            <div class="menu-submenu ">
                <i class="menu-arrow"></i>
                <ul class="menu-subnav">
                    <li class="menu-item menu-item-submenu @route('purchaseRequests.*') menu-item-active @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="{{ route('purchaseRequests.index', strtolower(str_replace(' ', '-', $purchaseRequestStates['ALL']))) }}"
                            class="menu-link menu-toggle">
                            <i class="menu-bullet menu-bullet-line">
                                <span></span>
                            </i>
                            <span class="menu-text">Purchase Request</span>
                        </a>
                    </li>
                    <li class="menu-item menu-item-submenu @route('purchaseOrders.*') menu-item-active @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="{{ route('purchaseOrders.index', strtolower(str_replace(' ', '-', $purchaseOrderStates['ALL']))) }}"
                            class="menu-link menu-toggle">
                            <i class="menu-bullet menu-bullet-line">
                                <span></span>
                            </i>
                            <span class="menu-text">Purchase Order</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        {{-- Purchases --}}
        
        {{-- Collection --}}
        <li class="menu-item menu-item-submenu @route(['collections.*', 'debts.*']) menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
            <a href="javascript:;" class="menu-link menu-toggle">
                <span class="menu-text">Collections</span>
                <i class="menu-arrow"></i>
            </a>

            <div class="menu-submenu ">
                <i class="menu-arrow"></i>
                <ul class="menu-subnav">
                    <li class="menu-item menu-item-submenu @route('collections.index') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                        <a href="{{ route('collections.index') }}" class="menu-link menu-toggle">
                            <i class="menu-bullet menu-bullet-line">
                                <span></span>
                            </i>
                            <span class="menu-text">Collections</span>
                        </a>
                    </li>

                    <li class="menu-item menu-item-submenu @route('debts.create') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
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

        {{-- Expense --}}
        <li class="menu-item menu-item-submenu @route('deliveries.*') menu-item-active @endroute" aria-haspopup="true"
            data-menu-toggle="hover">
            <a href="{{ route('deliveries.index') }}" class="menu-link menu-toggle">
                <span class="menu-text">Deliveries</span>
            </a>
        </li>
        {{-- Expense --}}

        {{-- Expense --}}
        <li class="menu-item menu-item-submenu @route('expenses.*') menu-item-active @endroute" aria-haspopup="true"
            data-menu-toggle="hover">
            <a href="{{ route('expenses.index') }}" class="menu-link menu-toggle">
                <span class="menu-text">Expenses</span>
            </a>
        </li>
        {{-- Expense --}}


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
                    <li class="menu-item menu-item-submenu @route('reports.salesByItem') menu-item-active @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="{{ route('reports.salesByItem') }}" class="menu-link menu-toggle">
                            <i class="menu-bullet menu-bullet-line">
                                <span></span>
                            </i>
                            <span class="menu-text">Sales By Item</span>
                        </a>
                    </li>
                </ul>
                <ul class="menu-subnav">
                    {{-- Receipt --}}
                    <li class="menu-item menu-item-submenu @route('pos.*') menu-item-active @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="{{ route('reports.receipts') }}" class="menu-link menu-toggle">
                            <i class="menu-bullet menu-bullet-line">
                                <span></span>
                            </i>
                            <span class="menu-text">Receipts</span>
                        </a>
                    </li>
                    {{-- Receipt --}}
                </ul>
                <ul class="menu-subnav">
                    <li class="menu-item menu-item-submenu @route('reports.salesByEmployee') menu-item-active @endroute"
                        aria-haspopup="true" data-menu-toggle="hover">
                        <a href="{{ route('reports.salesByEmployee') }}" class="menu-link menu-toggle">
                            <i class="menu-bullet menu-bullet-line">
                                <span></span>
                            </i>
                            <span class="menu-text">Sales By Employee</span>
                        </a>
                    </li>
                </ul>
                <ul class="menu-subnav">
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
                </ul>
            </div>
        </li>
        {{-- Report --}}

        <li class="menu-item menu-item-submenu @route('suppliers.*') menu-item-active menu-item-open @endroute @route('customers.*') menu-item-active menu-item-open @endroute"
            aria-haspopup="true" data-menu-toggle="hover">
            <a href="javascript:;" class="menu-link menu-toggle">
                <span class="menu-text">CRM & SRM</span>
                <i class="menu-arrow"></i>
            </a>

            <div class="menu-submenu ">
                <ul class="menu-subnav">
                    <i class="menu-arrow"></i>
                    {{-- Customer --}}
                    <li class="menu-item menu-item-submenu @route('customers.*') menu-item-active @endroute"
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
                </ul>
            </div>
        </li>

        {{-- Main Application --}}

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
        </ul>
        <!--end::Menu Nav-->
    </div>
    <!--end::Menu Container-->
</div>
<!--end::Aside Menu-->
</div>
<!--end::Aside-->
