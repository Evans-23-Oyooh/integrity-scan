<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ImageConverterController extends Controller
{
    private const MAX_DIMENSIONS = 5000;
    private const MAX_MEGAPIXELS = 25000000; // 25MP (reduced from 50MP for better memory management)
    private const MEMORY_BUFFER = 10 * 1024 * 1024; // 10MB buffer
    private const CACHE_TTL = 86400; // 24 hours
    private const CACHE_PREFIX = 'image_convert:';

    public function __construct()
    {
        // Rate limiting is applied in routes
    }

    public function index()
    {
        return view('features.image-converter');
    }

    public function convert(Request $request)
    {
        $request->validate([
            'image'     => 'required|file|mimes:jpg,jpeg,png,gif,webp,bmp|max:10240',
            'action'    => 'required|in:convert,resize,compress,watermark,grayscale,flip,rotate',
            'format'    => 'nullable|in:jpg,png,webp,gif',
            'width'     => 'nullable|integer|min:1|max:' . self::MAX_DIMENSIONS,
            'height'    => 'nullable|integer|min:1|max:' . self::MAX_DIMENSIONS,
            'quality'   => 'nullable|integer|min:1|max:100',
            'watermark' => 'nullable|string|max:100',
            'angle'     => 'nullable|integer|in:90,180,270',
        ]);

        if (!extension_loaded('gd')) {
            return back()->with('error', 'Image processing requires the GD extension. Please enable extension=gd in php.ini.');
        }

        $file    = $request->file('image');
        $action  = $request->input('action');
        $format  = $request->input('format', 'jpg');
        $quality = (int) $request->input('quality', 85);
        $mime    = $file->getMimeType();
        $path    = $file->getRealPath();

        // Validate MIME type
        if (!$this->isValidMimeType($mime)) {
            return back()->with('error', 'Invalid image format. Supported: JPG, PNG, GIF, WEBP, BMP.');
        }

        // Load image based on mime type
        $src = $this->loadImage($path, $mime);
        if (!$src) {
            Log::warning('Image load failed', ['mime' => $mime, 'file' => $file->getClientOriginalName()]);
            return back()->with('error', 'Could not read the image file. Ensure it is a valid ' . strtoupper($mime) . ' image.');
        }

        $w = imagesx($src);
        $h = imagesy($src);

        // Check dimensions
        if ($w * $h > self::MAX_MEGAPIXELS) {
            imagedestroy($src);
            return back()->with('error', 'Image too large. Maximum ' . (self::MAX_MEGAPIXELS / 1000000) . 'MP allowed.');
        }

        // Check memory before processing
        if (!$this->checkMemory($w, $h)) {
            imagedestroy($src);
            return back()->with('error', 'Image too large for current server memory. Try a smaller image.');
        }

        // Process image
        $src = $this->processImage($src, $action, $request, $w, $h, $format);
        if (!$src) {
            return back()->with('error', 'Failed to process image. Please try again.');
        }

        // Generate output
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename     = $originalName . '_' . $action . '.' . $format;

        $imageData = $this->generateOutput($src, $format, $quality);
        imagedestroy($src);

        if (!$imageData) {
            return back()->with('error', 'Failed to generate output image.');
        }

        $contentType = $this->getContentType($format);

        // Log conversion
        Log::info('Image converted', [
            'action' => $action,
            'format' => $format,
            'original_size' => $file->getSize(),
            'output_size' => strlen($imageData),
            'user_id' => auth()->id(),
        ]);

        return response($imageData)
            ->header('Content-Type', $contentType)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    private function isValidMimeType(string $mime): bool
    {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp'];
        return in_array($mime, $allowed, true);
    }

    private function loadImage(string $path, string $mime)
    {
        return match (true) {
            str_contains($mime, 'png')  => imagecreatefrompng($path),
            str_contains($mime, 'gif')  => imagecreatefromgif($path),
            str_contains($mime, 'webp') => imagecreatefromwebp($path),
            str_contains($mime, 'bmp')  => imagecreatefrombmp($path),
            default                     => imagecreatefromjpeg($path),
        };
    }

    private function checkMemory(int $width, int $height): bool
    {
        // More lenient memory check: allow up to 80% of available memory
        $memoryNeeded = ($width * $height * 4) + self::MEMORY_BUFFER;
        $memoryLimit = $this->getMemoryLimitBytes();
        $memoryUsed = memory_get_usage(true);
        $availableMemory = $memoryLimit - $memoryUsed;
        
        // Allow if needed memory is less than 80% of available
        return $memoryNeeded < ($availableMemory * 0.8);
    }

    private function getMemoryLimitBytes(): int
    {
        $limit = ini_get('memory_limit');
        if ($limit === '-1') return PHP_INT_MAX;
        
        // Convert to bytes
        $value = (int) $limit;
        $unit = strtoupper(substr($limit, -1));
        
        return match ($unit) {
            'G' => $value * 1024 * 1024 * 1024,
            'M' => $value * 1024 * 1024,
            'K' => $value * 1024,
            default => $value,
        };
    }

    private function processImage($src, string $action, Request $request, int $w, int $h, string $format)
    {
        try {
            switch ($action) {
                case 'resize':
                    return $this->resizeImage($src, $request, $w, $h, $format);
                case 'grayscale':
                    imagefilter($src, IMG_FILTER_GRAYSCALE);
                    return $src;
                case 'flip':
                    imageflip($src, IMG_FLIP_HORIZONTAL);
                    return $src;
                case 'rotate':
                    return $this->rotateImage($src, $request);
                case 'watermark':
                    return $this->addWatermark($src, $request, $w, $h);
                case 'compress':
                case 'convert':
                default:
                    return $src;
            }
        } catch (\Exception $e) {
            Log::error('Image processing error', ['action' => $action, 'error' => $e->getMessage()]);
            return null;
        }
    }

    private function resizeImage($src, Request $request, int $w, int $h, string $format)
    {
        $newW = (int) $request->input('width', $w);
        $newH = (int) $request->input('height', $h);

        if (!$request->filled('width'))  $newW = (int) ($w * $newH / $h);
        if (!$request->filled('height')) $newH = (int) ($h * $newW / $w);

        $dst = imagecreatetruecolor($newW, $newH);
        $this->preserveTransparency($dst, $format);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
        imagedestroy($src);

        return $dst;
    }

    private function rotateImage($src, Request $request)
    {
        $angle = (int) $request->input('angle', 90);
        $rotated = imagerotate($src, -$angle, 0);
        imagedestroy($src);
        return $rotated;
    }

    private function addWatermark($src, Request $request, int $w, int $h)
    {
        $text = $request->input('watermark', 'IntegrityScan');
        $color = imagecolorallocatealpha($src, 255, 255, 255, 60);
        $fontSize = max(3, (int)($w / 100));
        imagestring($src, $fontSize, (int)($w / 2) - (strlen($text) * 4), (int)($h / 2), $text, $color);
        return $src;
    }

    private function preserveTransparency($image, string $format): void
    {
        if (in_array($format, ['png', 'gif', 'webp'])) {
            imagealphablending($image, false);
            imagesavealpha($image, true);
            $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
            imagefill($image, 0, 0, $transparent);
        }
    }

    private function generateOutput($src, string $format, int $quality): ?string
    {
        ob_start();
        try {
            match ($format) {
                'png'  => imagepng($src),
                'gif'  => imagegif($src),
                'webp' => imagewebp($src, null, min($quality, 90)),
                default => imagejpeg($src, null, min($quality, 90)),
            };
            return ob_get_clean();
        } catch (\Exception $e) {
            ob_end_clean();
            Log::error('Image output generation failed', ['format' => $format, 'error' => $e->getMessage()]);
            return null;
        }
    }

    private function getContentType(string $format): string
    {
        return match ($format) {
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };
    }
}
