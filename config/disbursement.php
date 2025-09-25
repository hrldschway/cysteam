<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enhanced Disbursement Feature
    |--------------------------------------------------------------------------
    |
    | Configuration for the new Livewire-powered disbursement feature
    |
    */

    // Enable the enhanced disbursement feature
    'enabled' => env('ENHANCED_DISBURSEMENT_ENABLED', true),

    // Show banner on old disbursement page
    'show_upgrade_banner' => env('SHOW_DISBURSEMENT_UPGRADE_BANNER', true),

    // Partner search configuration
    'partner_search' => [
        'debounce_delay' => 300,  // milliseconds
        'max_results' => 15,      // maximum search results
        'min_characters' => 1,    // minimum characters to trigger search
    ],

    // Performance settings
    'performance' => [
        'cache_search_results' => true,
        'cache_duration' => 300, // seconds
        'enable_animations' => true,
    ],

    // Feature flags
    'features' => [
        'keyboard_navigation' => true,
        'auto_format_currency' => true,
        'success_animations' => true,
        'responsive_design' => true,
        'datepicker_integration' => true,
    ],
];