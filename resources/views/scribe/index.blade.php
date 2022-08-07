<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Business System API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=PT+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@10.7.2/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@10.7.2/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var baseUrl = "http://localhost";
        var useCsrf = Boolean(1);
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-3.28.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-3.28.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image" />
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                                                                            <ul id="tocify-header-0" class="tocify-header">
                    <li class="tocify-item level-1" data-unique="introduction">
                        <a href="#introduction">Introduction</a>
                    </li>
                                            
                                                                    </ul>
                                                <ul id="tocify-header-1" class="tocify-header">
                    <li class="tocify-item level-1" data-unique="authenticating-requests">
                        <a href="#authenticating-requests">Authenticating requests</a>
                    </li>
                                            
                                                </ul>
                    
                    <ul id="tocify-header-2" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authentication">
                    <a href="#authentication">Authentication</a>
                </li>
                                    <ul id="tocify-subheader-authentication" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-auth-login">
                        <a href="#authentication-POSTapi-auth-login">Login</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-auth-register">
                        <a href="#authentication-POSTapi-auth-register">Register</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="authentication-GETapi-auth-logout">
                        <a href="#authentication-GETapi-auth-logout">Log out the currently logged in user.</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="authentication-GETapi-auth-user">
                        <a href="#authentication-GETapi-auth-user">Get the authenticated User</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-3" class="tocify-header">
                <li class="tocify-item level-1" data-unique="items">
                    <a href="#items">Items</a>
                </li>
                                    <ul id="tocify-subheader-items" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="items-GETapi-items">
                        <a href="#items-GETapi-items">Item List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-GETapi-items-basic">
                        <a href="#items-GETapi-items-basic">Item Basic List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-GETapi-items--id-">
                        <a href="#items-GETapi-items--id-">Show Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-GETapi-items--item--variants">
                        <a href="#items-GETapi-items--item--variants">Item Variant List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-GETapi-items--item--modifiers">
                        <a href="#items-GETapi-items--item--modifiers">Modifier List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-POSTapi-items">
                        <a href="#items-POSTapi-items">Create Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-PUTapi-items--id-">
                        <a href="#items-PUTapi-items--id-">Update Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-PUTapi-items--item--category">
                        <a href="#items-PUTapi-items--item--category">Attach Category</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-PUTapi-items--item--variants">
                        <a href="#items-PUTapi-items--item--variants">Attach Variant</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-PUTapi-items--item--section">
                        <a href="#items-PUTapi-items--item--section">Attach Section</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-PUTapi-items--item--brand">
                        <a href="#items-PUTapi-items--item--brand">Attach Brand</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-PUTapi-items--item--modifiers">
                        <a href="#items-PUTapi-items--item--modifiers">Attach Modifier</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-DELETEapi-items--id-">
                        <a href="#items-DELETEapi-items--id-">Delete Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-DELETEapi-items--item--category">
                        <a href="#items-DELETEapi-items--item--category">Detach Category</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-DELETEapi-items--item--variants--itemVariant-">
                        <a href="#items-DELETEapi-items--item--variants--itemVariant-">Detach Variant</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-DELETEapi-items--item--section">
                        <a href="#items-DELETEapi-items--item--section">Detach Section</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-DELETEapi-items--item--brand">
                        <a href="#items-DELETEapi-items--item--brand">Detach Brand</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-DELETEapi-items--item--modifiers">
                        <a href="#items-DELETEapi-items--item--modifiers">Detach Modifier</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="items-POSTapi-items--item--upload-media">
                        <a href="#items-POSTapi-items--item--upload-media">Item Upload Media</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-4" class="tocify-header">
                <li class="tocify-item level-1" data-unique="sections">
                    <a href="#sections">Sections</a>
                </li>
                                    <ul id="tocify-subheader-sections" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="sections-GETapi-sections">
                        <a href="#sections-GETapi-sections">Section List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="sections-GETapi-sections--id-">
                        <a href="#sections-GETapi-sections--id-">Show Section</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="sections-POSTapi-sections">
                        <a href="#sections-POSTapi-sections">Create Section</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="sections-PUTapi-sections--id-">
                        <a href="#sections-PUTapi-sections--id-">Update Section</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="sections-DELETEapi-sections--id-">
                        <a href="#sections-DELETEapi-sections--id-">Delete Section</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-5" class="tocify-header">
                <li class="tocify-item level-1" data-unique="request-withdrawals">
                    <a href="#request-withdrawals">Request Withdrawals</a>
                </li>
                                    <ul id="tocify-subheader-request-withdrawals" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="request-withdrawals-GETapi-inventory-withdrawals">
                        <a href="#request-withdrawals-GETapi-inventory-withdrawals">Request Withdrawal List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawals-GETapi-inventory-withdrawals-employees">
                        <a href="#request-withdrawals-GETapi-inventory-withdrawals-employees">Employees With Request Withdrawal</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawals-GETapi-inventory-withdrawals--inventoryWithdrawal-">
                        <a href="#request-withdrawals-GETapi-inventory-withdrawals--inventoryWithdrawal-">Show Request Withdrawal</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawals-POSTapi-inventory-withdrawals">
                        <a href="#request-withdrawals-POSTapi-inventory-withdrawals">Create Request Withdrawal</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawals-PUTapi-inventory-withdrawals--inventoryWithdrawal-">
                        <a href="#request-withdrawals-PUTapi-inventory-withdrawals--inventoryWithdrawal-">Update Request Withdrawal</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawals-DELETEapi-inventory-withdrawals--inventoryWithdrawal-">
                        <a href="#request-withdrawals-DELETEapi-inventory-withdrawals--inventoryWithdrawal-">Delete Request Withdrawal</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-6" class="tocify-header">
                <li class="tocify-item level-1" data-unique="request-withdrawal-items">
                    <a href="#request-withdrawal-items">Request Withdrawal Items</a>
                </li>
                                    <ul id="tocify-subheader-request-withdrawal-items" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="request-withdrawal-items-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">
                        <a href="#request-withdrawal-items-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">Request Withdrawal Item List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawal-items-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
                        <a href="#request-withdrawal-items-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">Show Request Withdrawal Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawal-items-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">
                        <a href="#request-withdrawal-items-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">Create Request Withdrawal Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawal-items-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
                        <a href="#request-withdrawal-items-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">Update Request Withdrawal Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="request-withdrawal-items-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
                        <a href="#request-withdrawal-items-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">Delete Request Withdrawal Item</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-7" class="tocify-header">
                <li class="tocify-item level-1" data-unique="purchase-order-items">
                    <a href="#purchase-order-items">Purchase Order Items</a>
                </li>
                                    <ul id="tocify-subheader-purchase-order-items" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="purchase-order-items-GETapi-purchase-orders--purchaseOrder--purchase-order-items">
                        <a href="#purchase-order-items-GETapi-purchase-orders--purchaseOrder--purchase-order-items">Purchase Order Item List</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-8" class="tocify-header">
                <li class="tocify-item level-1" data-unique="purchase-order">
                    <a href="#purchase-order">Purchase Order</a>
                </li>
                                    <ul id="tocify-subheader-purchase-order" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="purchase-order-GETapi-purchase-orders--purchaseOrder-">
                        <a href="#purchase-order-GETapi-purchase-orders--purchaseOrder-">Show Purchase Order</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-9" class="tocify-header">
                <li class="tocify-item level-1" data-unique="not-served-items">
                    <a href="#not-served-items">Not Served Items</a>
                </li>
                                    <ul id="tocify-subheader-not-served-items" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="not-served-items-GETapi-not-served-items">
                        <a href="#not-served-items-GETapi-not-served-items">Not Served Item List</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-10" class="tocify-header">
                <li class="tocify-item level-1" data-unique="modifiers">
                    <a href="#modifiers">Modifiers</a>
                </li>
                                    <ul id="tocify-subheader-modifiers" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="modifiers-GETapi-modifiers">
                        <a href="#modifiers-GETapi-modifiers">Modifier List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifiers-GETapi-modifiers--id-">
                        <a href="#modifiers-GETapi-modifiers--id-">Show Modifier</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifiers-POSTapi-modifiers">
                        <a href="#modifiers-POSTapi-modifiers">Create Modifier</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifiers-PUTapi-modifiers--id-">
                        <a href="#modifiers-PUTapi-modifiers--id-">Update Modifier</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifiers-DELETEapi-modifiers--id-">
                        <a href="#modifiers-DELETEapi-modifiers--id-">Remove Modifier</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-11" class="tocify-header">
                <li class="tocify-item level-1" data-unique="modifier-items">
                    <a href="#modifier-items">Modifier Items</a>
                </li>
                                    <ul id="tocify-subheader-modifier-items" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="modifier-items-GETapi-modifiers--modifier--modifier-items">
                        <a href="#modifier-items-GETapi-modifiers--modifier--modifier-items">Modifier Modifier Items</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifier-items-GETapi-modifiers--modfiier--modifier-items--modifierItem-">
                        <a href="#modifier-items-GETapi-modifiers--modfiier--modifier-items--modifierItem-">Show Modifier Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifier-items-POSTapi-modifiers--modifier--modifier-items">
                        <a href="#modifier-items-POSTapi-modifiers--modifier--modifier-items">Create Modifier Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifier-items-PUTapi-modifiers--modifier--modifier-items--modifierItem-">
                        <a href="#modifier-items-PUTapi-modifiers--modifier--modifier-items--modifierItem-">Update Modifier Item</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="modifier-items-DELETEapi-modifiers--modifier--modifier-items--modifierItem-">
                        <a href="#modifier-items-DELETEapi-modifiers--modifier--modifier-items--modifierItem-">Delete Modifier Item</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-12" class="tocify-header">
                <li class="tocify-item level-1" data-unique="item-ingredients">
                    <a href="#item-ingredients">Item Ingredients</a>
                </li>
                                    <ul id="tocify-subheader-item-ingredients" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="item-ingredients-GETapi-item-variants--itemVariant--item-ingredients">
                        <a href="#item-ingredients-GETapi-item-variants--itemVariant--item-ingredients">Item Variant Ingredients</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="item-ingredients-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
                        <a href="#item-ingredients-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-">Show Item Ingredient</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="item-ingredients-GETapi-item-variants--itemVariant--unit-of-measurements">
                        <a href="#item-ingredients-GETapi-item-variants--itemVariant--unit-of-measurements">GET api/item-variants/{itemVariant}/unit-of-measurements</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="item-ingredients-POSTapi-item-variants--itemVariant--item-ingredients">
                        <a href="#item-ingredients-POSTapi-item-variants--itemVariant--item-ingredients">Create Item Ingredient</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="item-ingredients-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
                        <a href="#item-ingredients-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-">Update Item Ingredient</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="item-ingredients-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
                        <a href="#item-ingredients-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-">Delete Item Ingredient</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-13" class="tocify-header">
                <li class="tocify-item level-1" data-unique="brands">
                    <a href="#brands">Brands</a>
                </li>
                                    <ul id="tocify-subheader-brands" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="brands-GETapi-brands">
                        <a href="#brands-GETapi-brands">Brand List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="brands-GETapi-brands--id-">
                        <a href="#brands-GETapi-brands--id-">Show Brand</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="brands-POSTapi-brands">
                        <a href="#brands-POSTapi-brands">Create Brand</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="brands-PUTapi-brands--id-">
                        <a href="#brands-PUTapi-brands--id-">Update Brand</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="brands-DELETEapi-brands--id-">
                        <a href="#brands-DELETEapi-brands--id-">Delete Brand</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-14" class="tocify-header">
                <li class="tocify-item level-1" data-unique="inventory-count-discrepancy">
                    <a href="#inventory-count-discrepancy">Inventory Count Discrepancy</a>
                </li>
                                    <ul id="tocify-subheader-inventory-count-discrepancy" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="inventory-count-discrepancy-POSTapi-inventory-count-discrepancies">
                        <a href="#inventory-count-discrepancy-POSTapi-inventory-count-discrepancies">Create Inventory Count Discrepancy</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-15" class="tocify-header">
                <li class="tocify-item level-1" data-unique="inventory-adjustments">
                    <a href="#inventory-adjustments">Inventory Adjustments</a>
                </li>
                                    <ul id="tocify-subheader-inventory-adjustments" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="inventory-adjustments-POSTapi-inventory-adjustments">
                        <a href="#inventory-adjustments-POSTapi-inventory-adjustments">Create Inventory Adjustment</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-16" class="tocify-header">
                <li class="tocify-item level-1" data-unique="inventories">
                    <a href="#inventories">Inventories</a>
                </li>
                                    <ul id="tocify-subheader-inventories" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="inventories-GETapi-inventories-expiry-watcher">
                        <a href="#inventories-GETapi-inventories-expiry-watcher">Expiry Watcher</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="inventories-GETapi-inventories-valuation">
                        <a href="#inventories-GETapi-inventories-valuation">Inventory Valuation</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="inventories-GETapi-inventories-item--item-">
                        <a href="#inventories-GETapi-inventories-item--item-">Show Item Iventories</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="inventories-POSTapi-inventories">
                        <a href="#inventories-POSTapi-inventories">Create Inventory</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="inventories-PUTapi-inventories--id-">
                        <a href="#inventories-PUTapi-inventories--id-">Update Inventory</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-17" class="tocify-header">
                <li class="tocify-item level-1" data-unique="floating-inventories">
                    <a href="#floating-inventories">Floating Inventories</a>
                </li>
                                    <ul id="tocify-subheader-floating-inventories" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="floating-inventories-GETapi-floating-inventories">
                        <a href="#floating-inventories-GETapi-floating-inventories">Floating Inventory List</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-18" class="tocify-header">
                <li class="tocify-item level-1" data-unique="customer">
                    <a href="#customer">Customer</a>
                </li>
                                    <ul id="tocify-subheader-customer" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="customer-GETapi-customers">
                        <a href="#customer-GETapi-customers">Display a listing of the resource.</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="customer-GETapi-customers--customer--collection-transactions">
                        <a href="#customer-GETapi-customers--customer--collection-transactions">Show Collection Transaction</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="customer-POSTapi-customers">
                        <a href="#customer-POSTapi-customers">Create Customer</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-19" class="tocify-header">
                <li class="tocify-item level-1" data-unique="counterparts">
                    <a href="#counterparts">Counterparts</a>
                </li>
                                    <ul id="tocify-subheader-counterparts" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="counterparts-GETapi-items--item--counterpart-items">
                        <a href="#counterparts-GETapi-items--item--counterpart-items">Item Counterpart Items</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-20" class="tocify-header">
                <li class="tocify-item level-1" data-unique="collections">
                    <a href="#collections">Collections</a>
                </li>
                                    <ul id="tocify-subheader-collections" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="collections-GETapi-collections">
                        <a href="#collections-GETapi-collections">Collection List</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-21" class="tocify-header">
                <li class="tocify-item level-1" data-unique="collection-transaction">
                    <a href="#collection-transaction">Collection Transaction</a>
                </li>
                                    <ul id="tocify-subheader-collection-transaction" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="collection-transaction-GETapi-collection-transactions--collectionTransaction--payments">
                        <a href="#collection-transaction-GETapi-collection-transactions--collectionTransaction--payments">Collection Transaction Payments</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="collection-transaction-POSTapi-collection-transactions--collectionTransaction--payment">
                        <a href="#collection-transaction-POSTapi-collection-transactions--collectionTransaction--payment">Collection Transaction Payment</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="collection-transaction-PUTapi-collection-transactions--collectionTransaction--cancel">
                        <a href="#collection-transaction-PUTapi-collection-transactions--collectionTransaction--cancel">Cancel Collection Transaction</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-22" class="tocify-header">
                <li class="tocify-item level-1" data-unique="categories">
                    <a href="#categories">Categories</a>
                </li>
                                    <ul id="tocify-subheader-categories" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="categories-GETapi-categories">
                        <a href="#categories-GETapi-categories">Category List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="categories-GETapi-categories--id-">
                        <a href="#categories-GETapi-categories--id-">Show Category</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="categories-POSTapi-categories">
                        <a href="#categories-POSTapi-categories">Create Category</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="categories-PUTapi-categories--id-">
                        <a href="#categories-PUTapi-categories--id-">Update Category</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="categories-DELETEapi-categories--id-">
                        <a href="#categories-DELETEapi-categories--id-">Delete Category</a>
                    </li>
                                                    </ul>
                            </ul>
                    <ul id="tocify-header-23" class="tocify-header">
                <li class="tocify-item level-1" data-unique="variants">
                    <a href="#variants">Variants</a>
                </li>
                                    <ul id="tocify-subheader-variants" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="variants-GETapi-variants">
                        <a href="#variants-GETapi-variants">Variant List</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="variants-GETapi-variants--id-">
                        <a href="#variants-GETapi-variants--id-">Show Variant</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="variants-POSTapi-variants">
                        <a href="#variants-POSTapi-variants">Create Variant</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="variants-PUTapi-variants--id-">
                        <a href="#variants-PUTapi-variants--id-">Update Variant</a>
                    </li>
                                    <li class="tocify-item level-2" data-unique="variants-DELETEapi-variants--id-">
                        <a href="#variants-DELETEapi-variants--id-">Delete Variant</a>
                    </li>
                                                    </ul>
                            </ul>
        
                        
            </div>

            <ul class="toc-footer" id="toc-footer">
                            <li><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                            <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
                    </ul>
        <ul class="toc-footer" id="last-updated">
        <li>Last updated: July 18 2022</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<p>This documentation aims to provide all the information you need to work with our API.</p>
<aside>As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).</aside>
<blockquote>
<p>Base URL</p>
</blockquote>
<pre><code class="language-yaml">http://localhost</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {YOUR_TOKEN}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>You can retrieve your token by visiting your dashboard and clicking <b>Generate API token</b>.</p>

        <h1 id="authentication">Authentication</h1>

    <p>APIs to manage the authentication of user.</p>

            <h2 id="authentication-POSTapi-auth-login">Login</h2>

<p>
</p>

<p>Log in a user with the provided credentials.</p>

<span id="example-requests-POSTapi-auth-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/auth/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"superadmin@sprintydigital.com\",
    \"password\": null,
    \"business_code\": \"CYSTSD\",
    \"device_id\": \"00000000-00000000-01234567-89ABCDEF\",
    \"device_model\": \"iPhone\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/auth/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "superadmin@sprintydigital.com",
    "password": null,
    "business_code": "CYSTSD",
    "device_id": "00000000-00000000-01234567-89ABCDEF",
    "device_model": "iPhone"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-auth-login">
</span>
<span id="execution-results-POSTapi-auth-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-auth-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-auth-login"></code></pre>
</span>
<span id="execution-error-POSTapi-auth-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-auth-login"></code></pre>
</span>
<form id="form-POSTapi-auth-login" data-method="POST"
      data-path="api/auth/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-auth-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-auth-login"
                    onclick="tryItOut('POSTapi-auth-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-auth-login"
                    onclick="cancelTryOut('POSTapi-auth-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-auth-login" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/auth/login</code></b>
        </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>email</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="email"
               data-endpoint="POSTapi-auth-login"
               value="superadmin@sprintydigital.com"
               data-component="body" hidden>
    <br>
<p>Must be a valid email address.</p>
        </p>
                <p>
            <b><code>password</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="password"
               data-endpoint="POSTapi-auth-login"
               value=""
               data-component="body" hidden>
    <br>

        </p>
                <p>
            <b><code>business_code</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="business_code"
               data-endpoint="POSTapi-auth-login"
               value="CYSTSD"
               data-component="body" hidden>
    <br>
<p>The business code in the environment and must be 6 characters.</p>
        </p>
                <p>
            <b><code>device_id</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="device_id"
               data-endpoint="POSTapi-auth-login"
               value="00000000-00000000-01234567-89ABCDEF"
               data-component="body" hidden>
    <br>
<p>The device id of the current device.</p>
        </p>
                <p>
            <b><code>device_model</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="device_model"
               data-endpoint="POSTapi-auth-login"
               value="iPhone"
               data-component="body" hidden>
    <br>
<p>The device type.</p>
        </p>
        </form>

            <h2 id="authentication-POSTapi-auth-register">Register</h2>

<p>
</p>

<p>Register a new user.</p>

<span id="example-requests-POSTapi-auth-register">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/auth/register" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"Admin\",
    \"email\": \"superadmin@sprintydigital.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/auth/register"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "Admin",
    "email": "superadmin@sprintydigital.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-auth-register">
</span>
<span id="execution-results-POSTapi-auth-register" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-auth-register"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-auth-register"></code></pre>
</span>
<span id="execution-error-POSTapi-auth-register" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-auth-register"></code></pre>
</span>
<form id="form-POSTapi-auth-register" data-method="POST"
      data-path="api/auth/register"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-auth-register', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-auth-register"
                    onclick="tryItOut('POSTapi-auth-register');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-auth-register"
                    onclick="cancelTryOut('POSTapi-auth-register');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-auth-register" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/auth/register</code></b>
        </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-auth-register"
               value="Admin"
               data-component="body" hidden>
    <br>
<p>The name of the user.</p>
        </p>
                <p>
            <b><code>email</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="email"
               data-endpoint="POSTapi-auth-register"
               value="superadmin@sprintydigital.com"
               data-component="body" hidden>
    <br>
<p>Must be unique from the records and a valid email address.</p>
        </p>
                <p>
            <b><code>password</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="password"
               data-endpoint="POSTapi-auth-register"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be at least 6 characters.</p>
        </p>
        </form>

            <h2 id="authentication-GETapi-auth-logout">Log out the currently logged in user.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-auth-logout">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/auth/logout" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/auth/logout"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-auth-logout">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary>
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre>
        </details>         <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-auth-logout" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-auth-logout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-auth-logout"></code></pre>
</span>
<span id="execution-error-GETapi-auth-logout" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-auth-logout"></code></pre>
</span>
<form id="form-GETapi-auth-logout" data-method="GET"
      data-path="api/auth/logout"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-auth-logout', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-auth-logout"
                    onclick="tryItOut('GETapi-auth-logout');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-auth-logout"
                    onclick="cancelTryOut('GETapi-auth-logout');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-auth-logout" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/auth/logout</code></b>
        </p>
                <p>
            <label id="auth-GETapi-auth-logout" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-auth-logout"
                                                                data-component="header"></label>
        </p>
                </form>

            <h2 id="authentication-GETapi-auth-user">Get the authenticated User</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-auth-user">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/auth/user" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/auth/user"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-auth-user">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary>
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre>
        </details>         <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-auth-user" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-auth-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-auth-user"></code></pre>
</span>
<span id="execution-error-GETapi-auth-user" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-auth-user"></code></pre>
</span>
<form id="form-GETapi-auth-user" data-method="GET"
      data-path="api/auth/user"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-auth-user', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-auth-user"
                    onclick="tryItOut('GETapi-auth-user');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-auth-user"
                    onclick="cancelTryOut('GETapi-auth-user');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-auth-user" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/auth/user</code></b>
        </p>
                <p>
            <label id="auth-GETapi-auth-user" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-auth-user"
                                                                data-component="header"></label>
        </p>
                </form>

        <h1 id="items">Items</h1>

    <p>API routes to manage items.</p>

            <h2 id="items-GETapi-items">Item List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of items from the database.</p>

<span id="example-requests-GETapi-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 332,
                &quot;brand&quot;: &quot;CHOCOVRON GLOBAL CORP.&quot;,
                &quot;section&quot;: &quot;&quot;,
                &quot;category&quot;: &quot;Chocovron&quot;,
                &quot;name&quot;: &quot;BITESIZE CLASSIC 60G 1 x 24 x 20&quot;,
                &quot;item_code&quot;: &quot;&quot;,
                &quot;box_code&quot;: &quot;1480650169127-2&quot;,
                &quot;package_code&quot;: &quot;480650169127-5&quot;,
                &quot;price&quot;: 44,
                &quot;costing_method&quot;: &quot;FIFO&quot;,
                &quot;reorder_point&quot;: 0,
                &quot;item_type&quot;: &quot;Goods&quot;,
                &quot;description&quot;: &quot;&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 15,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/items&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/items?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/items?page=1&quot;,
        &quot;next_page_url&quot;: &quot;http://127.0.0.1:8000/api/items?page=1&quot;,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-items"></code></pre>
</span>
<span id="execution-error-GETapi-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-items"></code></pre>
</span>
<form id="form-GETapi-items" data-method="GET"
      data-path="api/items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-items"
                    onclick="tryItOut('GETapi-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-items"
                    onclick="cancelTryOut('GETapi-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/items</code></b>
        </p>
                <p>
            <label id="auth-GETapi-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-items"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the items by name.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="items-GETapi-items-basic">Item Basic List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of items with their id and name from the database.</p>

<span id="example-requests-GETapi-items-basic">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/items-basic?item_type=Goods" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items-basic"
);

const params = {
    "item_type": "Goods",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-items-basic">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 24,
            &quot;name&quot;: &quot;Car Rental&quot;
        },
        {
            &quot;id&quot;: 15,
            &quot;name&quot;: &quot;Crema de Fruta&quot;
        },
        {
            &quot;id&quot;: 14,
            &quot;name&quot;: &quot;Driver&quot;
        },
        {
            &quot;id&quot;: 13,
            &quot;name&quot;: &quot;Dump Truck&quot;
        },
        {
            &quot;id&quot;: 20,
            &quot;name&quot;: &quot;Glassy Room&quot;
        },
        {
            &quot;id&quot;: 12,
            &quot;name&quot;: &quot;Lasagna&quot;
        },
        {
            &quot;id&quot;: 8,
            &quot;name&quot;: &quot;Latte&quot;
        },
        {
            &quot;id&quot;: 31,
            &quot;name&quot;: &quot;M&amp;M's Milk Chocolate Candies&quot;
        },
        {
            &quot;id&quot;: 28,
            &quot;name&quot;: &quot;Name&quot;
        },
        {
            &quot;id&quot;: 21,
            &quot;name&quot;: &quot;Outdoor Hotel Bed&quot;
        },
        {
            &quot;id&quot;: 11,
            &quot;name&quot;: &quot;Pizza&quot;
        },
        {
            &quot;id&quot;: 30,
            &quot;name&quot;: &quot;qwer123&quot;
        },
        {
            &quot;id&quot;: 17,
            &quot;name&quot;: &quot;Romantic Room&quot;
        },
        {
            &quot;id&quot;: 22,
            &quot;name&quot;: &quot;Spa&quot;
        },
        {
            &quot;id&quot;: 32,
            &quot;name&quot;: &quot;Test 101&quot;
        }
    ],
    &quot;current_page&quot;: 1,
    &quot;total&quot;: 28,
    &quot;from&quot;: 1,
    &quot;to&quot;: 15,
    &quot;per_page&quot;: 15,
    &quot;last_page&quot;: 2,
    &quot;path&quot;: &quot;http://127.0.0.1:8000/api/items-basic&quot;,
    &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/items-basic?page=1&quot;,
    &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/items-basic?page=2&quot;,
    &quot;next_page_url&quot;: &quot;http://127.0.0.1:8000/api/items-basic?page=2&quot;,
    &quot;prev_page_url&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-items-basic" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-items-basic"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-items-basic"></code></pre>
</span>
<span id="execution-error-GETapi-items-basic" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-items-basic"></code></pre>
</span>
<form id="form-GETapi-items-basic" data-method="GET"
      data-path="api/items-basic"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-items-basic', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-items-basic"
                    onclick="tryItOut('GETapi-items-basic');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-items-basic"
                    onclick="cancelTryOut('GETapi-items-basic');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-items-basic" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/items-basic</code></b>
        </p>
                <p>
            <label id="auth-GETapi-items-basic" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-items-basic"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-items-basic"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the items by name.</p>
            </p>
                    <p>
                <b><code>item_type</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="item_type"
               data-endpoint="GETapi-items-basic"
               value="Goods"
               data-component="query" hidden>
    <br>
<p>Filter the item by type.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-items-basic"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="items-GETapi-items--id-">Show Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a Item by ID.
If the item exists, the response will return the fetched item with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-items--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-items--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 1,
        &quot;brand&quot;: &quot;Symply G Marketing&quot;,
        &quot;section&quot;: &quot;&quot;,
        &quot;category&quot;: &quot;&quot;,
        &quot;name&quot;: &quot;Keratin Shampoo with Argan Oil x 22ml x 432's&quot;,
        &quot;item_code&quot;: &quot;&quot;,
        &quot;box_code&quot;: &quot;148 090157 5900 1&quot;,
        &quot;package_code&quot;: &quot;4 809015 759004&quot;,
        &quot;price&quot;: 6,
        &quot;costing_method&quot;: &quot;FIFO&quot;,
        &quot;reorder_point&quot;: 0,
        &quot;item_type&quot;: &quot;Goods&quot;,
        &quot;description&quot;: &quot;&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-items--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-items--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-items--id-"></code></pre>
</span>
<span id="execution-error-GETapi-items--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-items--id-"></code></pre>
</span>
<form id="form-GETapi-items--id-" data-method="GET"
      data-path="api/items/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-items--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-items--id-"
                    onclick="tryItOut('GETapi-items--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-items--id-"
                    onclick="cancelTryOut('GETapi-items--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-items--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/items/{id}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-items--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-items--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="GETapi-items--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                    </form>

            <h2 id="items-GETapi-items--item--variants">Item Variant List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-items--item--variants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/items//variants" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//variants"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-items--item--variants">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;variant&quot;: &quot;Large&quot;,
            &quot;item&quot;: &quot;Desktop Full Set&quot;,
            &quot;price&quot;: null,
            &quot;cost&quot;: null
        }
    ],
    &quot;current_page&quot;: 1,
    &quot;total&quot;: 1,
    &quot;from&quot;: 1,
    &quot;to&quot;: 1,
    &quot;per_page&quot;: 15,
    &quot;last_page&quot;: 1,
    &quot;path&quot;: &quot;http://127.0.0.1:8000/api/items/359/variants&quot;,
    &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/items/359/variants?page=1&quot;,
    &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/items/359/variants?page=1&quot;,
    &quot;next_page_url&quot;: null,
    &quot;prev_page_url&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-items--item--variants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-items--item--variants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-items--item--variants"></code></pre>
</span>
<span id="execution-error-GETapi-items--item--variants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-items--item--variants"></code></pre>
</span>
<form id="form-GETapi-items--item--variants" data-method="GET"
      data-path="api/items/{item}/variants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-items--item--variants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-items--item--variants"
                    onclick="tryItOut('GETapi-items--item--variants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-items--item--variants"
                    onclick="cancelTryOut('GETapi-items--item--variants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-items--item--variants" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/items/{item}/variants</code></b>
        </p>
                <p>
            <label id="auth-GETapi-items--item--variants" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-items--item--variants"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="GETapi-items--item--variants"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-items--item--variants"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the variant by name.</p>
            </p>
                </form>

            <h2 id="items-GETapi-items--item--modifiers">Modifier List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-items--item--modifiers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/items//modifiers" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//modifiers"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-items--item--modifiers">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;Burger Add ons&quot;
        }
    ],
    &quot;current_page&quot;: 1,
    &quot;total&quot;: 1,
    &quot;from&quot;: 1,
    &quot;to&quot;: 1,
    &quot;per_page&quot;: 15,
    &quot;last_page&quot;: 1,
    &quot;path&quot;: &quot;http://127.0.0.1:8000/api/items/24/modifiers&quot;,
    &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/items/24/modifiers?page=1&quot;,
    &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/items/24/modifiers?page=1&quot;,
    &quot;next_page_url&quot;: null,
    &quot;prev_page_url&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-items--item--modifiers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-items--item--modifiers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-items--item--modifiers"></code></pre>
</span>
<span id="execution-error-GETapi-items--item--modifiers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-items--item--modifiers"></code></pre>
</span>
<form id="form-GETapi-items--item--modifiers" data-method="GET"
      data-path="api/items/{item}/modifiers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-items--item--modifiers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-items--item--modifiers"
                    onclick="tryItOut('GETapi-items--item--modifiers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-items--item--modifiers"
                    onclick="cancelTryOut('GETapi-items--item--modifiers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-items--item--modifiers" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/items/{item}/modifiers</code></b>
        </p>
                <p>
            <label id="auth-GETapi-items--item--modifiers" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-items--item--modifiers"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="GETapi-items--item--modifiers"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-items--item--modifiers"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the modifier/s by name.</p>
            </p>
                </form>

            <h2 id="items-POSTapi-items">Create Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create an item based on the value from the request.</p>
<p>If the values are valid, the item will be created and returns a 200 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-POSTapi-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"M&amp;M\'s Milk Chocolate Candies\",
    \"price\": null,
    \"costing_method\": \"FIFO\",
    \"is_prescribed\": false,
    \"reorder_point\": 0,
    \"unit_of_measurement\": \"PC\",
    \"is_available\": true,
    \"item_type\": \"Goods\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "M&amp;M's Milk Chocolate Candies",
    "price": null,
    "costing_method": "FIFO",
    "is_prescribed": false,
    "reorder_point": 0,
    "unit_of_measurement": "PC",
    "is_available": true,
    "item_type": "Goods"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{&quot;name&quot;:[&quot;Provide a name.&quot;], &quot;price&quot;:[&quot;Provide a price.&quot;, &quot;costing_method&quot;: &quot;Provide a costing method.&quot;]}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The item was created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-items"></code></pre>
</span>
<span id="execution-error-POSTapi-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-items"></code></pre>
</span>
<form id="form-POSTapi-items" data-method="POST"
      data-path="api/items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-items"
                    onclick="tryItOut('POSTapi-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-items"
                    onclick="cancelTryOut('POSTapi-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/items</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-items"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>brand_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="brand_id"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The brand ID you want to set as the brand of the item.</p>
        </p>
                <p>
            <b><code>category_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="category_id"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The category ID you want to set as the category of the item.</p>
        </p>
                <p>
            <b><code>section_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="section_id"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The section ID you want to set as the section of the item.</p>
        </p>
                <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-items"
               value="M&M's Milk Chocolate Candies"
               data-component="body" hidden>
    <br>
<p>Must be unique in the database.</p>
        </p>
                <p>
            <b><code>item_code</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="item_code"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The identifier of the item. (Used for bar codes.)</p>
        </p>
                <p>
            <b><code>box_code</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="box_code"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The identifier of the container of the item.</p>
        </p>
                <p>
            <b><code>package_code</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="package_code"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The identifier of package of the item.</p>
        </p>
                <p>
            <b><code>generic_name</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="generic_name"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Alternative name of the item. (Used for medicine items.)</p>
        </p>
                <p>
            <b><code>effects</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="effects"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The effect of the item. (Mostly used for medicine items.)</p>
        </p>
                <p>
            <b><code>price</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="price"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>The price of the item. (Excluding tax)</p>
        </p>
                <p>
            <b><code>costing_method</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="costing_method"
               data-endpoint="POSTapi-items"
               value="FIFO"
               data-component="body" hidden>
    <br>
<p>The costing method of the item. (FIFO, LIFO)</p>
        </p>
                <p>
            <b><code>is_prescribed</code></b>&nbsp;&nbsp;<small>boolean</small>     <i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-items" hidden>
            <input type="radio" name="is_prescribed"
                   value="true"
                   data-endpoint="POSTapi-items"
                   data-component="body"
            >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-items" hidden>
            <input type="radio" name="is_prescribed"
                   value="false"
                   data-endpoint="POSTapi-items"
                   data-component="body"
            >
            <code>false</code>
        </label>
    <br>
<p>If the item is prescribed or not. (Used for medicinal items.)</p>
        </p>
                <p>
            <b><code>reorder_point</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="reorder_point"
               data-endpoint="POSTapi-items"
               value="0"
               data-component="body" hidden>
    <br>
<p>The inventory quantity left before notifying to order the item.</p>
        </p>
                <p>
            <b><code>unit_of_measurement</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="unit_of_measurement"
               data-endpoint="POSTapi-items"
               value="PC"
               data-component="body" hidden>
    <br>
<p>The unit of measurement of the item.</p>
        </p>
                <p>
            <b><code>duration_before_expiration</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="duration_before_expiration"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>The duration of the item before expiration.</p>
        </p>
                <p>
            <b><code>description</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="description"
               data-endpoint="POSTapi-items"
               value=""
               data-component="body" hidden>
    <br>
<p>The description of the item.</p>
        </p>
                <p>
            <b><code>is_available</code></b>&nbsp;&nbsp;<small>boolean</small>     <i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-items" hidden>
            <input type="radio" name="is_available"
                   value="true"
                   data-endpoint="POSTapi-items"
                   data-component="body"
            >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-items" hidden>
            <input type="radio" name="is_available"
                   value="false"
                   data-endpoint="POSTapi-items"
                   data-component="body"
            >
            <code>false</code>
        </label>
    <br>
<p>The availability of the item.</p>
        </p>
                <p>
            <b><code>item_type</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="item_type"
               data-endpoint="POSTapi-items"
               value="Goods"
               data-component="body" hidden>
    <br>
<p>The type of the item. (Goods, Rental, Services)</p>
        </p>
        </form>

            <h2 id="items-PUTapi-items--id-">Update Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch an Item by ID.
If the item exists, it will validate and update an item based on the value from the request.
If the value are valid the item will be created and returns a 200 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-PUTapi-items--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"M&amp;M\'s Milk Chocolate Candies\",
    \"price\": null,
    \"costing_method\": \"FIFO\",
    \"is_prescribed\": false,
    \"reorder_point\": 0,
    \"unit_of_measurement\": \"PC\",
    \"is_available\": true,
    \"item_type\": \"Goods\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "M&amp;M's Milk Chocolate Candies",
    "price": null,
    "costing_method": "FIFO",
    "is_prescribed": false,
    "reorder_point": 0,
    "unit_of_measurement": "PC",
    "is_available": true,
    "item_type": "Goods"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-items--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{&quot;name&quot;:[&quot;Provide a name.&quot;], &quot;price&quot;:[&quot;Provide a price.&quot;, &quot;costing_method&quot;: &quot;Provide a costing method.&quot;]}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The item was updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-items--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-items--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-items--id-"></code></pre>
</span>
<span id="execution-error-PUTapi-items--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-items--id-"></code></pre>
</span>
<form id="form-PUTapi-items--id-" data-method="PUT"
      data-path="api/items/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-items--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-items--id-"
                    onclick="tryItOut('PUTapi-items--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-items--id-"
                    onclick="cancelTryOut('PUTapi-items--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-items--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/items/{id}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-items--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-items--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>brand_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="brand_id"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The brand ID you want to set as the brand of the item.</p>
        </p>
                <p>
            <b><code>category_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="category_id"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The category ID you want to set as the category of the item.</p>
        </p>
                <p>
            <b><code>section_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="section_id"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The section ID you want to set as the section of the item.</p>
        </p>
                <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="PUTapi-items--id-"
               value="M&M's Milk Chocolate Candies"
               data-component="body" hidden>
    <br>
<p>Must be unique in the database.</p>
        </p>
                <p>
            <b><code>item_code</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="item_code"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The identifier of the item. (Used for bar codes.)</p>
        </p>
                <p>
            <b><code>box_code</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="box_code"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The identifier of the container of the item.</p>
        </p>
                <p>
            <b><code>package_code</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="package_code"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The identifier of package of the item.</p>
        </p>
                <p>
            <b><code>generic_name</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="generic_name"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Alternative name of the item. (Used for medicine items.)</p>
        </p>
                <p>
            <b><code>effects</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="effects"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional The effect of the item. (Mostly used for medicine items.)</p>
        </p>
                <p>
            <b><code>price</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="price"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The price of the item. (Excluding tax)</p>
        </p>
                <p>
            <b><code>costing_method</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="costing_method"
               data-endpoint="PUTapi-items--id-"
               value="FIFO"
               data-component="body" hidden>
    <br>
<p>The costing method of the item. (FIFO, LIFO)</p>
        </p>
                <p>
            <b><code>is_prescribed</code></b>&nbsp;&nbsp;<small>boolean</small>     <i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-items--id-" hidden>
            <input type="radio" name="is_prescribed"
                   value="true"
                   data-endpoint="PUTapi-items--id-"
                   data-component="body"
            >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-items--id-" hidden>
            <input type="radio" name="is_prescribed"
                   value="false"
                   data-endpoint="PUTapi-items--id-"
                   data-component="body"
            >
            <code>false</code>
        </label>
    <br>
<p>If the item is prescribed or not. (Used for medicinal items.)</p>
        </p>
                <p>
            <b><code>reorder_point</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="reorder_point"
               data-endpoint="PUTapi-items--id-"
               value="0"
               data-component="body" hidden>
    <br>
<p>The inventory quantity left before notifying to order the item.</p>
        </p>
                <p>
            <b><code>unit_of_measurement</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="unit_of_measurement"
               data-endpoint="PUTapi-items--id-"
               value="PC"
               data-component="body" hidden>
    <br>
<p>The unit of measurement of the item.</p>
        </p>
                <p>
            <b><code>duration_before_expiration</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="duration_before_expiration"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The duration of the item before expiration.</p>
        </p>
                <p>
            <b><code>description</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="description"
               data-endpoint="PUTapi-items--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The description of the item.</p>
        </p>
                <p>
            <b><code>is_available</code></b>&nbsp;&nbsp;<small>boolean</small>     <i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-items--id-" hidden>
            <input type="radio" name="is_available"
                   value="true"
                   data-endpoint="PUTapi-items--id-"
                   data-component="body"
            >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-items--id-" hidden>
            <input type="radio" name="is_available"
                   value="false"
                   data-endpoint="PUTapi-items--id-"
                   data-component="body"
            >
            <code>false</code>
        </label>
    <br>
<p>The availability of the item.</p>
        </p>
                <p>
            <b><code>item_type</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="item_type"
               data-endpoint="PUTapi-items--id-"
               value="Goods"
               data-component="body" hidden>
    <br>
<p>The type of the item. (Goods, Rental, Services)</p>
        </p>
        </form>

            <h2 id="items-PUTapi-items--item--category">Attach Category</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to attach a category to item.</p>

<span id="example-requests-PUTapi-items--item--category">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/items//category" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"category_id\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//category"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "category_id": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-items--item--category">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;category_id&quot;: &quot;The category doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category was attached to item.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-items--item--category" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-items--item--category"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-items--item--category"></code></pre>
</span>
<span id="execution-error-PUTapi-items--item--category" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-items--item--category"></code></pre>
</span>
<form id="form-PUTapi-items--item--category" data-method="PUT"
      data-path="api/items/{item}/category"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-items--item--category', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-items--item--category"
                    onclick="tryItOut('PUTapi-items--item--category');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-items--item--category"
                    onclick="cancelTryOut('PUTapi-items--item--category');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-items--item--category" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/items/{item}/category</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-items--item--category" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-items--item--category"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="PUTapi-items--item--category"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>category_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="category_id"
               data-endpoint="PUTapi-items--item--category"
               value=""
               data-component="body" hidden>
    <br>
<p>Category ID</p>
        </p>
        </form>

            <h2 id="items-PUTapi-items--item--variants">Attach Variant</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to attach a variant to item.</p>

<span id="example-requests-PUTapi-items--item--variants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/items//variants" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"variant_id\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//variants"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "variant_id": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-items--item--variants">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;variant_id&quot;: &quot;The variant doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The variant was attached to item.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-items--item--variants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-items--item--variants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-items--item--variants"></code></pre>
</span>
<span id="execution-error-PUTapi-items--item--variants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-items--item--variants"></code></pre>
</span>
<form id="form-PUTapi-items--item--variants" data-method="PUT"
      data-path="api/items/{item}/variants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-items--item--variants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-items--item--variants"
                    onclick="tryItOut('PUTapi-items--item--variants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-items--item--variants"
                    onclick="cancelTryOut('PUTapi-items--item--variants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-items--item--variants" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/items/{item}/variants</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-items--item--variants" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-items--item--variants"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="PUTapi-items--item--variants"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>variant_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="variant_id"
               data-endpoint="PUTapi-items--item--variants"
               value=""
               data-component="body" hidden>
    <br>
<p>Variant ID</p>
        </p>
                <p>
            <b><code>price</code></b>&nbsp;&nbsp;<small>number</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="price"
               data-endpoint="PUTapi-items--item--variants"
               value=""
               data-component="body" hidden>
    <br>
<p>Price of item variant.</p>
        </p>
                <p>
            <b><code>cost</code></b>&nbsp;&nbsp;<small>number</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="cost"
               data-endpoint="PUTapi-items--item--variants"
               value=""
               data-component="body" hidden>
    <br>
<p>Cost of item variant.</p>
        </p>
        </form>

            <h2 id="items-PUTapi-items--item--section">Attach Section</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to attach section to item.</p>

<span id="example-requests-PUTapi-items--item--section">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/items/{item}/section" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items/{item}/section"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-items--item--section">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;section_id&quot;: &quot;The section doensn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The section has been attached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-items--item--section" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-items--item--section"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-items--item--section"></code></pre>
</span>
<span id="execution-error-PUTapi-items--item--section" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-items--item--section"></code></pre>
</span>
<form id="form-PUTapi-items--item--section" data-method="PUT"
      data-path="api/items/{item}/section"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-items--item--section', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-items--item--section"
                    onclick="tryItOut('PUTapi-items--item--section');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-items--item--section"
                    onclick="cancelTryOut('PUTapi-items--item--section');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-items--item--section" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/items/{item}/section</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-items--item--section" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-items--item--section"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="item"
               data-endpoint="PUTapi-items--item--section"
               value=""
               data-component="url" hidden>
    <br>
<p>id required Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>section_id</code></b>&nbsp;&nbsp;<small>required</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="section_id"
               data-endpoint="PUTapi-items--item--section"
               value=""
               data-component="body" hidden>
    <br>
<p>Section ID</p>
        </p>
        </form>

            <h2 id="items-PUTapi-items--item--brand">Attach Brand</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to attach brand to item.</p>

<span id="example-requests-PUTapi-items--item--brand">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/items/{item}/brand" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items/{item}/brand"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-items--item--brand">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;brand_id&quot;: &quot;The brand doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The brand has been attached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-items--item--brand" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-items--item--brand"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-items--item--brand"></code></pre>
</span>
<span id="execution-error-PUTapi-items--item--brand" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-items--item--brand"></code></pre>
</span>
<form id="form-PUTapi-items--item--brand" data-method="PUT"
      data-path="api/items/{item}/brand"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-items--item--brand', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-items--item--brand"
                    onclick="tryItOut('PUTapi-items--item--brand');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-items--item--brand"
                    onclick="cancelTryOut('PUTapi-items--item--brand');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-items--item--brand" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/items/{item}/brand</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-items--item--brand" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-items--item--brand"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="item"
               data-endpoint="PUTapi-items--item--brand"
               value=""
               data-component="url" hidden>
    <br>
<p>id required Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>brand_id</code></b>&nbsp;&nbsp;<small>required</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="brand_id"
               data-endpoint="PUTapi-items--item--brand"
               value=""
               data-component="body" hidden>
    <br>
<p>Brand ID</p>
        </p>
        </form>

            <h2 id="items-PUTapi-items--item--modifiers">Attach Modifier</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to attach a modifier to item.</p>

<span id="example-requests-PUTapi-items--item--modifiers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/items//modifiers" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"modifier_id\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//modifiers"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "modifier_id": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-items--item--modifiers">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;modifier_id&quot;: &quot;The modifier doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier has been attached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-items--item--modifiers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-items--item--modifiers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-items--item--modifiers"></code></pre>
</span>
<span id="execution-error-PUTapi-items--item--modifiers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-items--item--modifiers"></code></pre>
</span>
<form id="form-PUTapi-items--item--modifiers" data-method="PUT"
      data-path="api/items/{item}/modifiers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-items--item--modifiers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-items--item--modifiers"
                    onclick="tryItOut('PUTapi-items--item--modifiers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-items--item--modifiers"
                    onclick="cancelTryOut('PUTapi-items--item--modifiers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-items--item--modifiers" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/items/{item}/modifiers</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-items--item--modifiers" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-items--item--modifiers"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="PUTapi-items--item--modifiers"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>modifier_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifier_id"
               data-endpoint="PUTapi-items--item--modifiers"
               value=""
               data-component="body" hidden>
    <br>
<p>Modifier ID</p>
        </p>
        </form>

            <h2 id="items-DELETEapi-items--id-">Delete Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to delete a item based on ID.
If the item exists, it will delete the item and return 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-DELETEapi-items--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-items--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Cannot delete item because it has inventories.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-items--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-items--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-items--id-"></code></pre>
</span>
<span id="execution-error-DELETEapi-items--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-items--id-"></code></pre>
</span>
<form id="form-DELETEapi-items--id-" data-method="DELETE"
      data-path="api/items/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-items--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-items--id-"
                    onclick="tryItOut('DELETEapi-items--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-items--id-"
                    onclick="cancelTryOut('DELETEapi-items--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-items--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/items/{id}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-items--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-items--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="DELETEapi-items--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                    </form>

            <h2 id="items-DELETEapi-items--item--category">Detach Category</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to detach the category to item.</p>

<span id="example-requests-DELETEapi-items--item--category">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/items//category" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//category"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-items--item--category">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category has been detached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-items--item--category" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-items--item--category"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-items--item--category"></code></pre>
</span>
<span id="execution-error-DELETEapi-items--item--category" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-items--item--category"></code></pre>
</span>
<form id="form-DELETEapi-items--item--category" data-method="DELETE"
      data-path="api/items/{item}/category"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-items--item--category', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-items--item--category"
                    onclick="tryItOut('DELETEapi-items--item--category');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-items--item--category"
                    onclick="cancelTryOut('DELETEapi-items--item--category');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-items--item--category" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/items/{item}/category</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-items--item--category" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-items--item--category"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="DELETEapi-items--item--category"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                    <p>
                <b><code>category</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="category"
               data-endpoint="DELETEapi-items--item--category"
               value=""
               data-component="url" hidden>
    <br>
<p>Category ID</p>
            </p>
                    </form>

            <h2 id="items-DELETEapi-items--item--variants--itemVariant-">Detach Variant</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to detach variant to item.</p>

<span id="example-requests-DELETEapi-items--item--variants--itemVariant-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/items//variants/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//variants/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-items--item--variants--itemVariant-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item variant doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The variant was detached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-items--item--variants--itemVariant-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-items--item--variants--itemVariant-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-items--item--variants--itemVariant-"></code></pre>
</span>
<span id="execution-error-DELETEapi-items--item--variants--itemVariant-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-items--item--variants--itemVariant-"></code></pre>
</span>
<form id="form-DELETEapi-items--item--variants--itemVariant-" data-method="DELETE"
      data-path="api/items/{item}/variants/{itemVariant}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-items--item--variants--itemVariant-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-items--item--variants--itemVariant-"
                    onclick="tryItOut('DELETEapi-items--item--variants--itemVariant-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-items--item--variants--itemVariant-"
                    onclick="cancelTryOut('DELETEapi-items--item--variants--itemVariant-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-items--item--variants--itemVariant-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/items/{item}/variants/{itemVariant}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-items--item--variants--itemVariant-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-items--item--variants--itemVariant-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="DELETEapi-items--item--variants--itemVariant-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                    <p>
                <b><code>itemVariant</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="itemVariant"
               data-endpoint="DELETEapi-items--item--variants--itemVariant-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item Variant ID</p>
            </p>
                    </form>

            <h2 id="items-DELETEapi-items--item--section">Detach Section</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-items--item--section">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/items//section" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//section"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-items--item--section">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The section has been detached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-items--item--section" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-items--item--section"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-items--item--section"></code></pre>
</span>
<span id="execution-error-DELETEapi-items--item--section" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-items--item--section"></code></pre>
</span>
<form id="form-DELETEapi-items--item--section" data-method="DELETE"
      data-path="api/items/{item}/section"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-items--item--section', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-items--item--section"
                    onclick="tryItOut('DELETEapi-items--item--section');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-items--item--section"
                    onclick="cancelTryOut('DELETEapi-items--item--section');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-items--item--section" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/items/{item}/section</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-items--item--section" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-items--item--section"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="DELETEapi-items--item--section"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                    </form>

            <h2 id="items-DELETEapi-items--item--brand">Detach Brand</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-items--item--brand">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/items//brand" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//brand"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-items--item--brand">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The brand has been detached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-items--item--brand" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-items--item--brand"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-items--item--brand"></code></pre>
</span>
<span id="execution-error-DELETEapi-items--item--brand" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-items--item--brand"></code></pre>
</span>
<form id="form-DELETEapi-items--item--brand" data-method="DELETE"
      data-path="api/items/{item}/brand"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-items--item--brand', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-items--item--brand"
                    onclick="tryItOut('DELETEapi-items--item--brand');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-items--item--brand"
                    onclick="cancelTryOut('DELETEapi-items--item--brand');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-items--item--brand" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/items/{item}/brand</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-items--item--brand" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-items--item--brand"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="DELETEapi-items--item--brand"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                    </form>

            <h2 id="items-DELETEapi-items--item--modifiers">Detach Modifier</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-items--item--modifiers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/items//modifiers" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items//modifiers"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-items--item--modifiers">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier is not attached to item.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The brand has been detached.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-items--item--modifiers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-items--item--modifiers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-items--item--modifiers"></code></pre>
</span>
<span id="execution-error-DELETEapi-items--item--modifiers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-items--item--modifiers"></code></pre>
</span>
<form id="form-DELETEapi-items--item--modifiers" data-method="DELETE"
      data-path="api/items/{item}/modifiers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-items--item--modifiers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-items--item--modifiers"
                    onclick="tryItOut('DELETEapi-items--item--modifiers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-items--item--modifiers"
                    onclick="cancelTryOut('DELETEapi-items--item--modifiers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-items--item--modifiers" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/items/{item}/modifiers</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-items--item--modifiers" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-items--item--modifiers"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="DELETEapi-items--item--modifiers"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                    </form>

            <h2 id="items-POSTapi-items--item--upload-media">Item Upload Media</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-items--item--upload-media">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/items/2/upload/media" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items/2/upload/media"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-items--item--upload-media">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">status {&quot;status&quot;:&quot;success&quot;,&quot;message&quot;:&quot;Image was successfully uploaded.&quot;}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-items--item--upload-media" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-items--item--upload-media"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-items--item--upload-media"></code></pre>
</span>
<span id="execution-error-POSTapi-items--item--upload-media" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-items--item--upload-media"></code></pre>
</span>
<form id="form-POSTapi-items--item--upload-media" data-method="POST"
      data-path="api/items/{item}/upload/media"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-items--item--upload-media', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-items--item--upload-media"
                    onclick="tryItOut('POSTapi-items--item--upload-media');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-items--item--upload-media"
                    onclick="cancelTryOut('POSTapi-items--item--upload-media');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-items--item--upload-media" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/items/{item}/upload/media</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-items--item--upload-media" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-items--item--upload-media"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="POSTapi-items--item--upload-media"
               value="2"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="POSTapi-items--item--upload-media"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
        <details>
            <summary style="padding-bottom: 10px;">
                <b><code>data</code></b>&nbsp;&nbsp;<small>object</small>  &nbsp;
<br>

            </summary>
                                                <p>
                        <b><code>data.document_id</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="data.document_id"
               data-endpoint="POSTapi-items--item--upload-media"
               value=""
               data-component="body" hidden>
    <br>
<p>The document ID from firestore.</p>
                    </p>
                                                                <p>
                        <b><code>data.media_thumbnail</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="data.media_thumbnail"
               data-endpoint="POSTapi-items--item--upload-media"
               value=""
               data-component="body" hidden>
    <br>
<p>The thumbnail version of image in base64 format.</p>
                    </p>
                                                                <p>
                        <b><code>data.isCover</code></b>&nbsp;&nbsp;<small>boolean</small>  &nbsp;
                <label data-endpoint="POSTapi-items--item--upload-media" hidden>
            <input type="radio" name="data.isCover"
                   value="true"
                   data-endpoint="POSTapi-items--item--upload-media"
                   data-component="body"
            >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-items--item--upload-media" hidden>
            <input type="radio" name="data.isCover"
                   value="false"
                   data-endpoint="POSTapi-items--item--upload-media"
                   data-component="body"
            >
            <code>false</code>
        </label>
    <br>
<p>Check if item media is used as a cover or not.</p>
                    </p>
                                    </details>
        </p>
        </form>

        <h1 id="sections">Sections</h1>

    <p>The API routes for creating, updating, retrieving and removing a Section.</p>

            <h2 id="sections-GETapi-sections">Section List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Check if can get the list of section along with the additional information about the list and return a 200 OK response.</p>
<p>Otherwise, the request will fail if you are unauthenticated and return a 401 Unauthenticated response.</p>

<span id="example-requests-GETapi-sections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/sections" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/sections"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-sections">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Food&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/sections&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/sections?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/sections?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-sections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-sections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-sections"></code></pre>
</span>
<span id="execution-error-GETapi-sections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-sections"></code></pre>
</span>
<form id="form-GETapi-sections" data-method="GET"
      data-path="api/sections"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-sections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-sections"
                    onclick="tryItOut('GETapi-sections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-sections"
                    onclick="cancelTryOut('GETapi-sections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-sections" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/sections</code></b>
        </p>
                <p>
            <label id="auth-GETapi-sections" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-sections"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-sections"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the sections by name.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-sections"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="sections-GETapi-sections--id-">Show Section</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a Section by ID.
If the section exists, the response will return the fetched section with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-sections--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/sections/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/sections/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-sections--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The section doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;Food&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-sections--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-sections--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-sections--id-"></code></pre>
</span>
<span id="execution-error-GETapi-sections--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-sections--id-"></code></pre>
</span>
<form id="form-GETapi-sections--id-" data-method="GET"
      data-path="api/sections/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-sections--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-sections--id-"
                    onclick="tryItOut('GETapi-sections--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-sections--id-"
                    onclick="cancelTryOut('GETapi-sections--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-sections--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/sections/{id}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-sections--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-sections--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="GETapi-sections--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Section ID</p>
            </p>
                    </form>

            <h2 id="sections-POSTapi-sections">Create Section</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a section based on the value from the request.</p>
<p>If the value are valid the section will be created and returns a 200 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-POSTapi-sections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/sections" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "name=Tablet" \
    --form "image=@C:\Users\User\AppData\Local\Temp\phpFD02.tmp" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/sections"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('name', 'Tablet');
body.append('image', document.querySelector('input[name="image"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-sections">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;The name field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;PERFUMED SHAMPOO&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/sections&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/sections?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/sections?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-sections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-sections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-sections"></code></pre>
</span>
<span id="execution-error-POSTapi-sections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-sections"></code></pre>
</span>
<form id="form-POSTapi-sections" data-method="POST"
      data-path="api/sections"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"multipart\/form-data","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-sections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-sections"
                    onclick="tryItOut('POSTapi-sections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-sections"
                    onclick="cancelTryOut('POSTapi-sections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-sections" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/sections</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-sections" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-sections"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-sections"
               value="Tablet"
               data-component="body" hidden>
    <br>
<p>The name of section.</p>
        </p>
                <p>
            <b><code>image</code></b>&nbsp;&nbsp;<small>file</small>  &nbsp;
                <input type="file"
               name="image"
               data-endpoint="POSTapi-sections"
               value=""
               data-component="body" hidden>
    <br>
<p>The image to be used as display photo.</p>
        </p>
        </form>

            <h2 id="sections-PUTapi-sections--id-">Update Section</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and update an existing Section based on the value of request.
If the validation is successful, the section will be updated and return a 200 OK response.
Otherwise will return the validation message along with 422 Unprocessable Content response.</p>

<span id="example-requests-PUTapi-sections--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/sections/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "name=Section" \
    --form "image=@C:\Users\User\AppData\Local\Temp\phpFD03.tmp" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/sections/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('name', 'Section');
body.append('image', document.querySelector('input[name="image"]').files[0]);

fetch(url, {
    method: "PUT",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-sections--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The section doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;The name field is required.&quot;
    ],
    &quot;image&quot;: [
        &quot;The image field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The section has been updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-sections--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-sections--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-sections--id-"></code></pre>
</span>
<span id="execution-error-PUTapi-sections--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-sections--id-"></code></pre>
</span>
<form id="form-PUTapi-sections--id-" data-method="PUT"
      data-path="api/sections/{id}"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"multipart\/form-data","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-sections--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-sections--id-"
                    onclick="tryItOut('PUTapi-sections--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-sections--id-"
                    onclick="cancelTryOut('PUTapi-sections--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-sections--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/sections/{id}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-sections--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-sections--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="PUTapi-sections--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Section ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="PUTapi-sections--id-"
               value="Section"
               data-component="body" hidden>
    <br>
<p>The name of section.</p>
        </p>
                <p>
            <b><code>image</code></b>&nbsp;&nbsp;<small>file</small>  &nbsp;
                <input type="file"
               name="image"
               data-endpoint="PUTapi-sections--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The image to be used as display photo.</p>
        </p>
        </form>

            <h2 id="sections-DELETEapi-sections--id-">Delete Section</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to delete a section based on ID.
If the section exists, it will delete the section and return 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-DELETEapi-sections--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/sections/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/sections/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-sections--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The section doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;success&quot;,
    &quot;message&quot;: &quot;The section has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-sections--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-sections--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-sections--id-"></code></pre>
</span>
<span id="execution-error-DELETEapi-sections--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-sections--id-"></code></pre>
</span>
<form id="form-DELETEapi-sections--id-" data-method="DELETE"
      data-path="api/sections/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-sections--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-sections--id-"
                    onclick="tryItOut('DELETEapi-sections--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-sections--id-"
                    onclick="cancelTryOut('DELETEapi-sections--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-sections--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/sections/{id}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-sections--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-sections--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="DELETEapi-sections--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Section ID</p>
            </p>
                    </form>

        <h1 id="request-withdrawals">Request Withdrawals</h1>

    <p>API routes to manage the inventory request withdrawal.</p>

            <h2 id="request-withdrawals-GETapi-inventory-withdrawals">Request Withdrawal List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of request withdrawal from the database.</p>

<span id="example-requests-GETapi-inventory-withdrawals">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventory-withdrawals" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventory-withdrawals">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json"></code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventory-withdrawals" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventory-withdrawals"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventory-withdrawals"></code></pre>
</span>
<span id="execution-error-GETapi-inventory-withdrawals" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventory-withdrawals"></code></pre>
</span>
<form id="form-GETapi-inventory-withdrawals" data-method="GET"
      data-path="api/inventory-withdrawals"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventory-withdrawals', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventory-withdrawals"
                    onclick="tryItOut('GETapi-inventory-withdrawals');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventory-withdrawals"
                    onclick="cancelTryOut('GETapi-inventory-withdrawals');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventory-withdrawals" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventory-withdrawals</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventory-withdrawals" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventory-withdrawals"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-inventory-withdrawals"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the request withdrawal by description.</p>
            </p>
                    <p>
                <b><code>employee</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="employee"
               data-endpoint="GETapi-inventory-withdrawals"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the request withdrawal made by specific employee.</p>
            </p>
                    <p>
                <b><code>filter</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="filter"
               data-endpoint="GETapi-inventory-withdrawals"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the request withdrawal by their submission status.</p>
            </p>
                    <p>
                <b><code>sortBy</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="sortBy"
               data-endpoint="GETapi-inventory-withdrawals"
               value=""
               data-component="query" hidden>
    <br>
<p>Sort the request withdrawal by date creation and alphabetical order.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-inventory-withdrawals"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="request-withdrawals-GETapi-inventory-withdrawals-employees">Employees With Request Withdrawal</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-inventory-withdrawals-employees">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventory-withdrawals/employees" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals/employees"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventory-withdrawals-employees">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json"></code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventory-withdrawals-employees" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventory-withdrawals-employees"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventory-withdrawals-employees"></code></pre>
</span>
<span id="execution-error-GETapi-inventory-withdrawals-employees" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventory-withdrawals-employees"></code></pre>
</span>
<form id="form-GETapi-inventory-withdrawals-employees" data-method="GET"
      data-path="api/inventory-withdrawals/employees"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventory-withdrawals-employees', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventory-withdrawals-employees"
                    onclick="tryItOut('GETapi-inventory-withdrawals-employees');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventory-withdrawals-employees"
                    onclick="cancelTryOut('GETapi-inventory-withdrawals-employees');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventory-withdrawals-employees" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventory-withdrawals/employees</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventory-withdrawals-employees" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventory-withdrawals-employees"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-inventory-withdrawals-employees"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the employee by first_name, middle_name or last_name.</p>
            </p>
                </form>

            <h2 id="request-withdrawals-GETapi-inventory-withdrawals--inventoryWithdrawal-">Show Request Withdrawal</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a Request Withdrawal by ID.
If the request withdrawal exists, the response will return the fetched request withdrawal with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-inventory-withdrawals--inventoryWithdrawal-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventory-withdrawals/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventory-withdrawals--inventoryWithdrawal-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The request withdrawal doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json"></code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventory-withdrawals--inventoryWithdrawal-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventory-withdrawals--inventoryWithdrawal-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventory-withdrawals--inventoryWithdrawal-"></code></pre>
</span>
<span id="execution-error-GETapi-inventory-withdrawals--inventoryWithdrawal-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventory-withdrawals--inventoryWithdrawal-"></code></pre>
</span>
<form id="form-GETapi-inventory-withdrawals--inventoryWithdrawal-" data-method="GET"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventory-withdrawals--inventoryWithdrawal-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventory-withdrawals--inventoryWithdrawal-"
                    onclick="tryItOut('GETapi-inventory-withdrawals--inventoryWithdrawal-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventory-withdrawals--inventoryWithdrawal-"
                    onclick="cancelTryOut('GETapi-inventory-withdrawals--inventoryWithdrawal-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventory-withdrawals--inventoryWithdrawal-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventory-withdrawals--inventoryWithdrawal-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal-"
               value=""
               data-component="url" hidden>
    <br>
<p>Inventory Withdrawal ID</p>
            </p>
                    </form>

            <h2 id="request-withdrawals-POSTapi-inventory-withdrawals">Create Request Withdrawal</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create an request withdrawal based on the value from the request.</p>
<p>If the values are valid, the request withdrawal will be created and returns a 201 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-POSTapi-inventory-withdrawals">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/inventory-withdrawals" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_id\": null,
    \"description\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_id": null,
    "description": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-inventory-withdrawals">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;Select an employee.&quot;
    ],
    &quot;description&quot;: [
        &quot;Provide a description.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The request withdrawal was created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-inventory-withdrawals" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-inventory-withdrawals"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-inventory-withdrawals"></code></pre>
</span>
<span id="execution-error-POSTapi-inventory-withdrawals" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-inventory-withdrawals"></code></pre>
</span>
<form id="form-POSTapi-inventory-withdrawals" data-method="POST"
      data-path="api/inventory-withdrawals"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-inventory-withdrawals', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-inventory-withdrawals"
                    onclick="tryItOut('POSTapi-inventory-withdrawals');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-inventory-withdrawals"
                    onclick="cancelTryOut('POSTapi-inventory-withdrawals');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-inventory-withdrawals" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/inventory-withdrawals</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-inventory-withdrawals" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-inventory-withdrawals"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>employee_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="employee_id"
               data-endpoint="POSTapi-inventory-withdrawals"
               value=""
               data-component="body" hidden>
    <br>
<p>The employee id you want to set as the employee for request withdrawal.</p>
        </p>
                <p>
            <b><code>description</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="description"
               data-endpoint="POSTapi-inventory-withdrawals"
               value=""
               data-component="body" hidden>
    <br>
<p>The description of request withdrawal.</p>
        </p>
        </form>

            <h2 id="request-withdrawals-PUTapi-inventory-withdrawals--inventoryWithdrawal-">Update Request Withdrawal</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and update an request withdrawal based on the value from the request.</p>
<p>If the values are valid, the request withdrawal will be updated and returns a 200 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-PUTapi-inventory-withdrawals--inventoryWithdrawal-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/inventory-withdrawals/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_id\": null,
    \"description\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_id": null,
    "description": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-inventory-withdrawals--inventoryWithdrawal-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;Select an employee.&quot;
    ],
    &quot;description&quot;: [
        &quot;Provide a description.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The request withdrawal was created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-inventory-withdrawals--inventoryWithdrawal-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-inventory-withdrawals--inventoryWithdrawal-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-inventory-withdrawals--inventoryWithdrawal-"></code></pre>
</span>
<span id="execution-error-PUTapi-inventory-withdrawals--inventoryWithdrawal-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-inventory-withdrawals--inventoryWithdrawal-"></code></pre>
</span>
<form id="form-PUTapi-inventory-withdrawals--inventoryWithdrawal-" data-method="PUT"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-inventory-withdrawals--inventoryWithdrawal-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-inventory-withdrawals--inventoryWithdrawal-"
                    onclick="tryItOut('PUTapi-inventory-withdrawals--inventoryWithdrawal-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-inventory-withdrawals--inventoryWithdrawal-"
                    onclick="cancelTryOut('PUTapi-inventory-withdrawals--inventoryWithdrawal-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-inventory-withdrawals--inventoryWithdrawal-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-inventory-withdrawals--inventoryWithdrawal-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal-"
               value=""
               data-component="url" hidden>
    <br>
<p>Inventory Withdrawal ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>employee_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="employee_id"
               data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal-"
               value=""
               data-component="body" hidden>
    <br>
<p>The employee id you want to set as the employee for request withdrawal.</p>
        </p>
                <p>
            <b><code>description</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="description"
               data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal-"
               value=""
               data-component="body" hidden>
    <br>
<p>The description of request withdrawal.</p>
        </p>
        </form>

            <h2 id="request-withdrawals-DELETEapi-inventory-withdrawals--inventoryWithdrawal-">Delete Request Withdrawal</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to delete a request withdrawal based on ID.
If the request withdrawal exists, it will delete the request withdrawal and return 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-DELETEapi-inventory-withdrawals--inventoryWithdrawal-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/inventory-withdrawals/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-inventory-withdrawals--inventoryWithdrawal-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The request withdrawal doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Cannot delete request withdrawal because it has inventories.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The request withdrawal has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-inventory-withdrawals--inventoryWithdrawal-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-inventory-withdrawals--inventoryWithdrawal-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-inventory-withdrawals--inventoryWithdrawal-"></code></pre>
</span>
<span id="execution-error-DELETEapi-inventory-withdrawals--inventoryWithdrawal-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-inventory-withdrawals--inventoryWithdrawal-"></code></pre>
</span>
<form id="form-DELETEapi-inventory-withdrawals--inventoryWithdrawal-" data-method="DELETE"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-inventory-withdrawals--inventoryWithdrawal-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-inventory-withdrawals--inventoryWithdrawal-"
                    onclick="tryItOut('DELETEapi-inventory-withdrawals--inventoryWithdrawal-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-inventory-withdrawals--inventoryWithdrawal-"
                    onclick="cancelTryOut('DELETEapi-inventory-withdrawals--inventoryWithdrawal-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-inventory-withdrawals--inventoryWithdrawal-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-inventory-withdrawals--inventoryWithdrawal-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-inventory-withdrawals--inventoryWithdrawal-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="DELETEapi-inventory-withdrawals--inventoryWithdrawal-"
               value=""
               data-component="url" hidden>
    <br>
<p>Inventory Withdrawal ID</p>
            </p>
                    </form>

        <h1 id="request-withdrawal-items">Request Withdrawal Items</h1>

    <p>API routes to manage the inventory request withdrawal item.</p>

            <h2 id="request-withdrawal-items-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">Request Withdrawal Item List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of request withdrawal items of request withdrawal from the database.</p>

<span id="example-requests-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json"></code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"></code></pre>
</span>
<span id="execution-error-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"></code></pre>
</span>
<form id="form-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" data-method="GET"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
                    onclick="tryItOut('GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
                    onclick="cancelTryOut('GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="url" hidden>
    <br>
<p>Inventory Withdrawal ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the request withdrawal by description.</p>
            </p>
                    <p>
                <b><code>employee</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="employee"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the request withdrawal made by specific employee.</p>
            </p>
                    <p>
                <b><code>filter</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="filter"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the request withdrawal by their submission status.</p>
            </p>
                    <p>
                <b><code>sortBy</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="sortBy"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Sort the request withdrawal by date creation and alphabetical order.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="request-withdrawal-items-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">Show Request Withdrawal Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieve the request withdrawal item from the records.</p>

<span id="example-requests-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;id&quot;: 143,
    &quot;item&quot;: {
        &quot;id&quot;: 329,
        &quot;name&quot;: &quot;BITESIZE COOKIES &amp; CREAM 80G 1 x 24 x 20&quot;
    },
    &quot;quantity&quot;: 5,
    &quot;cost&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></code></pre>
</span>
<span id="execution-error-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></code></pre>
</span>
<form id="form-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" data-method="GET"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                    onclick="tryItOut('GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                    onclick="cancelTryOut('GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>inventoryWithdrawalItem</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawalItem"
               data-endpoint="GETapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="url" hidden>
    <br>

            </p>
                    </form>

            <h2 id="request-withdrawal-items-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">Create Request Withdrawal Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a inventory withdrawal item.</p>

<span id="example-requests-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_id\": null,
    \"quantity\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_id": null,
    "quantity": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The request withdrawal item has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"></code></pre>
</span>
<span id="execution-error-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"></code></pre>
</span>
<form id="form-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" data-method="POST"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
                    onclick="tryItOut('POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
                    onclick="cancelTryOut('POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="url" hidden>
    <br>
<p>Inventory Withdrawal ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_id"
               data-endpoint="POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="body" hidden>
    <br>
<p>Item ID</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>number</small>  &nbsp;
                <input type="number"
               name="quantity"
               data-endpoint="POSTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity</p>
        </p>
        </form>

            <h2 id="request-withdrawal-items-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">Update Request Withdrawal Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and update the request withdrawal item.</p>

<span id="example-requests-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_id\": null,
    \"quantity\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_id": null,
    "quantity": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The request withdrawal item has been updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></code></pre>
</span>
<span id="execution-error-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></code></pre>
</span>
<form id="form-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" data-method="PUT"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                    onclick="tryItOut('PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                    onclick="cancelTryOut('PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>inventoryWithdrawalItem</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawalItem"
               data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="url" hidden>
    <br>

            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_id"
               data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="body" hidden>
    <br>
<p>Item ID</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>number</small>  &nbsp;
                <input type="number"
               name="quantity"
               data-endpoint="PUTapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity</p>
        </p>
        </form>

            <h2 id="request-withdrawal-items-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">Delete Request Withdrawal Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete the request withdrawal item from the records.</p>

<span id="example-requests-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-withdrawals//inventory-withdrawal-items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The request withdrawal item has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></code></pre>
</span>
<span id="execution-error-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"></code></pre>
</span>
<form id="form-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" data-method="DELETE"
      data-path="api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                    onclick="tryItOut('DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                    onclick="cancelTryOut('DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>inventoryWithdrawal</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawal"
               data-endpoint="DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>inventoryWithdrawalItem</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="inventoryWithdrawalItem"
               data-endpoint="DELETEapi-inventory-withdrawals--inventoryWithdrawal--inventory-withdrawal-items--inventoryWithdrawalItem-"
               value=""
               data-component="url" hidden>
    <br>

            </p>
                    </form>

        <h1 id="purchase-order-items">Purchase Order Items</h1>

    <p>API routes to manage the Purchase Order item.</p>

            <h2 id="purchase-order-items-GETapi-purchase-orders--purchaseOrder--purchase-order-items">Purchase Order Item List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of Purchase Order items of request Purchase Order from the database.</p>

<span id="example-requests-GETapi-purchase-orders--purchaseOrder--purchase-order-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/purchase-orders/iure/purchase-order-items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/purchase-orders/iure/purchase-order-items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-purchase-orders--purchaseOrder--purchase-order-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json"></code>
 </pre>
    </span>
<span id="execution-results-GETapi-purchase-orders--purchaseOrder--purchase-order-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-purchase-orders--purchaseOrder--purchase-order-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-purchase-orders--purchaseOrder--purchase-order-items"></code></pre>
</span>
<span id="execution-error-GETapi-purchase-orders--purchaseOrder--purchase-order-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-purchase-orders--purchaseOrder--purchase-order-items"></code></pre>
</span>
<form id="form-GETapi-purchase-orders--purchaseOrder--purchase-order-items" data-method="GET"
      data-path="api/purchase-orders/{purchaseOrder}/purchase-order-items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-purchase-orders--purchaseOrder--purchase-order-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-purchase-orders--purchaseOrder--purchase-order-items"
                    onclick="tryItOut('GETapi-purchase-orders--purchaseOrder--purchase-order-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-purchase-orders--purchaseOrder--purchase-order-items"
                    onclick="cancelTryOut('GETapi-purchase-orders--purchaseOrder--purchase-order-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-purchase-orders--purchaseOrder--purchase-order-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/purchase-orders/{purchaseOrder}/purchase-order-items</code></b>
        </p>
                <p>
            <label id="auth-GETapi-purchase-orders--purchaseOrder--purchase-order-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-purchase-orders--purchaseOrder--purchase-order-items"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>purchaseOrder</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="purchaseOrder"
               data-endpoint="GETapi-purchase-orders--purchaseOrder--purchase-order-items"
               value="iure"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>Purchase</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="Purchase"
               data-endpoint="GETapi-purchase-orders--purchaseOrder--purchase-order-items"
               value=""
               data-component="url" hidden>
    <br>
<p>Order int required Purchase Order ID</p>
            </p>
                    </form>

        <h1 id="purchase-order">Purchase Order</h1>

    <p>API routes to manage the Purchase Order.</p>

            <h2 id="purchase-order-GETapi-purchase-orders--purchaseOrder-">Show Purchase Order</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a Purchase Order by ID.
If the Purchase Order exists, the response will return the fetched Purchase Order with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-purchase-orders--purchaseOrder-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/purchase-orders/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/purchase-orders/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-purchase-orders--purchaseOrder-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The Purchase Order doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json"></code>
 </pre>
    </span>
<span id="execution-results-GETapi-purchase-orders--purchaseOrder-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-purchase-orders--purchaseOrder-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-purchase-orders--purchaseOrder-"></code></pre>
</span>
<span id="execution-error-GETapi-purchase-orders--purchaseOrder-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-purchase-orders--purchaseOrder-"></code></pre>
</span>
<form id="form-GETapi-purchase-orders--purchaseOrder-" data-method="GET"
      data-path="api/purchase-orders/{purchaseOrder}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-purchase-orders--purchaseOrder-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-purchase-orders--purchaseOrder-"
                    onclick="tryItOut('GETapi-purchase-orders--purchaseOrder-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-purchase-orders--purchaseOrder-"
                    onclick="cancelTryOut('GETapi-purchase-orders--purchaseOrder-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-purchase-orders--purchaseOrder-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/purchase-orders/{purchaseOrder}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-purchase-orders--purchaseOrder-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-purchase-orders--purchaseOrder-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>purchaseOrder</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="purchaseOrder"
               data-endpoint="GETapi-purchase-orders--purchaseOrder-"
               value=""
               data-component="url" hidden>
    <br>
<p>Purchase Order ID</p>
            </p>
                    </form>

        <h1 id="not-served-items">Not Served Items</h1>

    <p>API routes to manage the not served items.</p>

            <h2 id="not-served-items-GETapi-not-served-items">Not Served Item List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Check if can get the list of Not Served Item along with the additional information about the list and return a 200 OK response.</p>
<p>Otherwise, the request will fail if you are unauthenticated and return a 401 Unauthenticated response.</p>

<span id="example-requests-GETapi-not-served-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/not-served-items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/not-served-items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-not-served-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;item&quot;: &quot;keratin&quot;,
                &quot;not_served_at&quot;: &quot;2022-06-10&quot;,
                &quot;user&quot;: &quot;Ailah&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/not-served-items&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/not-served-items?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/not-served-items?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-not-served-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-not-served-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-not-served-items"></code></pre>
</span>
<span id="execution-error-GETapi-not-served-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-not-served-items"></code></pre>
</span>
<form id="form-GETapi-not-served-items" data-method="GET"
      data-path="api/not-served-items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-not-served-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-not-served-items"
                    onclick="tryItOut('GETapi-not-served-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-not-served-items"
                    onclick="cancelTryOut('GETapi-not-served-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-not-served-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/not-served-items</code></b>
        </p>
                <p>
            <label id="auth-GETapi-not-served-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-not-served-items"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-not-served-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the items by name.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-not-served-items"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

        <h1 id="modifiers">Modifiers</h1>

    <p>The APIs for creating, updating and removing item modifiers.</p>

            <h2 id="modifiers-GETapi-modifiers">Modifier List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the modifiers.</p>

<span id="example-requests-GETapi-modifiers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/modifiers" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-modifiers">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Burger Add ons&quot;
            },
            {
                &quot;id&quot;: 4,
                &quot;name&quot;: &quot;Modal Modifier&quot;
            },
            {
                &quot;id&quot;: 5,
                &quot;name&quot;: &quot;Rooms&quot;
            },
            {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Vegies&quot;
            },
            {
                &quot;id&quot;: 3,
                &quot;name&quot;: &quot;Vehicle Rent&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 5,
        &quot;from&quot;: 1,
        &quot;to&quot;: 5,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;https://business.sprintydigital.com/api/modifiers&quot;,
        &quot;first_page_url&quot;: &quot;https://business.sprintydigital.com/api/modifiers?page=1&quot;,
        &quot;last_page_url&quot;: &quot;https://business.sprintydigital.com/api/modifiers?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-modifiers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-modifiers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-modifiers"></code></pre>
</span>
<span id="execution-error-GETapi-modifiers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-modifiers"></code></pre>
</span>
<form id="form-GETapi-modifiers" data-method="GET"
      data-path="api/modifiers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-modifiers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-modifiers"
                    onclick="tryItOut('GETapi-modifiers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-modifiers"
                    onclick="cancelTryOut('GETapi-modifiers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-modifiers" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/modifiers</code></b>
        </p>
                <p>
            <label id="auth-GETapi-modifiers" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-modifiers"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-modifiers"
               value=""
               data-component="query" hidden>
    <br>
<p>optional Filter the modifiers by name.</p>
            </p>
                </form>

            <h2 id="modifiers-GETapi-modifiers--id-">Show Modifier</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch the modifier.
If the modifier exist, return the modifier and return a 200 OK response.</p>

<span id="example-requests-GETapi-modifiers--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/modifiers/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-modifiers--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 2,
        &quot;name&quot;: &quot;Dicey&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-modifiers--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-modifiers--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-modifiers--id-"></code></pre>
</span>
<span id="execution-error-GETapi-modifiers--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-modifiers--id-"></code></pre>
</span>
<form id="form-GETapi-modifiers--id-" data-method="GET"
      data-path="api/modifiers/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-modifiers--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-modifiers--id-"
                    onclick="tryItOut('GETapi-modifiers--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-modifiers--id-"
                    onclick="cancelTryOut('GETapi-modifiers--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-modifiers--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/modifiers/{id}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-modifiers--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-modifiers--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="GETapi-modifiers--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier ID</p>
            </p>
                    </form>

            <h2 id="modifiers-POSTapi-modifiers">Create Modifier</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a modifier based on request values.
If the values are valid, create the modifier and return a 201 Created response.
If not, return a 422 Unprocessable Content response.</p>

<span id="example-requests-POSTapi-modifiers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/modifiers" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-modifiers">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: &quot;Provide a name.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier has been created.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;Modifier One&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-modifiers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-modifiers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-modifiers"></code></pre>
</span>
<span id="execution-error-POSTapi-modifiers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-modifiers"></code></pre>
</span>
<form id="form-POSTapi-modifiers" data-method="POST"
      data-path="api/modifiers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-modifiers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-modifiers"
                    onclick="tryItOut('POSTapi-modifiers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-modifiers"
                    onclick="cancelTryOut('POSTapi-modifiers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-modifiers" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/modifiers</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-modifiers" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-modifiers"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-modifiers"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be unique in the records.</p>
        </p>
        </form>

            <h2 id="modifiers-PUTapi-modifiers--id-">Update Modifier</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch, validate and update an existing modifier.
If the values are validated, update the modifier and return a 200 response.
If the modifier doesn't exist, return a 404 response.
If the values are not valid, return a 422 response.</p>

<span id="example-requests-PUTapi-modifiers--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/modifiers/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-modifiers--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: &quot;Provide a name.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier has been updated.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;Updated Modifier&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-modifiers--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-modifiers--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-modifiers--id-"></code></pre>
</span>
<span id="execution-error-PUTapi-modifiers--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-modifiers--id-"></code></pre>
</span>
<form id="form-PUTapi-modifiers--id-" data-method="PUT"
      data-path="api/modifiers/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-modifiers--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-modifiers--id-"
                    onclick="tryItOut('PUTapi-modifiers--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-modifiers--id-"
                    onclick="cancelTryOut('PUTapi-modifiers--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-modifiers--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/modifiers/{id}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-modifiers--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-modifiers--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="PUTapi-modifiers--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="PUTapi-modifiers--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be unique in the records.</p>
        </p>
        </form>

            <h2 id="modifiers-DELETEapi-modifiers--id-">Remove Modifier</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a modifier and remove it.
If the modifier exist, proceed to remove the modifier and return a 200 OK response.</p>

<span id="example-requests-DELETEapi-modifiers--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/modifiers/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-modifiers--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-modifiers--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-modifiers--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-modifiers--id-"></code></pre>
</span>
<span id="execution-error-DELETEapi-modifiers--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-modifiers--id-"></code></pre>
</span>
<form id="form-DELETEapi-modifiers--id-" data-method="DELETE"
      data-path="api/modifiers/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-modifiers--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-modifiers--id-"
                    onclick="tryItOut('DELETEapi-modifiers--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-modifiers--id-"
                    onclick="cancelTryOut('DELETEapi-modifiers--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-modifiers--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/modifiers/{id}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-modifiers--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-modifiers--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="DELETEapi-modifiers--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier ID</p>
            </p>
                    </form>

        <h1 id="modifier-items">Modifier Items</h1>

    <p>The API routes for creating, updating, retrieving and removing a Modifier Item.</p>

            <h2 id="modifier-items-GETapi-modifiers--modifier--modifier-items">Modifier Modifier Items</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the modifier items of specified modifier.
If Modifier exists, it will fetch the modifier items and return a 200 OK response.
If not, return a 404 Not Found response.</p>

<span id="example-requests-GETapi-modifiers--modifier--modifier-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/modifiers//modifier-items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers//modifier-items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-modifiers--modifier--modifier-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 8,
            &quot;item&quot;: {
                &quot;id&quot;: 15,
                &quot;name&quot;: &quot;Crema de Fruta&quot;
            },
            &quot;quantity&quot;: &quot;13.000&quot;,
            &quot;price&quot;: &quot;150.00&quot;
        },
        {
            &quot;id&quot;: 9,
            &quot;item&quot;: null,
            &quot;quantity&quot;: &quot;1.000&quot;,
            &quot;price&quot;: &quot;50.00&quot;
        }
    ],
    &quot;current_page&quot;: 1,
    &quot;total&quot;: 2,
    &quot;from&quot;: 1,
    &quot;to&quot;: 2,
    &quot;per_page&quot;: 15,
    &quot;last_page&quot;: 1,
    &quot;path&quot;: &quot;http://127.0.0.1:8000/api/modifiers/8/modifier-items&quot;,
    &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/modifiers/8/modifier-items?page=1&quot;,
    &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/modifiers/8/modifier-items?page=1&quot;,
    &quot;next_page_url&quot;: null,
    &quot;prev_page_url&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-modifiers--modifier--modifier-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-modifiers--modifier--modifier-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-modifiers--modifier--modifier-items"></code></pre>
</span>
<span id="execution-error-GETapi-modifiers--modifier--modifier-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-modifiers--modifier--modifier-items"></code></pre>
</span>
<form id="form-GETapi-modifiers--modifier--modifier-items" data-method="GET"
      data-path="api/modifiers/{modifier}/modifier-items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-modifiers--modifier--modifier-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-modifiers--modifier--modifier-items"
                    onclick="tryItOut('GETapi-modifiers--modifier--modifier-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-modifiers--modifier--modifier-items"
                    onclick="cancelTryOut('GETapi-modifiers--modifier--modifier-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-modifiers--modifier--modifier-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/modifiers/{modifier}/modifier-items</code></b>
        </p>
                <p>
            <label id="auth-GETapi-modifiers--modifier--modifier-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-modifiers--modifier--modifier-items"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>modifier</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifier"
               data-endpoint="GETapi-modifiers--modifier--modifier-items"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-modifiers--modifier--modifier-items"
               value=""
               data-component="query" hidden>
    <br>
<p>optional Filter the modifier items of modifier by item name.</p>
            </p>
                </form>

            <h2 id="modifier-items-GETapi-modifiers--modfiier--modifier-items--modifierItem-">Show Modifier Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch an modifier item by ID.
If the modifier item exists, the response will return the fetched modifier item with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-modifiers--modfiier--modifier-items--modifierItem-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/modifiers/13/modifier-items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers/13/modifier-items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-modifiers--modfiier--modifier-items--modifierItem-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;id&quot;: 8,
    &quot;item&quot;: {
        &quot;id&quot;: 15,
        &quot;name&quot;: &quot;Crema de Fruta&quot;
    },
    &quot;quantity&quot;: &quot;13.000&quot;,
    &quot;price&quot;: &quot;150.00&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-modifiers--modfiier--modifier-items--modifierItem-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-modifiers--modfiier--modifier-items--modifierItem-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-modifiers--modfiier--modifier-items--modifierItem-"></code></pre>
</span>
<span id="execution-error-GETapi-modifiers--modfiier--modifier-items--modifierItem-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-modifiers--modfiier--modifier-items--modifierItem-"></code></pre>
</span>
<form id="form-GETapi-modifiers--modfiier--modifier-items--modifierItem-" data-method="GET"
      data-path="api/modifiers/{modfiier}/modifier-items/{modifierItem}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-modifiers--modfiier--modifier-items--modifierItem-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-modifiers--modfiier--modifier-items--modifierItem-"
                    onclick="tryItOut('GETapi-modifiers--modfiier--modifier-items--modifierItem-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-modifiers--modfiier--modifier-items--modifierItem-"
                    onclick="cancelTryOut('GETapi-modifiers--modfiier--modifier-items--modifierItem-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-modifiers--modfiier--modifier-items--modifierItem-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/modifiers/{modfiier}/modifier-items/{modifierItem}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-modifiers--modfiier--modifier-items--modifierItem-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-modifiers--modfiier--modifier-items--modifierItem-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>modfiier</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modfiier"
               data-endpoint="GETapi-modifiers--modfiier--modifier-items--modifierItem-"
               value="13"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>modifierItem</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifierItem"
               data-endpoint="GETapi-modifiers--modfiier--modifier-items--modifierItem-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier Item ID</p>
            </p>
                    <p>
                <b><code>modifier</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifier"
               data-endpoint="GETapi-modifiers--modfiier--modifier-items--modifierItem-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier ID</p>
            </p>
                    </form>

            <h2 id="modifier-items-POSTapi-modifiers--modifier--modifier-items">Create Modifier Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a Modifier Item using the request values.
If the values are valid, the Modifier Item will be created and returns a 201 Created response.</p>

<span id="example-requests-POSTapi-modifiers--modifier--modifier-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/modifiers//modifier-items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_id\": null,
    \"quantity\": null,
    \"price\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers//modifier-items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_id": null,
    "quantity": null,
    "price": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-modifiers--modifier--modifier-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ],
    &quot;price&quot;: [
        &quot;Provide a price.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier item has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-modifiers--modifier--modifier-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-modifiers--modifier--modifier-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-modifiers--modifier--modifier-items"></code></pre>
</span>
<span id="execution-error-POSTapi-modifiers--modifier--modifier-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-modifiers--modifier--modifier-items"></code></pre>
</span>
<form id="form-POSTapi-modifiers--modifier--modifier-items" data-method="POST"
      data-path="api/modifiers/{modifier}/modifier-items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-modifiers--modifier--modifier-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-modifiers--modifier--modifier-items"
                    onclick="tryItOut('POSTapi-modifiers--modifier--modifier-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-modifiers--modifier--modifier-items"
                    onclick="cancelTryOut('POSTapi-modifiers--modifier--modifier-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-modifiers--modifier--modifier-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/modifiers/{modifier}/modifier-items</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-modifiers--modifier--modifier-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-modifiers--modifier--modifier-items"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>modifier</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifier"
               data-endpoint="POSTapi-modifiers--modifier--modifier-items"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_id"
               data-endpoint="POSTapi-modifiers--modifier--modifier-items"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item.</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="quantity"
               data-endpoint="POSTapi-modifiers--modifier--modifier-items"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity of item.</p>
        </p>
                <p>
            <b><code>price</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="price"
               data-endpoint="POSTapi-modifiers--modifier--modifier-items"
               value=""
               data-component="body" hidden>
    <br>
<p>Price of modifier item.</p>
        </p>
        </form>

            <h2 id="modifier-items-PUTapi-modifiers--modifier--modifier-items--modifierItem-">Update Modifier Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and update a Modifier Item using the request values.
If the values are valid, the Modifier Item will be updated and returns a 200 OK response.</p>

<span id="example-requests-PUTapi-modifiers--modifier--modifier-items--modifierItem-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/modifiers//modifier-items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_id\": null,
    \"quantity\": null,
    \"price\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers//modifier-items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_id": null,
    "quantity": null,
    "price": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-modifiers--modifier--modifier-items--modifierItem-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ],
    &quot;price&quot;: [
        &quot;Provide a price.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier item has been updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-modifiers--modifier--modifier-items--modifierItem-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-modifiers--modifier--modifier-items--modifierItem-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-modifiers--modifier--modifier-items--modifierItem-"></code></pre>
</span>
<span id="execution-error-PUTapi-modifiers--modifier--modifier-items--modifierItem-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-modifiers--modifier--modifier-items--modifierItem-"></code></pre>
</span>
<form id="form-PUTapi-modifiers--modifier--modifier-items--modifierItem-" data-method="PUT"
      data-path="api/modifiers/{modifier}/modifier-items/{modifierItem}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-modifiers--modifier--modifier-items--modifierItem-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-modifiers--modifier--modifier-items--modifierItem-"
                    onclick="tryItOut('PUTapi-modifiers--modifier--modifier-items--modifierItem-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-modifiers--modifier--modifier-items--modifierItem-"
                    onclick="cancelTryOut('PUTapi-modifiers--modifier--modifier-items--modifierItem-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-modifiers--modifier--modifier-items--modifierItem-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/modifiers/{modifier}/modifier-items/{modifierItem}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-modifiers--modifier--modifier-items--modifierItem-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-modifiers--modifier--modifier-items--modifierItem-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>modifier</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifier"
               data-endpoint="PUTapi-modifiers--modifier--modifier-items--modifierItem-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier ID</p>
            </p>
                    <p>
                <b><code>modifierItem</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifierItem"
               data-endpoint="PUTapi-modifiers--modifier--modifier-items--modifierItem-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier Item ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_id"
               data-endpoint="PUTapi-modifiers--modifier--modifier-items--modifierItem-"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item.</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="quantity"
               data-endpoint="PUTapi-modifiers--modifier--modifier-items--modifierItem-"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity of item.</p>
        </p>
                <p>
            <b><code>price</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="price"
               data-endpoint="PUTapi-modifiers--modifier--modifier-items--modifierItem-"
               value=""
               data-component="body" hidden>
    <br>
<p>Price of modifier item.</p>
        </p>
        </form>

            <h2 id="modifier-items-DELETEapi-modifiers--modifier--modifier-items--modifierItem-">Delete Modifier Item</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to delete an modifier item based on ID.
If the modifier item exists, it will delete the modifier item and return 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-DELETEapi-modifiers--modifier--modifier-items--modifierItem-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/modifiers/6/modifier-items/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/modifiers/6/modifier-items/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-modifiers--modifier--modifier-items--modifierItem-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The modifier item has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-modifiers--modifier--modifier-items--modifierItem-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-modifiers--modifier--modifier-items--modifierItem-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-modifiers--modifier--modifier-items--modifierItem-"></code></pre>
</span>
<span id="execution-error-DELETEapi-modifiers--modifier--modifier-items--modifierItem-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-modifiers--modifier--modifier-items--modifierItem-"></code></pre>
</span>
<form id="form-DELETEapi-modifiers--modifier--modifier-items--modifierItem-" data-method="DELETE"
      data-path="api/modifiers/{modifier}/modifier-items/{modifierItem}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-modifiers--modifier--modifier-items--modifierItem-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-modifiers--modifier--modifier-items--modifierItem-"
                    onclick="tryItOut('DELETEapi-modifiers--modifier--modifier-items--modifierItem-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-modifiers--modifier--modifier-items--modifierItem-"
                    onclick="cancelTryOut('DELETEapi-modifiers--modifier--modifier-items--modifierItem-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-modifiers--modifier--modifier-items--modifierItem-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/modifiers/{modifier}/modifier-items/{modifierItem}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-modifiers--modifier--modifier-items--modifierItem-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-modifiers--modifier--modifier-items--modifierItem-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>modifier</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifier"
               data-endpoint="DELETEapi-modifiers--modifier--modifier-items--modifierItem-"
               value="6"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>modifierItem</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="modifierItem"
               data-endpoint="DELETEapi-modifiers--modifier--modifier-items--modifierItem-"
               value=""
               data-component="url" hidden>
    <br>
<p>Modifier Item ID</p>
            </p>
                    </form>

        <h1 id="item-ingredients">Item Ingredients</h1>

    <p>The API routes for creating, updating, retrieving and removing an Item Ingredient.</p>

            <h2 id="item-ingredients-GETapi-item-variants--itemVariant--item-ingredients">Item Variant Ingredients</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the ingredients of specified item variant.
If Item variant exists, it will fetch the item ingredients and return a 200 OK response.
If not, return a 404 Not Found response.</p>

<span id="example-requests-GETapi-item-variants--itemVariant--item-ingredients">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/item-variants//item-ingredients" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/item-variants//item-ingredients"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-item-variants--itemVariant--item-ingredients">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;variant&quot;: {
                    &quot;name&quot;: &quot;Medium Sized&quot;,
                    &quot;acronym&quot;: &quot;M&quot;
                },
                &quot;ingredient&quot;: &quot;Keratin Conditioning Therapy with Argan Oil x 22ml x 432's&quot;,
                &quot;quantity&quot;: &quot;2.0000&quot;,
                &quot;cost&quot;: &quot;4500.00&quot;,
                &quot;unit_of_measurement&quot;: null
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/item-variants/2/item-ingredients&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/item-variants/2/item-ingredients?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/item-variants/2/item-ingredients?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-item-variants--itemVariant--item-ingredients" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-item-variants--itemVariant--item-ingredients"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-item-variants--itemVariant--item-ingredients"></code></pre>
</span>
<span id="execution-error-GETapi-item-variants--itemVariant--item-ingredients" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-item-variants--itemVariant--item-ingredients"></code></pre>
</span>
<form id="form-GETapi-item-variants--itemVariant--item-ingredients" data-method="GET"
      data-path="api/item-variants/{itemVariant}/item-ingredients"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-item-variants--itemVariant--item-ingredients', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-item-variants--itemVariant--item-ingredients"
                    onclick="tryItOut('GETapi-item-variants--itemVariant--item-ingredients');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-item-variants--itemVariant--item-ingredients"
                    onclick="cancelTryOut('GETapi-item-variants--itemVariant--item-ingredients');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-item-variants--itemVariant--item-ingredients" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/item-variants/{itemVariant}/item-ingredients</code></b>
        </p>
                <p>
            <label id="auth-GETapi-item-variants--itemVariant--item-ingredients" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-item-variants--itemVariant--item-ingredients"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>itemVariant</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="itemVariant"
               data-endpoint="GETapi-item-variants--itemVariant--item-ingredients"
               value=""
               data-component="url" hidden>
    <br>
<p>Item Variant ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-item-variants--itemVariant--item-ingredients"
               value=""
               data-component="query" hidden>
    <br>
<p>optional Filter the item ingredients of item variant by name.</p>
            </p>
                </form>

            <h2 id="item-ingredients-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-">Show Item Ingredient</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch an item ingredient by ID.
If the item ingredient exists, the response will return the fetched item ingredient with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/item-variants/laudantium/item-ingredients/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/item-variants/laudantium/item-ingredients/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item ingredient doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 1,
        &quot;variant&quot;: {
            &quot;name&quot;: &quot;Medium Sized&quot;,
            &quot;acronym&quot;: &quot;M&quot;
        },
        &quot;ingredient&quot;: &quot;Keratin Conditioning Therapy with Argan Oil x 22ml x 432's&quot;,
        &quot;quantity&quot;: &quot;2.0000&quot;,
        &quot;cost&quot;: &quot;4500.00&quot;,
        &quot;unit_of_measurement&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></code></pre>
</span>
<span id="execution-error-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></code></pre>
</span>
<form id="form-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-" data-method="GET"
      data-path="api/item-variants/{itemVariant}/item-ingredients/{itemIngredient}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                    onclick="tryItOut('GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                    onclick="cancelTryOut('GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/item-variants/{itemVariant}/item-ingredients/{itemIngredient}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>itemVariant</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="itemVariant"
               data-endpoint="GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value="laudantium"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>itemIngredient</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="itemIngredient"
               data-endpoint="GETapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item Ingredient ID</p>
            </p>
                    </form>

            <h2 id="item-ingredients-GETapi-item-variants--itemVariant--unit-of-measurements">GET api/item-variants/{itemVariant}/unit-of-measurements</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-item-variants--itemVariant--unit-of-measurements">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/item-variants/excepturi/unit-of-measurements" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/item-variants/excepturi/unit-of-measurements"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-item-variants--itemVariant--unit-of-measurements">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary>
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre>
        </details>         <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-item-variants--itemVariant--unit-of-measurements" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-item-variants--itemVariant--unit-of-measurements"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-item-variants--itemVariant--unit-of-measurements"></code></pre>
</span>
<span id="execution-error-GETapi-item-variants--itemVariant--unit-of-measurements" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-item-variants--itemVariant--unit-of-measurements"></code></pre>
</span>
<form id="form-GETapi-item-variants--itemVariant--unit-of-measurements" data-method="GET"
      data-path="api/item-variants/{itemVariant}/unit-of-measurements"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-item-variants--itemVariant--unit-of-measurements', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-item-variants--itemVariant--unit-of-measurements"
                    onclick="tryItOut('GETapi-item-variants--itemVariant--unit-of-measurements');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-item-variants--itemVariant--unit-of-measurements"
                    onclick="cancelTryOut('GETapi-item-variants--itemVariant--unit-of-measurements');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-item-variants--itemVariant--unit-of-measurements" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/item-variants/{itemVariant}/unit-of-measurements</code></b>
        </p>
                <p>
            <label id="auth-GETapi-item-variants--itemVariant--unit-of-measurements" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-item-variants--itemVariant--unit-of-measurements"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>itemVariant</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="itemVariant"
               data-endpoint="GETapi-item-variants--itemVariant--unit-of-measurements"
               value="excepturi"
               data-component="url" hidden>
    <br>

            </p>
                    </form>

            <h2 id="item-ingredients-POSTapi-item-variants--itemVariant--item-ingredients">Create Item Ingredient</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create an Item Ingredient using the request values.
If the values are valid, the Item Ingredient will be created and returns a 201 Created response.</p>

<span id="example-requests-POSTapi-item-variants--itemVariant--item-ingredients">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/item-variants/nam/item-ingredients" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_variant_id\": null,
    \"ingredient_id\": null,
    \"quantity\": null,
    \"cost\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/item-variants/nam/item-ingredients"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_variant_id": null,
    "ingredient_id": null,
    "quantity": null,
    "cost": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-item-variants--itemVariant--item-ingredients">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_variant_id&quot;: [
        &quot;Select an item variant.&quot;
    ],
    &quot;ingredient_id&quot;: [
        &quot;Select an ingredient.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;The quantity field is required.&quot;
    ],
    &quot;cost&quot;: [
        &quot;The cost field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item ingredient has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-item-variants--itemVariant--item-ingredients" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-item-variants--itemVariant--item-ingredients"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-item-variants--itemVariant--item-ingredients"></code></pre>
</span>
<span id="execution-error-POSTapi-item-variants--itemVariant--item-ingredients" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-item-variants--itemVariant--item-ingredients"></code></pre>
</span>
<form id="form-POSTapi-item-variants--itemVariant--item-ingredients" data-method="POST"
      data-path="api/item-variants/{itemVariant}/item-ingredients"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-item-variants--itemVariant--item-ingredients', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-item-variants--itemVariant--item-ingredients"
                    onclick="tryItOut('POSTapi-item-variants--itemVariant--item-ingredients');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-item-variants--itemVariant--item-ingredients"
                    onclick="cancelTryOut('POSTapi-item-variants--itemVariant--item-ingredients');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-item-variants--itemVariant--item-ingredients" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/item-variants/{itemVariant}/item-ingredients</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-item-variants--itemVariant--item-ingredients" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-item-variants--itemVariant--item-ingredients"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>itemVariant</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="itemVariant"
               data-endpoint="POSTapi-item-variants--itemVariant--item-ingredients"
               value="nam"
               data-component="url" hidden>
    <br>

            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_variant_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_variant_id"
               data-endpoint="POSTapi-item-variants--itemVariant--item-ingredients"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item variant.</p>
        </p>
                <p>
            <b><code>ingredient_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="ingredient_id"
               data-endpoint="POSTapi-item-variants--itemVariant--item-ingredients"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item that has an item type 'Goods'.</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="quantity"
               data-endpoint="POSTapi-item-variants--itemVariant--item-ingredients"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity of item.</p>
        </p>
                <p>
            <b><code>cost</code></b>&nbsp;&nbsp;<small>numerice</small>  &nbsp;
                <input type="text"
               name="cost"
               data-endpoint="POSTapi-item-variants--itemVariant--item-ingredients"
               value=""
               data-component="body" hidden>
    <br>
<p>Cost of item ingredient.</p>
        </p>
                <p>
            <b><code>unit_of_measurement</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="unit_of_measurement"
               data-endpoint="POSTapi-item-variants--itemVariant--item-ingredients"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Unit of measurement of item.</p>
        </p>
        </form>

            <h2 id="item-ingredients-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-">Update Item Ingredient</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and update an Item Ingredient using the request values.
If the values are valid, the Item Ingredient will be updated and returns a 200 OK response.</p>

<span id="example-requests-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/item-variants/qui/item-ingredients/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_variant_id\": null,
    \"ingredient_id\": null,
    \"quantity\": null,
    \"cost\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/item-variants/qui/item-ingredients/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_variant_id": null,
    "ingredient_id": null,
    "quantity": null,
    "cost": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item ingredient doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_variant_id&quot;: [
        &quot;Select an item variant.&quot;
    ],
    &quot;ingredient_id&quot;: [
        &quot;Select an ingredient.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;The quantity field is required.&quot;
    ],
    &quot;cost&quot;: [
        &quot;The cost field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item ingredient has been updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></code></pre>
</span>
<span id="execution-error-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></code></pre>
</span>
<form id="form-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-" data-method="PUT"
      data-path="api/item-variants/{itemVariant}/item-ingredients/{itemIngredient}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                    onclick="tryItOut('PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                    onclick="cancelTryOut('PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/item-variants/{itemVariant}/item-ingredients/{itemIngredient}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>itemVariant</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="itemVariant"
               data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value="qui"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>itemIngredient</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="itemIngredient"
               data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item Ingredient ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_variant_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_variant_id"
               data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item variant.</p>
        </p>
                <p>
            <b><code>ingredient_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="ingredient_id"
               data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item that has an item type 'Goods'.</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="quantity"
               data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity of item.</p>
        </p>
                <p>
            <b><code>cost</code></b>&nbsp;&nbsp;<small>numerice</small>  &nbsp;
                <input type="text"
               name="cost"
               data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="body" hidden>
    <br>
<p>Cost of item ingredient.</p>
        </p>
                <p>
            <b><code>unit_of_measurement</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="unit_of_measurement"
               data-endpoint="PUTapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Unit of measurement of item.</p>
        </p>
        </form>

            <h2 id="item-ingredients-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-">Delete Item Ingredient</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to delete an item ingredient based on ID.
If the item ingredient exists, it will delete the item ingredient and return 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/item-variants/id/item-ingredients/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/item-variants/id/item-ingredients/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item ingredient doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item ingredient has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></code></pre>
</span>
<span id="execution-error-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"></code></pre>
</span>
<form id="form-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-" data-method="DELETE"
      data-path="api/item-variants/{itemVariant}/item-ingredients/{itemIngredient}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                    onclick="tryItOut('DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                    onclick="cancelTryOut('DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/item-variants/{itemVariant}/item-ingredients/{itemIngredient}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>itemVariant</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="itemVariant"
               data-endpoint="DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value="id"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>itemIngredient</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="itemIngredient"
               data-endpoint="DELETEapi-item-variants--itemVariant--item-ingredients--itemIngredient-"
               value=""
               data-component="url" hidden>
    <br>
<p>Item Ingredient ID</p>
            </p>
                    </form>

        <h1 id="brands">Brands</h1>

    <p>APIs for creating, updating and removing brands.</p>

            <h2 id="brands-GETapi-brands">Brand List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of brands.</p>

<span id="example-requests-GETapi-brands">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/brands" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/brands"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-brands">
            <blockquote>
            <p>Example response (401, Unathorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Symply G&quot;
            },
            {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Symply G Marketing&quot;
            },
            {
                &quot;id&quot;: 3,
                &quot;name&quot;: &quot;Pagoda Phils.&quot;
            },
            {
                &quot;id&quot;: 4,
                &quot;name&quot;: &quot;Maryland Manufacturing&quot;
            },
            {
                &quot;id&quot;: 5,
                &quot;name&quot;: &quot;Oxford Distributions Incorporated&quot;
            },
            {
                &quot;id&quot;: 6,
                &quot;name&quot;: &quot;BLANK&quot;
            },
            {
                &quot;id&quot;: 7,
                &quot;name&quot;: &quot;CHOCOVRON GLOBAL CORP.&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 7,
        &quot;from&quot;: 1,
        &quot;to&quot;: 7,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;https://business.sprintydigital.com/api/brands&quot;,
        &quot;first_page_url&quot;: &quot;https://business.sprintydigital.com/api/brands?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://business.sprintydigital.com/api/brands?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-brands" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-brands"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-brands"></code></pre>
</span>
<span id="execution-error-GETapi-brands" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-brands"></code></pre>
</span>
<form id="form-GETapi-brands" data-method="GET"
      data-path="api/brands"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-brands', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-brands"
                    onclick="tryItOut('GETapi-brands');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-brands"
                    onclick="cancelTryOut('GETapi-brands');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-brands" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/brands</code></b>
        </p>
                <p>
            <label id="auth-GETapi-brands" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-brands"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-brands"
               value=""
               data-component="query" hidden>
    <br>
<p>optional Filter the brand by name.</p>
            </p>
                </form>

            <h2 id="brands-GETapi-brands--id-">Show Brand</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a brand by ID and return it to user.</p>

<span id="example-requests-GETapi-brands--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/brands/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/brands/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-brands--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The brand doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 8,
        &quot;name&quot;: &quot;Dicey&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-brands--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-brands--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-brands--id-"></code></pre>
</span>
<span id="execution-error-GETapi-brands--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-brands--id-"></code></pre>
</span>
<form id="form-GETapi-brands--id-" data-method="GET"
      data-path="api/brands/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-brands--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-brands--id-"
                    onclick="tryItOut('GETapi-brands--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-brands--id-"
                    onclick="cancelTryOut('GETapi-brands--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-brands--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/brands/{id}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-brands--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-brands--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="GETapi-brands--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Brand ID</p>
            </p>
                    </form>

            <h2 id="brands-POSTapi-brands">Create Brand</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a brand based on request values.
If values are validated, proceed to create the brand and return a 201 Created response.</p>

<span id="example-requests-POSTapi-brands">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/brands" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/brands"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-brands">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: &quot;The name is required.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;data&quot;: {
        &quot;id&quot;: 8,
        &quot;name&quot;: &quot;Dicey&quot;
    },
    &quot;message&quot;: &quot;The brand has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-brands" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-brands"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-brands"></code></pre>
</span>
<span id="execution-error-POSTapi-brands" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-brands"></code></pre>
</span>
<form id="form-POSTapi-brands" data-method="POST"
      data-path="api/brands"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-brands', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-brands"
                    onclick="tryItOut('POSTapi-brands');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-brands"
                    onclick="cancelTryOut('POSTapi-brands');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-brands" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/brands</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-brands" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-brands"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-brands"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be unique.</p>
        </p>
        </form>

            <h2 id="brands-PUTapi-brands--id-">Update Brand</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch, validate and update a brand.
If the exists and validate, update the brand and return a 200 OK response
If not, return a 404 Not Found response or return 422 Unprocessable Content response.</p>

<span id="example-requests-PUTapi-brands--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/brands/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/brands/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-brands--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The brand doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;The name has already been taken.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The brand has been updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-brands--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-brands--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-brands--id-"></code></pre>
</span>
<span id="execution-error-PUTapi-brands--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-brands--id-"></code></pre>
</span>
<form id="form-PUTapi-brands--id-" data-method="PUT"
      data-path="api/brands/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-brands--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-brands--id-"
                    onclick="tryItOut('PUTapi-brands--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-brands--id-"
                    onclick="cancelTryOut('PUTapi-brands--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-brands--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/brands/{id}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-brands--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-brands--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="PUTapi-brands--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Brand ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="PUTapi-brands--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>Name of brand.</p>
        </p>
        </form>

            <h2 id="brands-DELETEapi-brands--id-">Delete Brand</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch the brand by ID and remove it.</p>

<span id="example-requests-DELETEapi-brands--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/brands/4" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/brands/4"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-brands--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The brand doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, Conflict):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Cannot delete brand because it is used on some item.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 8,
        &quot;name&quot;: &quot;Dicey&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-brands--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-brands--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-brands--id-"></code></pre>
</span>
<span id="execution-error-DELETEapi-brands--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-brands--id-"></code></pre>
</span>
<form id="form-DELETEapi-brands--id-" data-method="DELETE"
      data-path="api/brands/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-brands--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-brands--id-"
                    onclick="tryItOut('DELETEapi-brands--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-brands--id-"
                    onclick="cancelTryOut('DELETEapi-brands--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-brands--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/brands/{id}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-brands--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-brands--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="DELETEapi-brands--id-"
               value="4"
               data-component="url" hidden>
    <br>
<p>The ID of the brand.</p>
            </p>
                    </form>

        <h1 id="inventory-count-discrepancy">Inventory Count Discrepancy</h1>

    <p>The API routes for creating a Inventory Count Discrepancy.</p>

            <h2 id="inventory-count-discrepancy-POSTapi-inventory-count-discrepancies">Create Inventory Count Discrepancy</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a Inventory Count Discrepancy using the request values.
If the values are valid, the Inventory Count Discrepancy will be created and returns a 201 Created response.</p>

<span id="example-requests-POSTapi-inventory-count-discrepancies">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/inventory-count-discrepancies" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_id\": null,
    \"actual_inventory\": null,
    \"date\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-count-discrepancies"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_id": null,
    "actual_inventory": null,
    "date": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-inventory-count-discrepancies">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;actual_inventory&quot;: [
        &quot;Provide a actual inventory.&quot;
    ],
    &quot;date&quot;: [
        &quot;Provide a date.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The inventory count discrepancy has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-inventory-count-discrepancies" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-inventory-count-discrepancies"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-inventory-count-discrepancies"></code></pre>
</span>
<span id="execution-error-POSTapi-inventory-count-discrepancies" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-inventory-count-discrepancies"></code></pre>
</span>
<form id="form-POSTapi-inventory-count-discrepancies" data-method="POST"
      data-path="api/inventory-count-discrepancies"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-inventory-count-discrepancies', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-inventory-count-discrepancies"
                    onclick="tryItOut('POSTapi-inventory-count-discrepancies');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-inventory-count-discrepancies"
                    onclick="cancelTryOut('POSTapi-inventory-count-discrepancies');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-inventory-count-discrepancies" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/inventory-count-discrepancies</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-inventory-count-discrepancies" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-inventory-count-discrepancies"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_id"
               data-endpoint="POSTapi-inventory-count-discrepancies"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item.</p>
        </p>
                <p>
            <b><code>actual_inventory</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="actual_inventory"
               data-endpoint="POSTapi-inventory-count-discrepancies"
               value=""
               data-component="body" hidden>
    <br>
<p>Actual Inventory of item.</p>
        </p>
                <p>
            <b><code>date</code></b>&nbsp;&nbsp;<small>date</small>  &nbsp;
                <input type="text"
               name="date"
               data-endpoint="POSTapi-inventory-count-discrepancies"
               value=""
               data-component="body" hidden>
    <br>
<p>Date of inventory count discrepancy.</p>
        </p>
        </form>

        <h1 id="inventory-adjustments">Inventory Adjustments</h1>

    <p>API routes to manage inventory adjustments.</p>

            <h2 id="inventory-adjustments-POSTapi-inventory-adjustments">Create Inventory Adjustment</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a Inventory Adjustment using the request values.
If the values are valid, the Inventory Adjustment will be created and returns a 201 Created response.</p>

<span id="example-requests-POSTapi-inventory-adjustments">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/inventory-adjustments" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_id\": null,
    \"quantity\": null,
    \"date\": null,
    \"adjustment_type\": null,
    \"transaction_type\": null,
    \"is_subtracted\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventory-adjustments"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_id": null,
    "quantity": null,
    "date": null,
    "adjustment_type": null,
    "transaction_type": null,
    "is_subtracted": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-inventory-adjustments">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ],
    &quot;purchase_price&quot;: [
        &quot;Provide a purchase price.&quot;
    ],
    &quot;purchase_date&quot;: [
        &quot;Provide a purchase date.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The Inventory Adjustment has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-inventory-adjustments" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-inventory-adjustments"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-inventory-adjustments"></code></pre>
</span>
<span id="execution-error-POSTapi-inventory-adjustments" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-inventory-adjustments"></code></pre>
</span>
<form id="form-POSTapi-inventory-adjustments" data-method="POST"
      data-path="api/inventory-adjustments"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-inventory-adjustments', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-inventory-adjustments"
                    onclick="tryItOut('POSTapi-inventory-adjustments');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-inventory-adjustments"
                    onclick="cancelTryOut('POSTapi-inventory-adjustments');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-inventory-adjustments" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/inventory-adjustments</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-inventory-adjustments" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-inventory-adjustments"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_id"
               data-endpoint="POSTapi-inventory-adjustments"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item.</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="quantity"
               data-endpoint="POSTapi-inventory-adjustments"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity of item.</p>
        </p>
                <p>
            <b><code>date</code></b>&nbsp;&nbsp;<small>date</small>  &nbsp;
                <input type="text"
               name="date"
               data-endpoint="POSTapi-inventory-adjustments"
               value=""
               data-component="body" hidden>
    <br>
<p>Date of inventory adjustment.</p>
        </p>
                <p>
            <b><code>adjustment_type</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="adjustment_type"
               data-endpoint="POSTapi-inventory-adjustments"
               value=""
               data-component="body" hidden>
    <br>
<p>Adjustment type of inventory adjustment.</p>
        </p>
                <p>
            <b><code>transaction_type</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="transaction_type"
               data-endpoint="POSTapi-inventory-adjustments"
               value=""
               data-component="body" hidden>
    <br>
<p>Transaction type of inventory adjustment.</p>
        </p>
                <p>
            <b><code>reason</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="reason"
               data-endpoint="POSTapi-inventory-adjustments"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Reason of inventory adjustment.</p>
        </p>
                <p>
            <b><code>is_subtracted</code></b>&nbsp;&nbsp;<small>boolean</small>  &nbsp;
                <label data-endpoint="POSTapi-inventory-adjustments" hidden>
            <input type="radio" name="is_subtracted"
                   value="true"
                   data-endpoint="POSTapi-inventory-adjustments"
                   data-component="body"
            >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-inventory-adjustments" hidden>
            <input type="radio" name="is_subtracted"
                   value="false"
                   data-endpoint="POSTapi-inventory-adjustments"
                   data-component="body"
            >
            <code>false</code>
        </label>
    <br>
<p>is deducted to inventory.</p>
        </p>
        </form>

        <h1 id="inventories">Inventories</h1>

    <p>API routes to manage inventories.</p>

            <h2 id="inventories-GETapi-inventories-expiry-watcher">Expiry Watcher</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Check if can get the list of inventories along with the additional information about the list and return a 200 OK response.</p>
<p>Otherwise, the request will fail if you are unauthenticated and return a 401 Unauthenticated response.</p>

<span id="example-requests-GETapi-inventories-expiry-watcher">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventories/expiry-watcher" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventories/expiry-watcher"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventories-expiry-watcher">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;item&quot;: &quot;Food&quot;,
                &quot;quantity&quot;: &quot;10&quot;,
                &quot;lot_number&quot;: &quot;123456&quot;,
                &quot;expiration_date&quot;: &quot;2021-05-09&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/inventories/expiryWatcher&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/inventories/expiryWatcher?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/inventories/expiryWatcher?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventories-expiry-watcher" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventories-expiry-watcher"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventories-expiry-watcher"></code></pre>
</span>
<span id="execution-error-GETapi-inventories-expiry-watcher" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventories-expiry-watcher"></code></pre>
</span>
<form id="form-GETapi-inventories-expiry-watcher" data-method="GET"
      data-path="api/inventories/expiry-watcher"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventories-expiry-watcher', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventories-expiry-watcher"
                    onclick="tryItOut('GETapi-inventories-expiry-watcher');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventories-expiry-watcher"
                    onclick="cancelTryOut('GETapi-inventories-expiry-watcher');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventories-expiry-watcher" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventories/expiry-watcher</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventories-expiry-watcher" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventories-expiry-watcher"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-inventories-expiry-watcher"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the inventories by name.</p>
            </p>
                    <p>
                <b><code>filter</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="filter"
               data-endpoint="GETapi-inventories-expiry-watcher"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the inventory by expired, upcoming, and no-date.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-inventories-expiry-watcher"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="inventories-GETapi-inventories-valuation">Inventory Valuation</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-inventories-valuation">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventories/valuation" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventories/valuation"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventories-valuation">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;inventory_value&quot;: &quot;8000&quot;,
        &quot;retail_value&quot;: &quot;6000&quot;,
        &quot;potential_profit&quot;: &quot;2000&quot;,
        &quot;margin&quot;: &quot;26.5&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventories-valuation" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventories-valuation"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventories-valuation"></code></pre>
</span>
<span id="execution-error-GETapi-inventories-valuation" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventories-valuation"></code></pre>
</span>
<form id="form-GETapi-inventories-valuation" data-method="GET"
      data-path="api/inventories/valuation"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventories-valuation', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventories-valuation"
                    onclick="tryItOut('GETapi-inventories-valuation');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventories-valuation"
                    onclick="cancelTryOut('GETapi-inventories-valuation');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventories-valuation" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventories/valuation</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventories-valuation" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventories-valuation"
                                                                data-component="header"></label>
        </p>
                </form>

            <h2 id="inventories-GETapi-inventories-item--item-">Show Item Iventories</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the Item Iventories.</p>

<span id="example-requests-GETapi-inventories-item--item-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/inventories/item/?sort=quidem" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventories/item/"
);

const params = {
    "sort": "quidem",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-inventories-item--item-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The item doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{&quot;data&quot;:[ {&quot;id&quot;: 1383,&quot;item&quot;: {&quot;id&quot;: 2,&quot;name&quot;: &quot;Keratin Conditioning Therapy with Argan Oil x 22ml x 432's&quot;,
&quot;item_code&quot;: &quot;148 090157 5901 8&quot;},&quot;quantity&quot;: 6840,&quot;lot_number&quot;: null,&quot;expiration_at&quot;: null,&quot;purchase_price&quot;: &quot;4.36&quot;,&quot;created_at&quot;: &quot;March 8, 2022&quot;},
&quot;path&quot;:&quot;http:\/\/127.0.0.1:8000\/api\/inventories/item/\2/&quot;,&quot;first_page_url&quot;:
&quot;http:\/\/127.0.0.1:8000\/api\/inventories/item/\2/?page=1&quot;,&quot;last_page_url&quot;:
&quot;http:\/\/127.0.0.1:8000\/api\/inventories/item/\2/?page=1&quot;,&quot;next_page_url&quot;:null,
&quot;prev_page_url&quot;:null}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-inventories-item--item-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-inventories-item--item-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-inventories-item--item-"></code></pre>
</span>
<span id="execution-error-GETapi-inventories-item--item-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-inventories-item--item-"></code></pre>
</span>
<form id="form-GETapi-inventories-item--item-" data-method="GET"
      data-path="api/inventories/item/{item}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-inventories-item--item-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-inventories-item--item-"
                    onclick="tryItOut('GETapi-inventories-item--item-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-inventories-item--item-"
                    onclick="cancelTryOut('GETapi-inventories-item--item-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-inventories-item--item-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/inventories/item/{item}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-inventories-item--item-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-inventories-item--item-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="GETapi-inventories-item--item-"
               value=""
               data-component="url" hidden>
    <br>
<p>item ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>sort</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="sort"
               data-endpoint="GETapi-inventories-item--item-"
               value="quidem"
               data-component="query" hidden>
    <br>

            </p>
                </form>

            <h2 id="inventories-POSTapi-inventories">Create Inventory</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a Inventory using the request values.
If the values are valid, the Inventory will be created and returns a 201 Created response.</p>

<span id="example-requests-POSTapi-inventories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/inventories" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"item_id\": null,
    \"quantity\": null,
    \"purchase_price\": null,
    \"purchase_date\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventories"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "item_id": null,
    "quantity": null,
    "purchase_price": null,
    "purchase_date": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-inventories">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ],
    &quot;purchase_price&quot;: [
        &quot;Provide a purchase price.&quot;
    ],
    &quot;purchase_date&quot;: [
        &quot;Provide a purchase date.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The Inventory has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-inventories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-inventories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-inventories"></code></pre>
</span>
<span id="execution-error-POSTapi-inventories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-inventories"></code></pre>
</span>
<form id="form-POSTapi-inventories" data-method="POST"
      data-path="api/inventories"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-inventories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-inventories"
                    onclick="tryItOut('POSTapi-inventories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-inventories"
                    onclick="cancelTryOut('POSTapi-inventories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-inventories" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/inventories</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-inventories" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-inventories"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>item_id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item_id"
               data-endpoint="POSTapi-inventories"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be an ID of existing item.</p>
        </p>
                <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="quantity"
               data-endpoint="POSTapi-inventories"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity of item.</p>
        </p>
                <p>
            <b><code>purchase_price</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="purchase_price"
               data-endpoint="POSTapi-inventories"
               value=""
               data-component="body" hidden>
    <br>
<p>Purchase Price of Inventory.</p>
        </p>
                <p>
            <b><code>warehouse_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="warehouse_id"
               data-endpoint="POSTapi-inventories"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Must be an ID of existing warehouse.</p>
        </p>
                <p>
            <b><code>purchase_date</code></b>&nbsp;&nbsp;<small>date</small>  &nbsp;
                <input type="text"
               name="purchase_date"
               data-endpoint="POSTapi-inventories"
               value=""
               data-component="body" hidden>
    <br>
<p>Purchase Date of item.</p>
        </p>
                <p>
            <b><code>lot_number</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="lot_number"
               data-endpoint="POSTapi-inventories"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Lot Number of item.</p>
        </p>
                <p>
            <b><code>expiration_at</code></b>&nbsp;&nbsp;<small>date</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="expiration_at"
               data-endpoint="POSTapi-inventories"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Expiration Date of item.</p>
        </p>
        </form>

            <h2 id="inventories-PUTapi-inventories--id-">Update Inventory</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch an Inventory by ID.
If the inventory exists, it will validate and update an inventory based on the value from the request.
If the value are valid the inventory will be created and returns a 200 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-PUTapi-inventories--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/inventories/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"quantity\": null,
    \"purchase_price\": null,
    \"purchase_date\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/inventories/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "quantity": null,
    "purchase_price": null,
    "purchase_date": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-inventories--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;item_id&quot;: [
        &quot;Select an item.&quot;
    ],
    &quot;quantity&quot;: [
        &quot;Provide a quantity.&quot;
    ],
    &quot;purchase_price&quot;: [
        &quot;Provide a purchase price.&quot;
    ],
    &quot;purchase_date&quot;: [
        &quot;Provide a purchase date.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The Inventory was updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-inventories--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-inventories--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-inventories--id-"></code></pre>
</span>
<span id="execution-error-PUTapi-inventories--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-inventories--id-"></code></pre>
</span>
<form id="form-PUTapi-inventories--id-" data-method="PUT"
      data-path="api/inventories/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-inventories--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-inventories--id-"
                    onclick="tryItOut('PUTapi-inventories--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-inventories--id-"
                    onclick="cancelTryOut('PUTapi-inventories--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-inventories--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/inventories/{id}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-inventories--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-inventories--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="PUTapi-inventories--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Inventory ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>quantity</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="quantity"
               data-endpoint="PUTapi-inventories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>Quantity of item.</p>
        </p>
                <p>
            <b><code>purchase_price</code></b>&nbsp;&nbsp;<small>numeric</small>  &nbsp;
                <input type="text"
               name="purchase_price"
               data-endpoint="PUTapi-inventories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>Purchase Price of Inventory.</p>
        </p>
                <p>
            <b><code>warehouse_id</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="warehouse_id"
               data-endpoint="PUTapi-inventories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Must be an ID of existing warehouse.</p>
        </p>
                <p>
            <b><code>purchase_date</code></b>&nbsp;&nbsp;<small>date</small>  &nbsp;
                <input type="text"
               name="purchase_date"
               data-endpoint="PUTapi-inventories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>Purchase Date of item.</p>
        </p>
                <p>
            <b><code>lot_number</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="lot_number"
               data-endpoint="PUTapi-inventories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Lot Number of item.</p>
        </p>
                <p>
            <b><code>expiration_at</code></b>&nbsp;&nbsp;<small>date</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="expiration_at"
               data-endpoint="PUTapi-inventories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>optional Expiration Date of item.</p>
        </p>
        </form>

        <h1 id="floating-inventories">Floating Inventories</h1>

    <p>API routes to manage the floating inventories.</p>

            <h2 id="floating-inventories-GETapi-floating-inventories">Floating Inventory List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of floating inventories from the database.</p>

<span id="example-requests-GETapi-floating-inventories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/floating-inventories" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/floating-inventories"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-floating-inventories">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;cart&quot;: &quot;201-1312&quot;,
                &quot;cart_item&quot;: &quot;Test&quot;,
                &quot;item&quot;: &quot;Test&quot;,
                &quot;quantity&quot;: &quot;12&quot;,
                &quot;is_item_ingredient&quot;: &quot;0&quot;,
                &quot;is_modifier_item&quot;: &quot;0&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/floatingInventories&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/floatingInventories?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/floatingInventories?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-floating-inventories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-floating-inventories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-floating-inventories"></code></pre>
</span>
<span id="execution-error-GETapi-floating-inventories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-floating-inventories"></code></pre>
</span>
<form id="form-GETapi-floating-inventories" data-method="GET"
      data-path="api/floating-inventories"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-floating-inventories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-floating-inventories"
                    onclick="tryItOut('GETapi-floating-inventories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-floating-inventories"
                    onclick="cancelTryOut('GETapi-floating-inventories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-floating-inventories" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/floating-inventories</code></b>
        </p>
                <p>
            <label id="auth-GETapi-floating-inventories" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-floating-inventories"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-floating-inventories"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the floating inventories by name.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-floating-inventories"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

        <h1 id="customer">Customer</h1>

    <p>APIs for creating, updating and removing customer.</p>

            <h2 id="customer-GETapi-customers">Display a listing of the resource.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-customers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/customers" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/customers"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-customers">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary>
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre>
        </details>         <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-customers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-customers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-customers"></code></pre>
</span>
<span id="execution-error-GETapi-customers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-customers"></code></pre>
</span>
<form id="form-GETapi-customers" data-method="GET"
      data-path="api/customers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-customers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-customers"
                    onclick="tryItOut('GETapi-customers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-customers"
                    onclick="cancelTryOut('GETapi-customers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-customers" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/customers</code></b>
        </p>
                <p>
            <label id="auth-GETapi-customers" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-customers"
                                                                data-component="header"></label>
        </p>
                </form>

            <h2 id="customer-GETapi-customers--customer--collection-transactions">Show Collection Transaction</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the collection transaction of customer.</p>

<span id="example-requests-GETapi-customers--customer--collection-transactions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/customers//collection-transactions?sort=minus" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/customers//collection-transactions"
);

const params = {
    "sort": "minus",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-customers--customer--collection-transactions">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The customer doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 9,
            &quot;source&quot;: {
                &quot;id&quot;: 34,
                &quot;type&quot;: &quot;Cart&quot;,
                &quot;reference_number&quot;: &quot;1-121401-8&quot;
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Add&quot;,
            &quot;amount&quot;: 13.44,
            &quot;balance&quot;: &quot;13.44&quot;
        },
        {
            &quot;id&quot;: 10,
            &quot;source&quot;: {
                &quot;id&quot;: 35,
                &quot;type&quot;: &quot;Cart&quot;,
                &quot;reference_number&quot;: &quot;1-121401-9&quot;
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Add&quot;,
            &quot;amount&quot;: 13.44,
            &quot;balance&quot;: &quot;13.44&quot;
        },
        {
            &quot;id&quot;: 11,
            &quot;source&quot;: {
                &quot;id&quot;: 36,
                &quot;type&quot;: &quot;Cart&quot;,
                &quot;reference_number&quot;: &quot;1-121401-9&quot;
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Add&quot;,
            &quot;amount&quot;: 13.44,
            &quot;balance&quot;: &quot;0.00&quot;
        },
        {
            &quot;id&quot;: 23,
            &quot;source&quot;: {
                &quot;id&quot;: 104,
                &quot;type&quot;: &quot;Cart&quot;,
                &quot;reference_number&quot;: &quot;1-122704-3&quot;
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Add&quot;,
            &quot;amount&quot;: 13.44,
            &quot;balance&quot;: &quot;0.00&quot;
        },
        {
            &quot;id&quot;: 25,
            &quot;source&quot;: {
                &quot;id&quot;: 192,
                &quot;type&quot;: &quot;Cart&quot;,
                &quot;reference_number&quot;: &quot;1-010806-2&quot;
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Add&quot;,
            &quot;amount&quot;: 107.84,
            &quot;balance&quot;: &quot;0.00&quot;
        },
        {
            &quot;id&quot;: 29,
            &quot;source&quot;: {
                &quot;id&quot;: 3,
                &quot;type&quot;: &quot;Payment&quot;,
                &quot;reference_number&quot;: null
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Payment&quot;,
            &quot;amount&quot;: 107.84,
            &quot;balance&quot;: &quot;0.00&quot;
        },
        {
            &quot;id&quot;: 30,
            &quot;source&quot;: {
                &quot;id&quot;: 4,
                &quot;type&quot;: &quot;Payment&quot;,
                &quot;reference_number&quot;: null
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Payment&quot;,
            &quot;amount&quot;: 13.44,
            &quot;balance&quot;: &quot;0.00&quot;
        },
        {
            &quot;id&quot;: 31,
            &quot;source&quot;: {
                &quot;id&quot;: 5,
                &quot;type&quot;: &quot;Payment&quot;,
                &quot;reference_number&quot;: null
            },
            &quot;due_date&quot;: null,
            &quot;type&quot;: &quot;Payment&quot;,
            &quot;amount&quot;: 13.44,
            &quot;balance&quot;: &quot;0.00&quot;
        }
    ],
    &quot;current_page&quot;: 1,
    &quot;total&quot;: 8,
    &quot;from&quot;: 1,
    &quot;to&quot;: 8,
    &quot;per_page&quot;: 15,
    &quot;last_page&quot;: 1,
    &quot;path&quot;: &quot;http://127.0.0.1:8000/api/customers/2/collection-transactions&quot;,
    &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/customers/2/collection-transactions?page=1&quot;,
    &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/customers/2/collection-transactions?page=1&quot;,
    &quot;next_page_url&quot;: null,
    &quot;prev_page_url&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-customers--customer--collection-transactions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-customers--customer--collection-transactions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-customers--customer--collection-transactions"></code></pre>
</span>
<span id="execution-error-GETapi-customers--customer--collection-transactions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-customers--customer--collection-transactions"></code></pre>
</span>
<form id="form-GETapi-customers--customer--collection-transactions" data-method="GET"
      data-path="api/customers/{customer}/collection-transactions"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-customers--customer--collection-transactions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-customers--customer--collection-transactions"
                    onclick="tryItOut('GETapi-customers--customer--collection-transactions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-customers--customer--collection-transactions"
                    onclick="cancelTryOut('GETapi-customers--customer--collection-transactions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-customers--customer--collection-transactions" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/customers/{customer}/collection-transactions</code></b>
        </p>
                <p>
            <label id="auth-GETapi-customers--customer--collection-transactions" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-customers--customer--collection-transactions"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>customer</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="customer"
               data-endpoint="GETapi-customers--customer--collection-transactions"
               value=""
               data-component="url" hidden>
    <br>
<p>Customer ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>filter</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="filter"
               data-endpoint="GETapi-customers--customer--collection-transactions"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the collection transaction by payment or unpaid.</p>
            </p>
                    <p>
                <b><code>sort</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="sort"
               data-endpoint="GETapi-customers--customer--collection-transactions"
               value="minus"
               data-component="query" hidden>
    <br>

            </p>
                </form>

            <h2 id="customer-POSTapi-customers">Create Customer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a customer based on request values.
If values are validated, proceed to create the customer and return a 201 Created response.</p>

<span id="example-requests-POSTapi-customers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/customers" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/customers"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-customers">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: &quot;The company is required.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;id&quot;: 8,
    &quot;status&quot;: &quot;success&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-customers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-customers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-customers"></code></pre>
</span>
<span id="execution-error-POSTapi-customers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-customers"></code></pre>
</span>
<form id="form-POSTapi-customers" data-method="POST"
      data-path="api/customers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-customers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-customers"
                    onclick="tryItOut('POSTapi-customers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-customers"
                    onclick="cancelTryOut('POSTapi-customers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-customers" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/customers</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-customers" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-customers"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-customers"
               value=""
               data-component="body" hidden>
    <br>
<p>Must be unique.</p>
        </p>
        </form>

        <h1 id="counterparts">Counterparts</h1>

    <p>The APIs for creating, updating and removing item counterparts.</p>

            <h2 id="counterparts-GETapi-items--item--counterpart-items">Item Counterpart Items</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the counterpart items of specified counterpart.
If Item exists, it will fetch the counterpart items and return a 200 OK response.
If not, return a 404 Not Found response.</p>

<span id="example-requests-GETapi-items--item--counterpart-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/items/14/counterpart-items" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/items/14/counterpart-items"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-items--item--counterpart-items">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 8,
            &quot;item&quot;: {
                &quot;id&quot;: 15,
                &quot;name&quot;: &quot;Crema de Fruta&quot;
            },
            &quot;quantity&quot;: &quot;13.000&quot;,
            &quot;price&quot;: &quot;150.00&quot;
        },
        {
            &quot;id&quot;: 9,
            &quot;item&quot;: null,
            &quot;quantity&quot;: &quot;1.000&quot;,
            &quot;price&quot;: &quot;50.00&quot;
        }
    ],
    &quot;current_page&quot;: 1,
    &quot;total&quot;: 2,
    &quot;from&quot;: 1,
    &quot;to&quot;: 2,
    &quot;per_page&quot;: 15,
    &quot;last_page&quot;: 1,
    &quot;path&quot;: &quot;http://127.0.0.1:8000/api/counterparts/8/counterpart-items&quot;,
    &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/counterparts/8/counterpart-items?page=1&quot;,
    &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/counterparts/8/counterpart-items?page=1&quot;,
    &quot;next_page_url&quot;: null,
    &quot;prev_page_url&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-items--item--counterpart-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-items--item--counterpart-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-items--item--counterpart-items"></code></pre>
</span>
<span id="execution-error-GETapi-items--item--counterpart-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-items--item--counterpart-items"></code></pre>
</span>
<form id="form-GETapi-items--item--counterpart-items" data-method="GET"
      data-path="api/items/{item}/counterpart-items"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-items--item--counterpart-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-items--item--counterpart-items"
                    onclick="tryItOut('GETapi-items--item--counterpart-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-items--item--counterpart-items"
                    onclick="cancelTryOut('GETapi-items--item--counterpart-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-items--item--counterpart-items" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/items/{item}/counterpart-items</code></b>
        </p>
                <p>
            <label id="auth-GETapi-items--item--counterpart-items" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-items--item--counterpart-items"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>item</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="item"
               data-endpoint="GETapi-items--item--counterpart-items"
               value="14"
               data-component="url" hidden>
    <br>

            </p>
                    <p>
                <b><code>counterpart</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="counterpart"
               data-endpoint="GETapi-items--item--counterpart-items"
               value=""
               data-component="url" hidden>
    <br>
<p>Item ID</p>
            </p>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-items--item--counterpart-items"
               value=""
               data-component="query" hidden>
    <br>
<p>optional Filter the counter items of counterpart by item name.</p>
            </p>
                </form>

        <h1 id="collections">Collections</h1>

    <p>API routes to manage the collections.</p>

            <h2 id="collections-GETapi-collections">Collection List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of collections from the database.</p>

<span id="example-requests-GETapi-collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/collections" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/collections"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-collections">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;customer&quot;: &quot;Test&quot;,
                &quot;balance&quot;: &quot;1000&quot;,
                &quot;last_payment&quot;: &quot;100&quot;,
                &quot;last_payment_at&quot;: &quot;2021-11-13 14:02:37&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/collections&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/collections?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/collections?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-collections"></code></pre>
</span>
<span id="execution-error-GETapi-collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-collections"></code></pre>
</span>
<form id="form-GETapi-collections" data-method="GET"
      data-path="api/collections"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-collections"
                    onclick="tryItOut('GETapi-collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-collections"
                    onclick="cancelTryOut('GETapi-collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-collections" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/collections</code></b>
        </p>
                <p>
            <label id="auth-GETapi-collections" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-collections"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-collections"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the collections by name.</p>
            </p>
                    <p>
                <b><code>filter</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="filter"
               data-endpoint="GETapi-collections"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the collection by paid or unpaid.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-collections"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

        <h1 id="collection-transaction">Collection Transaction</h1>

    <p>API routes to manage the collection transactions.</p>

            <h2 id="collection-transaction-GETapi-collection-transactions--collectionTransaction--payments">Collection Transaction Payments</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of payments for collection transaction.</p>

<span id="example-requests-GETapi-collection-transactions--collectionTransaction--payments">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/collection-transactions/quia/payments" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/collection-transactions/quia/payments"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-collection-transactions--collectionTransaction--payments">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The selected collection transaction is a payment&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json"></code>
 </pre>
    </span>
<span id="execution-results-GETapi-collection-transactions--collectionTransaction--payments" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-collection-transactions--collectionTransaction--payments"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-collection-transactions--collectionTransaction--payments"></code></pre>
</span>
<span id="execution-error-GETapi-collection-transactions--collectionTransaction--payments" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-collection-transactions--collectionTransaction--payments"></code></pre>
</span>
<form id="form-GETapi-collection-transactions--collectionTransaction--payments" data-method="GET"
      data-path="api/collection-transactions/{collectionTransaction}/payments"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-collection-transactions--collectionTransaction--payments', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-collection-transactions--collectionTransaction--payments"
                    onclick="tryItOut('GETapi-collection-transactions--collectionTransaction--payments');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-collection-transactions--collectionTransaction--payments"
                    onclick="cancelTryOut('GETapi-collection-transactions--collectionTransaction--payments');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-collection-transactions--collectionTransaction--payments" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/collection-transactions/{collectionTransaction}/payments</code></b>
        </p>
                <p>
            <label id="auth-GETapi-collection-transactions--collectionTransaction--payments" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-collection-transactions--collectionTransaction--payments"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>collectionTransaction</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="collectionTransaction"
               data-endpoint="GETapi-collection-transactions--collectionTransaction--payments"
               value="quia"
               data-component="url" hidden>
    <br>

            </p>
                    </form>

            <h2 id="collection-transaction-POSTapi-collection-transactions--collectionTransaction--payment">Collection Transaction Payment</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a collection transaction payment based on request values.
If values are validated, proceed to create the payment and return a 201 Created response.</p>

<span id="example-requests-POSTapi-collection-transactions--collectionTransaction--payment">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/collection-transactions//payment" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/collection-transactions//payment"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-collection-transactions--collectionTransaction--payment">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;amount&quot;: [
        &quot;The amount field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The collection transaction payment has been created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-collection-transactions--collectionTransaction--payment" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-collection-transactions--collectionTransaction--payment"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-collection-transactions--collectionTransaction--payment"></code></pre>
</span>
<span id="execution-error-POSTapi-collection-transactions--collectionTransaction--payment" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-collection-transactions--collectionTransaction--payment"></code></pre>
</span>
<form id="form-POSTapi-collection-transactions--collectionTransaction--payment" data-method="POST"
      data-path="api/collection-transactions/{collectionTransaction}/payment"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-collection-transactions--collectionTransaction--payment', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-collection-transactions--collectionTransaction--payment"
                    onclick="tryItOut('POSTapi-collection-transactions--collectionTransaction--payment');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-collection-transactions--collectionTransaction--payment"
                    onclick="cancelTryOut('POSTapi-collection-transactions--collectionTransaction--payment');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-collection-transactions--collectionTransaction--payment" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/collection-transactions/{collectionTransaction}/payment</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-collection-transactions--collectionTransaction--payment" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-collection-transactions--collectionTransaction--payment"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>collectionTransaction</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="collectionTransaction"
               data-endpoint="POSTapi-collection-transactions--collectionTransaction--payment"
               value=""
               data-component="url" hidden>
    <br>
<p>Collection Transaction ID.</p>
            </p>
                    </form>

            <h2 id="collection-transaction-PUTapi-collection-transactions--collectionTransaction--cancel">Cancel Collection Transaction</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to cancel a collection transaction.</p>

<span id="example-requests-PUTapi-collection-transactions--collectionTransaction--cancel">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/collection-transactions//cancel" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/collection-transactions//cancel"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-collection-transactions--collectionTransaction--cancel">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unauthenticated&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;amount&quot;: [
        &quot;The amount field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The collection transaction has been cancelled.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-collection-transactions--collectionTransaction--cancel" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-collection-transactions--collectionTransaction--cancel"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-collection-transactions--collectionTransaction--cancel"></code></pre>
</span>
<span id="execution-error-PUTapi-collection-transactions--collectionTransaction--cancel" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-collection-transactions--collectionTransaction--cancel"></code></pre>
</span>
<form id="form-PUTapi-collection-transactions--collectionTransaction--cancel" data-method="PUT"
      data-path="api/collection-transactions/{collectionTransaction}/cancel"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-collection-transactions--collectionTransaction--cancel', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-collection-transactions--collectionTransaction--cancel"
                    onclick="tryItOut('PUTapi-collection-transactions--collectionTransaction--cancel');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-collection-transactions--collectionTransaction--cancel"
                    onclick="cancelTryOut('PUTapi-collection-transactions--collectionTransaction--cancel');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-collection-transactions--collectionTransaction--cancel" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/collection-transactions/{collectionTransaction}/cancel</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-collection-transactions--collectionTransaction--cancel" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-collection-transactions--collectionTransaction--cancel"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>collectionTransaction</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="collectionTransaction"
               data-endpoint="PUTapi-collection-transactions--collectionTransaction--cancel"
               value=""
               data-component="url" hidden>
    <br>
<p>Collection Transaction ID</p>
            </p>
                    </form>

        <h1 id="categories">Categories</h1>

    <p>The API routes for creating, updating, retrieving and removing a Category.</p>

            <h2 id="categories-GETapi-categories">Category List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of categories from the records.
If unauthenticated, returns a 401 Unauthenticated response.</p>

<span id="example-requests-GETapi-categories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/categories" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/categories"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-categories">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Confection&quot;,
                &quot;image&quot;: &quot;storage/images/categories/category_1.jpg&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 15,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/categories&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/categories?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/categories?page=1&quot;,
        &quot;next_page_url&quot;: &quot;http://127.0.0.1:8000/api/categories?page=1&quot;,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-categories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-categories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-categories"></code></pre>
</span>
<span id="execution-error-GETapi-categories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-categories"></code></pre>
</span>
<form id="form-GETapi-categories" data-method="GET"
      data-path="api/categories"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-categories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-categories"
                    onclick="tryItOut('GETapi-categories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-categories"
                    onclick="cancelTryOut('GETapi-categories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-categories" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/categories</code></b>
        </p>
                <p>
            <label id="auth-GETapi-categories" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-categories"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-categories"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the categories by name.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-categories"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="categories-GETapi-categories--id-">Show Category</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a Category by ID.
If the category exists, the response will return the fetched category with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-categories--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/categories/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/categories/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-categories--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;Food&quot;,
        &quot;image&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-categories--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-categories--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-categories--id-"></code></pre>
</span>
<span id="execution-error-GETapi-categories--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-categories--id-"></code></pre>
</span>
<form id="form-GETapi-categories--id-" data-method="GET"
      data-path="api/categories/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-categories--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-categories--id-"
                    onclick="tryItOut('GETapi-categories--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-categories--id-"
                    onclick="cancelTryOut('GETapi-categories--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-categories--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/categories/{id}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-categories--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-categories--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="GETapi-categories--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Category ID</p>
            </p>
                    </form>

            <h2 id="categories-POSTapi-categories">Create Category</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a category based on the value from the request.</p>
<p>If the value are valid the category will be created and returns a 200 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-POSTapi-categories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/categories" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "name=" \
    --form "image=@C:\Users\User\AppData\Local\Temp\phpFCB1.tmp" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/categories"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('name', '');
body.append('image', document.querySelector('input[name="image"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-categories">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;The name field is required.&quot;
    ],
    &quot;image&quot;: [
        &quot;The image field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Created):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category was created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-categories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-categories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-categories"></code></pre>
</span>
<span id="execution-error-POSTapi-categories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-categories"></code></pre>
</span>
<form id="form-POSTapi-categories" data-method="POST"
      data-path="api/categories"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"multipart\/form-data","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-categories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-categories"
                    onclick="tryItOut('POSTapi-categories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-categories"
                    onclick="cancelTryOut('POSTapi-categories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-categories" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/categories</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-categories" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-categories"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-categories"
               value=""
               data-component="body" hidden>
    <br>
<p>The name of category.</p>
        </p>
                <p>
            <b><code>image</code></b>&nbsp;&nbsp;<small>file</small>  &nbsp;
                <input type="file"
               name="image"
               data-endpoint="POSTapi-categories"
               value=""
               data-component="body" hidden>
    <br>
<p>The image to be used as display photo.</p>
        </p>
        </form>

            <h2 id="categories-PUTapi-categories--id-">Update Category</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and update an existing Category based on the value of request.
If the validation is successful, the category will be updated and return a 200 OK response.
Otherwise will return the validation message along with 422 Unprocessable Content response.</p>

<span id="example-requests-PUTapi-categories--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/categories/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "name=" \
    --form "image=@C:\Users\User\AppData\Local\Temp\phpFCC2.tmp" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/categories/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('name', '');
body.append('image', document.querySelector('input[name="image"]').files[0]);

fetch(url, {
    method: "PUT",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-categories--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;The name field is required.&quot;
    ],
    &quot;image&quot;: [
        &quot;The image field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category was updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-categories--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-categories--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-categories--id-"></code></pre>
</span>
<span id="execution-error-PUTapi-categories--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-categories--id-"></code></pre>
</span>
<form id="form-PUTapi-categories--id-" data-method="PUT"
      data-path="api/categories/{id}"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"multipart\/form-data","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-categories--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-categories--id-"
                    onclick="tryItOut('PUTapi-categories--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-categories--id-"
                    onclick="cancelTryOut('PUTapi-categories--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-categories--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/categories/{id}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-categories--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-categories--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="PUTapi-categories--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Category ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="PUTapi-categories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The name of category.</p>
        </p>
                <p>
            <b><code>image</code></b>&nbsp;&nbsp;<small>file</small>  &nbsp;
                <input type="file"
               name="image"
               data-endpoint="PUTapi-categories--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The image to be used as display photo.</p>
        </p>
        </form>

            <h2 id="categories-DELETEapi-categories--id-">Delete Category</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to delete a category based on ID.
If the category exists, it will delete the category and return 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-DELETEapi-categories--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/categories/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/categories/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-categories--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The category has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-categories--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-categories--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-categories--id-"></code></pre>
</span>
<span id="execution-error-DELETEapi-categories--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-categories--id-"></code></pre>
</span>
<form id="form-DELETEapi-categories--id-" data-method="DELETE"
      data-path="api/categories/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-categories--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-categories--id-"
                    onclick="tryItOut('DELETEapi-categories--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-categories--id-"
                    onclick="cancelTryOut('DELETEapi-categories--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-categories--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/categories/{id}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-categories--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-categories--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="DELETEapi-categories--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Category ID</p>
            </p>
                    </form>

        <h1 id="variants">Variants</h1>

    <p>API routes to manage the categories.</p>

            <h2 id="variants-GETapi-variants">Variant List</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the list of variants from the records.
If unauthenticated, returns a 401 Unauthenticated response.</p>

<span id="example-requests-GETapi-variants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/variants" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/variants"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-variants">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;results&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Medium Sized&quot;,
                &quot;acronym&quot;: &quot;M&quot;
            }
        ],
        &quot;current_page&quot;: 1,
        &quot;total&quot;: 1,
        &quot;from&quot;: 1,
        &quot;to&quot;: 1,
        &quot;per_page&quot;: 15,
        &quot;last_page&quot;: 1,
        &quot;path&quot;: &quot;http://127.0.0.1:8000/api/variants&quot;,
        &quot;first_page_url&quot;: &quot;http://127.0.0.1:8000/api/variants?page=1&quot;,
        &quot;last_page_url&quot;: &quot;http://127.0.0.1:8000/api/variants?page=1&quot;,
        &quot;next_page_url&quot;: null,
        &quot;prev_page_url&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-variants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-variants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-variants"></code></pre>
</span>
<span id="execution-error-GETapi-variants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-variants"></code></pre>
</span>
<form id="form-GETapi-variants" data-method="GET"
      data-path="api/variants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-variants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-variants"
                    onclick="tryItOut('GETapi-variants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-variants"
                    onclick="cancelTryOut('GETapi-variants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-variants" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/variants</code></b>
        </p>
                <p>
            <label id="auth-GETapi-variants" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-variants"
                                                                data-component="header"></label>
        </p>
                    <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                    <p>
                <b><code>search</code></b>&nbsp;&nbsp;<small>string</small>     <i>optional</i> &nbsp;
                <input type="text"
               name="search"
               data-endpoint="GETapi-variants"
               value=""
               data-component="query" hidden>
    <br>
<p>Filter the variants by name.</p>
            </p>
                    <p>
                <b><code>page</code></b>&nbsp;&nbsp;<small>integer</small>     <i>optional</i> &nbsp;
                <input type="number"
               name="page"
               data-endpoint="GETapi-variants"
               value=""
               data-component="query" hidden>
    <br>
<p>Go to specific page.</p>
            </p>
                </form>

            <h2 id="variants-GETapi-variants--id-">Show Variant</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to fetch a Variant by ID.
If the variant exists, the response will return the fetched variant with 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-GETapi-variants--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/variants/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/variants/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-variants--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;The variant doesn't exist.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;result&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;Medium&quot;,
        &quot;acronym&quot;: &quot;M&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-variants--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-variants--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-variants--id-"></code></pre>
</span>
<span id="execution-error-GETapi-variants--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-variants--id-"></code></pre>
</span>
<form id="form-GETapi-variants--id-" data-method="GET"
      data-path="api/variants/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-variants--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-variants--id-"
                    onclick="tryItOut('GETapi-variants--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-variants--id-"
                    onclick="cancelTryOut('GETapi-variants--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-variants--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/variants/{id}</code></b>
        </p>
                <p>
            <label id="auth-GETapi-variants--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="GETapi-variants--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="GETapi-variants--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Variant ID</p>
            </p>
                    </form>

            <h2 id="variants-POSTapi-variants">Create Variant</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and create a variant based on the value from the request.</p>
<p>If the value are valid the variant will be created and returns a 200 OK response.
Otherwise, the request will fail and return a 422 Unprocessable Content response.</p>

<span id="example-requests-POSTapi-variants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/variants" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": null,
    \"acronym\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/variants"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": null,
    "acronym": null
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-variants">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;The name field is required.&quot;
    ],
    &quot;acronym&quot;: [
        &quot;The acronym field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The variant was created.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-variants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-variants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-variants"></code></pre>
</span>
<span id="execution-error-POSTapi-variants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-variants"></code></pre>
</span>
<form id="form-POSTapi-variants" data-method="POST"
      data-path="api/variants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-variants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-variants"
                    onclick="tryItOut('POSTapi-variants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-variants"
                    onclick="cancelTryOut('POSTapi-variants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-variants" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/variants</code></b>
        </p>
                <p>
            <label id="auth-POSTapi-variants" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="POSTapi-variants"
                                                                data-component="header"></label>
        </p>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="POSTapi-variants"
               value=""
               data-component="body" hidden>
    <br>
<p>The name of variant.</p>
        </p>
                <p>
            <b><code>acronym</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="acronym"
               data-endpoint="POSTapi-variants"
               value=""
               data-component="body" hidden>
    <br>
<p>The acronym of variant.</p>
        </p>
        </form>

            <h2 id="variants-PUTapi-variants--id-">Update Variant</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to validate and update an existing Variant based on the value of request.
If the validation is successful, the variant will be updated and return a 200 OK response.
Otherwise will return the validation message along with 422 Unprocessable Content response.</p>

<span id="example-requests-PUTapi-variants--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/variants/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": null,
    \"acronym\": null
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/variants/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": null,
    "acronym": null
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-variants--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{&quot;error&quot; =&gt; &quot;The variant doesn't exist.&quot;}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Unprocessable Content):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;name&quot;: [
        &quot;The name field is required.&quot;
    ],
    &quot;acronym&quot;: [
        &quot;The acronym field is required.&quot;
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;The variant was updated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-variants--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-variants--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-variants--id-"></code></pre>
</span>
<span id="execution-error-PUTapi-variants--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-variants--id-"></code></pre>
</span>
<form id="form-PUTapi-variants--id-" data-method="PUT"
      data-path="api/variants/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-variants--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-variants--id-"
                    onclick="tryItOut('PUTapi-variants--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-variants--id-"
                    onclick="cancelTryOut('PUTapi-variants--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-variants--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/variants/{id}</code></b>
        </p>
                <p>
            <label id="auth-PUTapi-variants--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="PUTapi-variants--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="PUTapi-variants--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Variant ID</p>
            </p>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <p>
            <b><code>name</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="name"
               data-endpoint="PUTapi-variants--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The name of variant.</p>
        </p>
                <p>
            <b><code>acronym</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
                <input type="text"
               name="acronym"
               data-endpoint="PUTapi-variants--id-"
               value=""
               data-component="body" hidden>
    <br>
<p>The acronym of variant.</p>
        </p>
        </form>

            <h2 id="variants-DELETEapi-variants--id-">Delete Variant</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Attempt to delete a variant based on ID.
If the variant exists, it will delete the variant and return 200 OK response.
Otherwise will return a 404 Not Found response.</p>

<span id="example-requests-DELETEapi-variants--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/variants/" \
    --header "Authorization: Bearer {YOUR_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/variants/"
);

const headers = {
    "Authorization": "Bearer {YOUR_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-variants--id-">
            <blockquote>
            <p>Example response (401, Unauthorized):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Unathenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Not Found):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;message&quot;,
    &quot;message&quot;: &quot;The variant doesn't exist..&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500, Internal Server Error):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;message&quot;: &quot;Something went wrong. Try again.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, OK):</p>
        </blockquote>
                <pre>

<code class="language-json">{
    &quot;status&quot;: &quot;success&quot;,
    &quot;message&quot;: &quot;The variant has been deleted.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-variants--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-variants--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-variants--id-"></code></pre>
</span>
<span id="execution-error-DELETEapi-variants--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-variants--id-"></code></pre>
</span>
<form id="form-DELETEapi-variants--id-" data-method="DELETE"
      data-path="api/variants/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      data-headers='{"Authorization":"Bearer {YOUR_TOKEN}","Content-Type":"application\/json","Accept":"application\/json"}'
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-variants--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-variants--id-"
                    onclick="tryItOut('DELETEapi-variants--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-variants--id-"
                    onclick="cancelTryOut('DELETEapi-variants--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-variants--id-" hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/variants/{id}</code></b>
        </p>
                <p>
            <label id="auth-DELETEapi-variants--id-" hidden>Authorization header:
                <b><code>Bearer </code></b><input type="text"
                                                                name="Authorization"
                                                                data-prefix="Bearer "
                                                                data-endpoint="DELETEapi-variants--id-"
                                                                data-component="header"></label>
        </p>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <p>
                <b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
                <input type="number"
               name="id"
               data-endpoint="DELETEapi-variants--id-"
               value=""
               data-component="url" hidden>
    <br>
<p>Variant ID</p>
            </p>
                    </form>

    

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
