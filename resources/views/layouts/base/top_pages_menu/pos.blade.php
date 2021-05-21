<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav ">
        <li class="menu-item">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <span class="menu-text">Dashboard</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<div class="w-500px pt-4">
    <div class="">
        <form action="{{ route('pos.searchReference') }}" method="post">
            @csrf
            <div class="form-group d-lg-block d-sm-none d-none">
                <div class="input-group">
                    <input type="text" class="form-control" name="reference_number" placeholder="Type Reference Number">
                    <div class="input-group-append">
                        <button id="fadeshow1" class="btn btn-primary" type="submit"><i class="flaticon-search"></i> Find</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>