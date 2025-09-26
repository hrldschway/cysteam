<?php

return [
  // Branding
  'name' => env('COMPANY', env('APP_NAME', 'Business System')),
  'logo' => env('COMPANY_LOGO', '/images/logo/SprintyDigital.png'),
  'icon' => env('COMPANY_ICON', '/images/logo/SD/cysteam_fav_icon.png'),
  'receipt_logo' => env('COMPANY_RECEIPT_LOGO', env('COMPANY_LOGO', '/images/logo/SprintyDigital.png')),

  // Receipts
  'receipt_font_weight_bold' => env('RECEIPT_FONT_WEIGHT_BOLD', 'font-weight-bold'),
  'receipt_font_weight_bolder' => env('RECEIPT_FONT_WEIGHT_BOLDER', 'font-weight-bolder'),
  'receipt_footer_message' => env('RECEIPT_FOOTER_MESSAGE', ''),
  'receipt_mid_logo' => (bool) env('RECEIPT_MID_LOGO', false),
  'receipt_authorized_signatures' => (bool) env('RECEIPT_AUTHORIZED_SIGNATURES', false),

  // Commerce options
  'item_discount' => (int) env('ITEM_DISCOUNT', 0),
  'cart_discount' => (int) env('CART_DISCOUNT', 0),

  // Finance
  'tax' => env('TAX', 0),
  'vatable' => (int) env('VATABLE', 0),

  // Integrations
  'uploadcare_public_key' => env('UPLOAD_CARE_PUBLIC_KEY'),
];
