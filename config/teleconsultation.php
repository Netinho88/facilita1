<?php

return [
    'video_provider' => env('TELECONSULT_VIDEO_PROVIDER', 'jitsi'),
    'video_base_url' => env('TELECONSULT_VIDEO_BASE_URL', 'https://meet.jit.si'),
    'video_secret' => env('TELECONSULT_VIDEO_SECRET', env('APP_KEY')),
    'room_token_ttl_minutes' => (int) env('TELECONSULT_TOKEN_TTL_MINUTES', 30),
    'room_grace_minutes_after_end' => (int) env('TELECONSULT_ROOM_GRACE_MINUTES', 10),
];

