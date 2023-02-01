<?php $top_page_menu = Request()->segment(1) ? Request()->segment(1) : 'dashboard'; ?>

@switch($top_page_menu)
    @case('salespersons')
            @if(Request()->segment(2))
                @include('layouts.base.top_pages_menu.salesperson_details')
            @endif
        @break

    @default
        @includeIf('layouts.base.top_pages_menu.' . $top_page_menu)
@endswitch