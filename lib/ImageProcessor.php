<?php

declare(strict_types=1);

function resizeAndSaveImage(array $file, string $destinationPath, int $maxWidth = 1000, int $maxHeight = 1000): string
{
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Invalid uploaded file.');
    }

    $mime = mime_content_type($file['tmp_name']);
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowed, true)) {
        throw new RuntimeException('Unsupported image format.');
    }

    if (class_exists(Imagick::class)) {
        $image = new Imagick($file['tmp_name']);
        $image->thumbnailImage($maxWidth, $maxHeight, true, true);
        $ext = $image->getImageFormat() === 'PNG' ? 'png' : 'jpg';
        $fileName = uniqid('product_', true) . '.' . $ext;
        $fullPath = rtrim($destinationPath, '/') . '/' . $fileName;
        $image->writeImage($fullPath);
        $image->clear();

        return $fileName;
    }

    if (!function_exists('imagecreatefromjpeg')) {
        throw new RuntimeException('No image library found (Imagick/GD).');
    }

    [$width, $height] = getimagesize($file['tmp_name']);
    $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
    $newWidth = (int) ($width * $ratio);
    $newHeight = (int) ($height * $ratio);

    $src = match ($mime) {
        'image/png' => imagecreatefrompng($file['tmp_name']),
        'image/webp' => imagecreatefromwebp($file['tmp_name']),
        default => imagecreatefromjpeg($file['tmp_name']),
    };

    $dst = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    $fileName = uniqid('product_', true) . '.jpg';
    $fullPath = rtrim($destinationPath, '/') . '/' . $fileName;
    imagejpeg($dst, $fullPath, 85);

    imagedestroy($src);
    imagedestroy($dst);

    return $fileName;
}
