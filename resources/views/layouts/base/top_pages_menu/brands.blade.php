<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('categories.index') }}" class="menu-link active">
                <span class="menu-text">Category</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item menu-item-active">
            <a href="{{ route('brands.index') }}" class="menu-link">
                <span class="menu-text">Brand</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ route('items.index') }}" class="menu-link">
                <span class="menu-text">Item</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ route('manufacturers.index') }}" class="menu-link">
                <span class="menu-text">Manufacturer</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('sections.index') }}" class="menu-link">
                <span class="menu-text">Section</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->