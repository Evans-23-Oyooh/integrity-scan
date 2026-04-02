<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\ShortenedUrl;
use App\Services\URLShortener;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ToolsAPIController extends Controller
{
    private URLShortener $shortener;
    
    public function __construct()
    {
        $this->shortener = new URLShortener();
    }
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // URL SHORTENER APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    /**
     * POST /api/v1/tools/url-shortener/shorten
     * Shorten a URL
     */
    public function shortenUrl(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'url' => 'required|url|max:2048',
            'custom_slug' => 'sometimes|string|min:3|max:50',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $result = $this->shortener->shorten(
                $request->input('url'),
                $request->input('custom_slug')
            );
            
            return response()->json([
                'success' => true,
                'data' => $result,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
    
    /**
     * GET /api/v1/tools/url-shortener/{code}
     * Expand short URL
     */
    public function expandUrl($code)
    {
        $result = $this->shortener->expand($code);
        
        if (!$result) {
            return response()->json(['success' => false, 'error' => 'URL not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
    
    /**
     * GET /api/v1/tools/url-shortener
     * List all shortened URLs
     */
    public function listUrls(Request $request)
    {
        $urls = $this->shortener->getUserUrls();
        
        return response()->json([
            'success' => true,
            'data' => $urls,
            'total' => count($urls),
        ]);
    }
    
    /**
     * DELETE /api/v1/tools/url-shortener/{code}
     * Delete shortened URL
     */
    public function deleteUrl($code)
    {
        $deleted = $this->shortener->delete($code);
        
        if (!$deleted) {
            return response()->json(['success' => false, 'error' => 'URL not found'], 404);
        }
        
        return response()->json(['success' => true, 'message' => 'URL deleted']);
    }
    
    /**
     * GET /api/v1/public/url/{code}
     * Public URL redirect (no auth required)
     */
    public function publicExpandUrl($code)
    {
        $result = $this->shortener->expand($code);
        
        if (!$result) {
            return response()->json(['success' => false, 'error' => 'URL not found'], 404);
        }
        
        return redirect()->to($result['long_url']);
    }
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // QR GENERATOR APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    /**
     * POST /api/v1/tools/qr-generator/generate
     * Generate QR code
     */
    public function generateQR(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|string|max:2048',
            'size' => 'sometimes|integer|min:100|max:1000',
            'format' => 'sometimes|in:png,svg,eps',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $data = $request->input('data');
            $size = $request->input('size', 300);
            $format = $request->input('format', 'png');
            
            // Generate QR code
            $qrCode = QrCode::format($format)
                ->size($size)
                ->generate($data);
            
            // Save to storage
            $filename = 'qr_' . uniqid() . '.' . $format;
            $path = 'qr-codes/' . auth()->id() . '/' . $filename;
            
            \Illuminate\Support\Facades\Storage::disk('public')->put($path, $qrCode);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'filename' => $filename,
                    'url' => \Illuminate\Support\Facades\Storage::disk('public')->url($path),
                    'data' => $data,
                    'size' => $size,
                    'format' => $format,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/tools/qr-generator/{id}
     * Get QR code
     */
    public function getQR($id)
    {
        // TODO: Implement QR code retrieval from database
        return response()->json(['success' => false, 'error' => 'Not implemented'], 501);
    }
    
    /**
     * GET /api/v1/tools/qr-generator
     * List all QR codes
     */
    public function listQRs(Request $request)
    {
        // TODO: Implement QR code listing
        return response()->json([
            'success' => true,
            'data' => [],
        ]);
    }
    
    /**
     * DELETE /api/v1/tools/qr-generator/{id}
     * Delete QR code
     */
    public function deleteQR($id)
    {
        // TODO: Implement QR code deletion
        return response()->json(['success' => true, 'message' => 'QR code deleted']);
    }
}
