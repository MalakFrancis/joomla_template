<?php
/**
 * r9_image.php
 * Road9 Media — Image Resize & WebP Converter
 *
 * Returns a URL to an optimized image.
 * Resizes and converts to WebP on first call, caches for subsequent calls.
 *
 * Setup: require_once __DIR__ . '/r9_image.php'; in template index.php
 *
 * Usage:
 *   $img = optimize_img($images->image_intro, 'webp', 400);
 *   <img src="<?php echo $img; ?>" loading="lazy">
 */

defined('_JEXEC') or die;

function optimize_img($src, $format = 'webp', $width = 0, $height = null, $quality = 80)
{
    if (empty($src)) {
        return '';
    }

    $originalSrc = $src;

    // ── Resolve to filesystem path ──────────────────────────────────
    // Joomla image fields return paths like:
    //   "images/articles/photo.jpg"           (relative, no leading slash)
    //   "/images/articles/photo.jpg"          (absolute path)
    //   "https://road9media.com/images/..."   (full URL)

    // Strip full URL to path
    if (strpos($src, '://') !== false) {
        $parsed = parse_url($src);
        $src = isset($parsed['path']) ? $parsed['path'] : $src;
    }

    // Strip Joomla base path if present (e.g. "/subfolder")
    $base = JUri::root(true);
    if (!empty($base) && $base !== '/' && strpos($src, $base) === 0) {
        $src = substr($src, strlen($base));
    }

    // Clean up: remove leading slash for consistent handling
    $relativePath = ltrim($src, '/');

    // Build absolute filesystem path
    $srcPath = JPATH_ROOT . '/' . $relativePath;

    // Source doesn't exist — return original unchanged
    if (!file_exists($srcPath)) {
        return $originalSrc;
    }

    // ── Skip unsupported formats ────────────────────────────────────
    $ext = strtolower(pathinfo($srcPath, PATHINFO_EXTENSION));
    if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'))) {
        return $originalSrc;
    }

    // ── Output format ───────────────────────────────────────────────
    $format = strtolower($format);
    if (!in_array($format, array('webp', 'jpg', 'jpeg', 'png'))) {
        $format = 'webp';
    }
    $outExt = ($format === 'jpeg') ? 'jpg' : $format;

    // ── Check GD support ────────────────────────────────────────────
    if (!function_exists('imagecreatetruecolor')) {
        return $originalSrc;
    }
    if ($format === 'webp' && !function_exists('imagewebp')) {
        return $originalSrc;
    }

    // ── Cache directory ─────────────────────────────────────────────
    $cacheDir = JPATH_ROOT . '/templates/r9/cache/images';
    if (!is_dir($cacheDir)) {
        if (!@mkdir($cacheDir, 0755, true)) {
            return $originalSrc;
        }
    }

    // Hash includes source path, dimensions, quality, format, and file modification time
    $hash = md5($srcPath . '|' . $width . '|' . $height . '|' . $quality . '|' . $format . '|' . filemtime($srcPath));
    $cacheName = $hash . '.' . $outExt;
    $cachePath = $cacheDir . '/' . $cacheName;

    // Build the URL that will be used in HTML
    $cacheUrl = JUri::root(true) . '/templates/r9/cache/images/' . $cacheName;
    // If JUri::root(true) is empty (site at root), ensure we have a leading slash
    if (strpos($cacheUrl, '/') !== 0) {
        $cacheUrl = '/' . $cacheUrl;
    }

    // ── Return cached if exists ─────────────────────────────────────
    if (file_exists($cachePath)) {
        return $cacheUrl;
    }

    // ── Load source ─────────────────────────────────────────────────
    $source = null;
    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $source = @imagecreatefromjpeg($srcPath);
            break;
        case 'png':
            $source = @imagecreatefrompng($srcPath);
            break;
        case 'gif':
            $source = @imagecreatefromgif($srcPath);
            break;
        case 'webp':
            $source = @imagecreatefromwebp($srcPath);
            break;
        case 'bmp':
            if (function_exists('imagecreatefrombmp')) {
                $source = @imagecreatefrombmp($srcPath);
            }
            break;
    }

    if (!$source) {
        return $originalSrc;
    }

    // ── Calculate dimensions ────────────────────────────────────────
    $origW = imagesx($source);
    $origH = imagesy($source);

    if ($width <= 0) {
        $width = $origW;
    }
    if ($height === null || $height <= 0) {
        $height = (int) round(($width / $origW) * $origH);
    }

    // Don't upscale
    if ($width > $origW) {
        $ratio  = $origW / $width;
        $width  = $origW;
        $height = (int) round($origH);
    }

    // ── Resize ──────────────────────────────────────────────────────
    $resized = imagecreatetruecolor($width, $height);

    // Transparency for PNG/GIF
    if (in_array($ext, array('png', 'gif')) || $format === 'png') {
        imagepalettetotruecolor($resized);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $trans = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $width, $height, $trans);
        imagealphablending($resized, true);
    }

    imagecopyresampled($resized, $source, 0, 0, 0, 0, $width, $height, $origW, $origH);
    imagedestroy($source);

    // ── Save ────────────────────────────────────────────────────────
    $ok = false;
    switch ($format) {
        case 'webp':
            $ok = @imagewebp($resized, $cachePath, $quality);
            break;
        case 'jpg':
        case 'jpeg':
            $ok = @imagejpeg($resized, $cachePath, $quality);
            break;
        case 'png':
            $ok = @imagepng($resized, $cachePath, (int) round((100 - $quality) / 11.1));
            break;
    }

    imagedestroy($resized);

    return ($ok && file_exists($cachePath)) ? $cacheUrl : $originalSrc;
}

/**
 * Clear all cached optimized images.
 * @return int Number of files deleted
 */
function optimize_img_clear_cache()
{
    $dir = JPATH_ROOT . '/templates/r9/cache/images';
    $n = 0;
    if (is_dir($dir)) {
        foreach (glob($dir . '/*.*') as $f) {
            if (@unlink($f)) $n++;
        }
    }
    return $n;
}
