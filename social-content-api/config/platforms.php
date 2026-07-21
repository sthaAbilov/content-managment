<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Platform integration settings
    |--------------------------------------------------------------------------
    |
    | Per-platform OAuth scopes, socialite driver names, token endpoints and
    | publishing limits. Publishing limits are consumed by PlatformValidator
    | (Phase 3); OAuth settings are used from Phase 1.
    |
    */

    'token_expiry_warning_days' => 7,
    'token_refresh_window_hours' => 24,

    'youtube' => [
        'driver' => 'google',
        'scopes' => [
            'openid',
            'profile',
            'email',
            'https://www.googleapis.com/auth/youtube.upload',
            'https://www.googleapis.com/auth/youtube.readonly',
        ],
        // Google only issues a refresh token with these params
        'redirect_params' => ['access_type' => 'offline', 'prompt' => 'consent'],
        'token_endpoint' => 'https://oauth2.googleapis.com/token',
    ],

    'tiktok' => [
        'driver' => 'tiktok',
        'scopes' => [
            'user.info.basic',
            'video.upload',
            'video.publish',
        ],
        'redirect_params' => [],
        'token_endpoint' => 'https://open.tiktokapis.com/v2/oauth/token/',
    ],

    // Phase 7
    'instagram' => null,
    'facebook' => null,

];
