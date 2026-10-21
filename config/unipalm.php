<?php

return [

    'base_url' => rtrim(env('UNIPALM_API_URL', 'http://v2-unipalm.test'), '/'),

    'api_key' => env('UNIPALM_API_KEY'),

    'mes_usines_url' => env('VERIF_MES_USINES_URL'),

    'mes_tickets_url' => env('VERIF_MES_TICKETS_URL'),

    'agents_url' => env('VERIF_AGENTS_URL'),

    'vehicules_url' => env('VERIF_VEHICULES_URL'),

];
