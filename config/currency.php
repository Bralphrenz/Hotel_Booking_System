<?php

return [
    // USD to PHP exchange rate (multiply USD amount by this to get PHP)
    'exchange_rate' => env('USD_TO_PHP', 56.00),
    'symbol' => env('CURRENCY_SYMBOL', '₱'),
];
