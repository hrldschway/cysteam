<?php $top_page_menu = Request()->segment(1) ? Request()->segment(1) : 'dashboard'; ?>

@switch($top_page_menu)
    @case('salespersons')
            @if(Request()->segment(2))
                @include('layouts.base.top_pages_menu.salesperson_details')
            @else
                @include('layouts.base.top_pages_menu.salespersons')
            @endif
        @break

    @case('merchandisers')
            @if(Request()->segment(2))
                @include('layouts.base.top_pages_menu.merchandiser_details')
            @endif
        @break
        
    @case('collections')
            @if(Request()->segment(1))
                @include('layouts.base.top_pages_menu.collections')
            @endif
        @break
    
    @case('borrowers')
            @if(Request()->segment(1))
                @include('layouts.base.top_pages_menu.lending-title')
            @endif
        @break
    
    @case('loans')
            @if(Request()->segment(1))
                @include('layouts.base.top_pages_menu.lending-title')
            @endif
        @break
    
    @case('borrower-groups')
            @if(Request()->segment(1))
                @include('layouts.base.top_pages_menu.lending-title')
            @endif
        @break
    
    @case('loans')
            @if(Request()->segment(1))
                @include('layouts.base.top_pages_menu.lending-title')
            @endif
        @break
    
    @case('banks')
            @if(Request()->segment(1))
                @include('layouts.base.top_pages_menu.lending-title')
            @endif
        @break

    @default
        @includeIf('layouts.base.top_pages_menu.' . $top_page_menu)
@endswitch