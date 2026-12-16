<?php

return [
    'admin_path' => trim((string) env('ADMIN_PATH', 'panel-snacker-8472'), '/') ?: 'panel-snacker-8472',
    'admin_username' => env('ADMIN_USERNAME', 'admin'),
    'admin_password' => env('ADMIN_PASSWORD', 'snacker123'),
    'imgbb_key' => env('IMGBB_API_KEY'),
    'cloudinary_cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'cloudinary_upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),
];
