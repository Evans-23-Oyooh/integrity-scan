<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortenedUrl;
use Illuminate\Support\Str;

class URLShortenerController extends Controller
{
    public function index()
    {
        $recentUrls = ShortenedUrl::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('features.url-shortener', compact('recentUrls'));
    }

    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url|max:2048',
            'custom_alias' => 'nullable|alpha_dash|min:3|max:50|unique:shortened_urls,custom_alias',
            'expires_in' => 'nullable|integer|min:1|max:365'
        ]);

        $shortCode = $this->generateShortCode();
        $expiresAt = null;

        if ($request->filled('expires_in')) {
            $expiresAt = now()->addDays((int) $request->expires_in);
        }

        $shortenedUrl = ShortenedUrl::create([
            'user_id' => auth()->id(),
            'original_url' => $request->url,
            'short_code' => $shortCode,
            'custom_alias' => $request->custom_alias,
            'expires_at' => $expiresAt
        ]);

        return view('features.url-shortener-result', [
            'original_url' => $request->url,
            'short_url' => $shortenedUrl->getShortUrl(),
            'short_code' => $shortenedUrl->custom_alias ?? $shortenedUrl->short_code,
            'expires_at' => $expiresAt,
            'shortened_url' => $shortenedUrl
        ]);
    }

    public function redirect($code)
    {
        $shortenedUrl = ShortenedUrl::where('short_code', $code)
            ->orWhere('custom_alias', $code)
            ->firstOrFail();

        if ($shortenedUrl->isExpired()) {
            abort(410, 'This short URL has expired.');
        }

        $shortenedUrl->incrementClicks();

        return redirect($shortenedUrl->original_url);
    }

    private function generateShortCode()
    {
        do {
            $code = Str::random(6);
        } while (ShortenedUrl::where('short_code', $code)->exists());

        return $code;
    }
}
