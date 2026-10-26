<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Browser migration token
    |--------------------------------------------------------------------------
    |
    | Shared hosting without terminal access can execute pending migrations via
    | the dedicated deployment route. Keep this value secret and rotate it once
    | a deployment is complete.
    |
    */
    'migrate_key' => env('DEPLOY_MIGRATE_KEY'),

    // Lokasi executable npm di hosting. Umumnya cukup "npm".
    'npm_binary' => env('DEPLOY_NPM_BINARY', 'npm'),
];
