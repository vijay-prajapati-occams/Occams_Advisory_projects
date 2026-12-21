<?php

return [
    // Filesystem disk for the media library: "public" locally, "s3" (any S3-compatible store) in production.
    'disk' => env('MEDIA_DISK', 'public'),

    // Responsive WebP variants generated for every raster upload (never upscaled).
    'variant_widths' => [480, 960, 1600],
    'variant_quality' => 78,

    // Upload limits (kilobytes).
    'max_image_kb' => 12 * 1024,
    'max_video_kb' => 80 * 1024,

    // Longest edge kept for originals; larger uploads are scaled down on arrival.
    'max_dimension' => 3200,

    'image_mimes' => ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/svg+xml'],
    'video_mimes' => ['video/mp4', 'video/webm'],

    // Hosts allowed for embedded videos (page builder + package video URL).
    'video_hosts' => ['youtube.com', 'www.youtube.com', 'youtu.be', 'vimeo.com', 'player.vimeo.com'],
];
