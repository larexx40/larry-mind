<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Handle image URLs for seeding and uploads
     */
    public static function handleImageUrl(?string $imageUrl): string
    {
        if (!$imageUrl) {
            return '';
        }

        // If it's already a full URL (starts with http/https), return as-is
        if (str_starts_with($imageUrl, 'http://') || str_starts_with($imageUrl, 'https://')) {
            return $imageUrl;
        }

        // If it's a placeholder URL, return as-is
        if (str_contains($imageUrl, 'placeholder.com')) {
            return $imageUrl;
        }

        // Otherwise, assume it's a relative path and prepend with https://
        // Also ensure proper encoding
        return 'https://' . ltrim($imageUrl, '/');
    }
}
