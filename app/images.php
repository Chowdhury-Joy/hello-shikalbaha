<?php
declare(strict_types=1);

const HS_MAX_IMAGE_BYTES = 8 * 1024 * 1024;

function upload_dir(string $kind): string
{
    $dir = storage_path('uploads/' . $kind);
    if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
        throw new RuntimeException('Cannot create ' . $dir);
    }
    return $dir;
}

/**
 * Takes raw image bytes, checks they are a real picture, shrinks to $maxSide and
 * re-saves as JPEG. Re-saving drops EXIF data such as GPS location.
 * Returns the JPEG bytes, or null if the bytes are not a usable picture.
 */
function normalize_image(string $bytes, int $maxSide = 1600): ?string
{
    if ($bytes === '' || strlen($bytes) > HS_MAX_IMAGE_BYTES) {
        return null;
    }
    $info = @getimagesizefromstring($bytes);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
        return null;
    }
    if (!function_exists('imagecreatefromstring')) {
        // No GD on this server: keep JPEGs as they are, refuse other types.
        return $info[2] === IMAGETYPE_JPEG ? $bytes : null;
    }
    $src = @imagecreatefromstring($bytes);
    if (!$src) {
        return null;
    }
    $w = imagesx($src);
    $h = imagesy($src);
    $scale = min(1, $maxSide / max($w, $h));
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));
    $dst = imagecreatetruecolor($nw, $nh);
    $white = imagecolorallocate($dst, 255, 255, 255);
    imagefill($dst, 0, 0, $white);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    ob_start();
    imagejpeg($dst, null, 82);
    $out = (string) ob_get_clean();
    imagedestroy($src);
    imagedestroy($dst);
    return $out !== '' ? $out : null;
}

/** data:image/jpeg;base64,... from the problem form -> JPEG bytes or null. */
function image_from_data_url(string $dataUrl): ?string
{
    if (!preg_match('#^data:image/(jpeg|png|webp);base64,([A-Za-z0-9+/=]+)$#', $dataUrl, $m)) {
        return null;
    }
    $raw = base64_decode($m[2], true);
    return $raw === false ? null : normalize_image($raw, 1600);
}

/** An uploaded $_FILES entry -> JPEG bytes or null. */
function image_from_upload(?array $file, int $maxSide = 1600): ?string
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }
    if ((int) $file['size'] > HS_MAX_IMAGE_BYTES) {
        return null;
    }
    return normalize_image((string) file_get_contents($file['tmp_name']), $maxSide);
}

function problem_photo_path(int $id, string $which): string
{
    return upload_dir('problems') . '/' . $id . '-' . ($which === 'after' ? 'after' : 'before') . '.jpg';
}

function person_photo_path(string $file): string
{
    return upload_dir('people') . '/' . basename($file);
}

/** Send a stored JPEG to the browser. */
function send_jpeg(string $path, bool $public): never
{
    if (!is_file($path)) {
        http_response_code(404);
        exit;
    }
    $mtime = filemtime($path) ?: time();
    $etag = '"' . md5($path . $mtime . filesize($path)) . '"';
    header('Content-Type: image/jpeg');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: ' . ($public ? 'public, max-age=86400' : 'private, no-store'));
    header('ETag: ' . $etag);
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);
        exit;
    }
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}
