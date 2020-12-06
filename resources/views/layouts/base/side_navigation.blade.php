<!--begin::Aside-->
<div class="aside aside-left  aside-fixed  d-flex flex-column flex-row-auto" id="kt_aside">
    <!--begin::Brand-->
    <div class="brand flex-column-auto " id="kt_brand">
        <!--begin::Logo-->
        <a href="{{ route('dashboard') }}" class="brand-logo">
            Princemark
        </a>
        <!--end::Logo-->

        <!--begin::Toggle-->
        <button class="brand-toggle btn btn-sm px-0" id="kt_aside_toggle">
            <span class="svg-icon svg-icon svg-icon-xl">
                <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-left.svg-->
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon points="0 0 24 0 24 24 0 24" />
                        <path d="M5.29288961,6.70710318 C4.90236532,6.31657888 4.90236532,5.68341391 5.29288961,5.29288961 C5.68341391,4.90236532 6.31657888,4.90236532 6.70710318,5.29288961 L12.7071032,11.2928896 C13.0856821,11.6714686 13.0989277,12.281055 12.7371505,12.675721 L7.23715054,18.675721 C6.86395813,19.08284 6.23139076,19.1103429 5.82427177,18.7371505 C5.41715278,18.3639581 5.38964985,17.7313908 5.76284226,17.3242718 L10.6158586,12.0300721 L5.29288961,6.70710318 Z" fill="#000000" fill-rule="nonzero" transform="translate(8.999997, 11.999999) scale(-1, 1) translate(-8.999997, -11.999999) " />
                        <path d="M10.7071009,15.7071068 C10.3165766,16.0976311 9.68341162,16.0976311 9.29288733,15.7071068 C8.90236304,15.3165825 8.90236304,14.6834175 9.29288733,14.2928932 L15.2928873,8.29289322 C15.6714663,7.91431428 16.2810527,7.90106866 16.6757187,8.26284586 L22.6757187,13.7628459 C23.0828377,14.1360383 23.1103407,14.7686056 22.7371482,15.1757246 C22.3639558,15.5828436 21.7313885,15.6103465 21.3242695,15.2371541 L16.0300699,10.3841378 L10.7071009,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(15.999997, 11.999999) scale(-1, 1) rotate(-270.000000) translate(-15.999997, -11.999999) " />
                    </g>
                </svg>
                <!--end::Svg Icon-->
            </span>
        </button>
        <!--end::Toolbar-->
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
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('reports.salesByLabel') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('reports.salesByLabel') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Sales By Label</span>
                                </a>
                            </li>
                        </ul>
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

                {{-- Trucking --}}
                <li class="menu-item menu-item-submenu @route('truckings.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('truckings.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Trucking</span>
                    </a>
                </li>
                {{-- Trucking --}}

                {{-- Inventory --}}
                <li class="menu-item menu-item-submenu @route('inventories.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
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

                            <li class="menu-item menu-item-submenu @route('inventories.create') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.create') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Create</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('inventories.valuation') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('inventories.valuation') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Valuation</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Inventory --}}

                {{-- Medicine --}}
                <li class="menu-item menu-item-submenu @route('medicines.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('medicines.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Medicine</span>
                    </a>
                </li>
                {{-- Medicine --}}

                <li class="menu-item menu-item-submenu @route('purchaseRequests.*') menu-item-active menu-item-open @endroute @route('purchaseOrders.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Purchases</span>
                        <i class="menu-arrow"></i>
                    </a>

                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            {{-- Purchase Request --}}
                            <li class="menu-item menu-item-submenu @route('purchaseRequests.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('purchaseRequests.index', strtolower(str_replace(' ', '-', $purchaseRequestStates['ALL']))) }}" class="menu-link menu-toggle">
                                    <span class="menu-text">Purchase Request</span>
                                </a>
                            </li>
                            {{-- Purchase Request --}}

                            {{-- Purchase Order --}}
                            <li class="menu-item menu-item-submenu @route('purchaseOrders.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('purchaseOrders.index', strtolower(str_replace(' ', '-', $purchaseOrderStates['ALL']))) }}" class="menu-link menu-toggle">
                                    <span class="menu-text">Purchase Order</span>
                                </a>
                            </li>
                            {{-- Purchase Order --}}
                        </ul>
                    </div>
                </li>
                
                {{-- Projects --}}
                <li class="menu-item menu-item-submenu @route(['agencyProjects.*', 'municipalities.*']) menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Projects</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('agencyProjects.index') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('agencyProjects.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">List of Projects</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('municipalities.index') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('municipalities.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Municipality</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Projects --}}

                {{-- Supplier --}}
                <li class="menu-item menu-item-submenu @route('suppliers.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('suppliers.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Supplier</span>
                    </a>
                </li>
                {{-- Supplier --}}

                {{-- Customer --}}
                <li class="menu-item menu-item-submenu @route('customers.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('customers.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Customer</span>
                    </a>
                </li>
                {{-- Customer --}}

                {{-- Expense --}}
                <li class="menu-item menu-item-submenu @route('expenses.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('expenses.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Expense</span>
                    </a>
                </li>
                {{-- Expense --}}

                {{-- Stock Adjustment --}}
                <li class="menu-item menu-item-submenu @route('stockAdjustments.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('stockAdjustments.index', strtolower(str_replace(' ', '-', $stockAdjustmentTransactions['ALL']))) }}" class="menu-link menu-toggle">
                        <span class="menu-text">Stock Adjustment</span>
                    </a>
                </li>
                {{-- Stock Adjustment --}}

                {{-- Main Application --}}

                {{-- Settings --}}
                <li class="menu-section ">
                    <h4 class="menu-text">Settings</h4>
                    <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                </li>

                {{-- Waybill --}}
                <li class="menu-item menu-item-submenu @route('waybills.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('waybills.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Waybill</span>
                    </a>
                </li>
                {{-- Waybill --}}

                {{-- Manufacturer --}}
                <li class="menu-item menu-item-submenu @route('manufacturers.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('manufacturers.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Manufacturer</span>
                    </a>
                </li>
                {{-- Manufacturer --}}

                {{-- Municipality --}}
                <li class="menu-item menu-item-submenu @route('municipalities.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('municipalities.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Municipality</span>
                    </a>
                </li>
                {{-- Municipality --}}

                {{-- Shelve --}}
                <li class="menu-item menu-item-submenu @route('shelves.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('shelves.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Shelve</span>
                    </a>
                </li>
                {{-- Shelve --}}

                {{-- Label --}}
                <li class="menu-item menu-item-submenu @route('labels.*') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="{{ route('labels.index') }}" class="menu-link menu-toggle">
                        <span class="menu-text">Label</span>
                    </a>
                </li>
                {{-- Label --}}

                {{-- Lots --}}
                <li class="menu-item menu-item-submenu @route('lots.*') menu-item-active menu-item-open @endroute" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="menu-text">Lots</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu ">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">
                            <li class="menu-item menu-item-submenu @route('lots.index') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('lots.index') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Index</span>
                                </a>
                            </li>

                            <li class="menu-item menu-item-submenu @route('lots.expiration') menu-item-active @endroute" aria-haspopup="true" data-menu-toggle="hover">
                                <a href="{{ route('lots.expiration') }}" class="menu-link menu-toggle">
                                    <i class="menu-bullet menu-bullet-line">
                                        <span></span>
                                    </i>
                                    <span class="menu-text">Expiration</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Lots --}}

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
