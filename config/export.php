<?php

return [
    // Expiration (in minutes) for signed download URLs generated after an export completes.
    // Shorter TTL improves security; longer TTL can improve UX. Adjust via .env:
    //   EXPORT_SIGNED_URL_TTL=15
    'signed_url_ttl' => env('EXPORT_SIGNED_URL_TTL', 10),
];
