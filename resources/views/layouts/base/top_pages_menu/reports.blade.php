<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item menu-item-submenu menu-item-open-dropdown" data-menu-toggle="click" aria-haspopup="true"><a
                href="javascript:;" class="menu-link menu-toggle"><span class="menu-text">Reports</span><i
                    class="menu-arrow"></i></a>
            <div class="menu-submenu  menu-submenu-fixed menu-submenu-left" style="width:700px"
                data-hor-direction="menu-submenu-left">
                <div class="menu-subnav">
                    <ul class="menu-content">
                        @if (auth()->user()->hasAnyRole('Super Admin', 'Manager', 'Cashier'))
                            <li class="menu-item ">
                                <h3 class="menu-heading menu-toggle">
                                    <i class="menu-bullet menu-bullet-dot"><span></span></i>
                                    <span class="menu-text">Sales Reports</span>
                                    <i class="menu-arrow"></i>
                                </h3>
                                
                                <ul class="menu-inner">
                                    @can('carts_access')
                                        @if (auth()->user()->hasAnyRole('Super Admin', 'Manager'))
                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.summaryReport') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Summary Report</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="menu-item " aria-haspopup="true">
                                            <a href="{{ route('reports.itemRanking') }}" class="menu-link ">
                                                <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                <span class="menu-text">Item Ranking</span>
                                            </a>
                                        </li>

                                        @if (auth()->user()->hasAnyRole('Super Admin', 'Manager', 'Cashier'))
                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.salesByItem') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Sales by Item</span>
                                                </a>
                                            </li>
                                        @endif

                                        @if (auth()->user()->hasAnyRole('Super Admin', 'Manager'))
                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.salesBySalesperson') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Sales by Salesperson</span>
                                                </a>
                                            </li>

                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.salesByPrincipal') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Sales by Principal</span>
                                                </a>
                                            </li>

                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.salesByCustomerCategory') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Sales by Customer Category</span>
                                                </a>
                                            </li>        
                                        @endif
                                    @endcan

                                    @if (auth()->user()->hasAnyRole('Super Admin', 'Manager'))
                                        @can('truckings_report_access')
                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.truckingSales') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Trucking Sales</span>
                                                </a>
                                            </li>
                                        @endcan

                                    @can('carts_access')
                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.discounts') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Discounts</span>
                                                </a>
                                            </li> 

                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.taxes') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Taxes</span>
                                                </a>
                                            </li>

                                            <li class="menu-item " aria-haspopup="true">
                                                <a href="{{ route('reports.customersReport') }}" class="menu-link ">
                                                    <i class="menu-bullet menu-bullet-line"><span></span></i>
                                                    <span class="menu-text">Customers Report</span>
                                                </a>
                                            </li>  
                                        @endif   
                                    @endcan           
                                </ul>
                            </li>
                        @endif

                        @can('expenses_report_acccess')
                            <li class="menu-item ">
                                <h3 class="menu-heading menu-toggle"><i class="menu-bullet menu-bullet-dot"><span></span></i><span
                                    class="menu-text">Expenses Reports</span><i class="menu-arrow"></i></h3>
                                <ul class="menu-inner">
                                    <li class="menu-item " aria-haspopup="true">
                                        <a href="{{ route('reports.expenses') }}" class="menu-link ">
                                            <i class="menu-bullet menu-bullet-line"><span></span></i>
                                            <span class="menu-text">Expenses</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan
                    </ul>
                </div>
            </div>
        </li>
    </ul>
</div>