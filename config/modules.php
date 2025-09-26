<?php

return [
    // Main sections
    'booking' => env('BOOKING', false),
    'lending' => env('LENDING', false),
    'loan_fund' => env('LOAN_FUND', false),
    'savings_accounts' => env('SAVINGS_ACCOUNTS', false),
    'inventory' => env('INVENTORY', false),
    'items' => env('ITEMS', false),
    'purchase_module' => env('PURCHASE_MODULE', false),
    'receivables' => env('RECEIVABLES', false),
    'payables' => env('PAYABLES', false),
    'delivery_module' => env('DELIVERY_MODULE', false),
    'report_module' => env('REPORT_MODULE', false),
    'partners' => env('PARTNERS', false),
    'customers' => env('CUSTOMERS', false),
    'suppliers' => env('SUPPLIERS', false),
    'employees' => env('EMPLOYEES', false),
    'sales_module' => env('SALES_MODULE', false),
    'comparative_sales_module' => env('COMPARATIVE_SALES_MODULE', false),
    'salespersons_module' => env('SALESPERSONS_MODULE', false),
    'merchandisers_module' => env('MERCHANDISERS_MODULE', false),
    'payroll' => env('PAYROLL', false),
    'employee_module' => env('EMPLOYEE_MODULE', false),
    'accounting' => env('ACCOUNTING', false),
    'trucking' => env('TRUCKING', false),
    'tools_module' => env('TOOLS_MODULE', false),
    'assets_module' => env('ASSETS_MODULE', false),

    // Misc feature flags referenced in views
    'module_pos' => env('MODULE_POS', false),
    'booking_custom_price' => env('BOOKING_CUSTOM_PRICE', false),
    'booking_approval' => env('BOOKING_APPROVAL', false),
    'distributor_pos' => env('DISTRIBUTOR_POS', false),
    'nfo_module' => env('NFO_MODULE', false),
    'retail' => env('RETAIL', false),
    'franchise' => env('FRANCHISE', false),
];
