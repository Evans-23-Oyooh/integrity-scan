<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QRGeneratorController extends Controller
{
    public function index()
    {
        return view('features.qr-generator');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'content'          => 'required|string|max:2048',
            'size'             => 'required|integer|min:100|max:1000',
            'type'             => 'required|in:url,text,email,phone,sms,wifi,vcard,location,mpesa,whatsapp,instagram,twitter',
            'fg_color'         => 'nullable|regex:/^[0-9A-Fa-f]{6}$/',
            'bg_color'         => 'nullable|regex:/^[0-9A-Fa-f]{6}$/',
            'error_correction' => 'nullable|in:L,M,Q,H',
            'format'           => 'nullable|in:png,svg,eps',
            'margin'           => 'nullable|integer|min:0|max:10',
        ]);

        $content         = $request->input('content');
        $size            = $request->input('size', 300);
        $type            = $request->input('type');
        $fgColor         = $request->input('fg_color', '000000');
        $bgColor         = $request->input('bg_color', 'ffffff');
        $errorCorrection = $request->input('error_correction', 'M');
        $format          = $request->input('format', 'png');
        $margin          = $request->input('margin', 1);

        $formattedContent = $this->formatContent($type, $content, $request);

        // Build QR Server API URL with all options
        $params = http_build_query([
            'size'             => "{$size}x{$size}",
            'data'             => $formattedContent,
            'color'            => $fgColor,
            'bgcolor'          => $bgColor,
            'ecc'              => $errorCorrection,
            'format'           => $format,
            'margin'           => $margin,
            'qzone'            => $margin,
        ]);

        $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?{$params}";

        // Also build a download URL
        $downloadUrl = $qrCodeUrl . '&download=1';

        return view('features.qr-generator-result', [
            'qr_code_url'       => $qrCodeUrl,
            'download_url'      => $downloadUrl,
            'content'           => $content,
            'formatted_content' => $formattedContent,
            'size'              => $size,
            'type'              => $type,
            'fg_color'          => $fgColor,
            'bg_color'          => $bgColor,
            'error_correction'  => $errorCorrection,
            'format'            => $format,
            'margin'            => $margin,
        ]);
    }

    private function formatContent(string $type, string $content, Request $request): string
    {
        return match ($type) {
            'url' => $this->formatUrl($content),
            'email' => $this->formatEmail($content, $request),
            'phone' => 'tel:' . preg_replace('/[^0-9+]/', '', $content),
            'sms' => $this->formatSms($content, $request),
            'wifi' => $this->formatWifi($request),
            'vcard' => $this->formatVcard($request),
            'location' => $this->formatLocation($content, $request),
            'mpesa' => $this->formatMpesa($content, $request),
            'whatsapp' => 'https://wa.me/' . preg_replace('/[^0-9]/', '', $content),
            'instagram' => 'https://instagram.com/' . ltrim($content, '@'),
            'twitter' => 'https://twitter.com/' . ltrim($content, '@'),
            default => $content,
        };
    }

    private function formatUrl(string $url): string
    {
        $url = trim($url);
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : 'https://example.com';
    }

    private function formatEmail(string $email, Request $request): string
    {
        $mailto  = "mailto:{$email}";
        $subject = $request->input('email_subject', '');
        $body    = $request->input('email_body', '');
        $parts   = [];
        if ($subject) $parts[] = 'subject=' . urlencode($subject);
        if ($body)    $parts[] = 'body=' . urlencode($body);
        return $parts ? $mailto . '?' . implode('&', $parts) : $mailto;
    }

    private function formatSms(string $phone, Request $request): string
    {
        $phone   = preg_replace('/[^0-9+]/', '', $phone);
        $message = $request->input('sms_message', '');
        return $message ? "sms:{$phone}?body=" . urlencode($message) : "sms:{$phone}";
    }

    private function formatWifi(Request $request): string
    {
        $ssid     = $request->input('wifi_ssid', '');
        $password = $request->input('wifi_password', '');
        $security = $request->input('wifi_security', 'WPA');
        $hidden   = $request->input('wifi_hidden', 'false');
        return "WIFI:T:{$security};S:{$ssid};P:{$password};H:{$hidden};;";
    }

    private function formatLocation(string $content, Request $request): string
    {
        $lat = $request->input('lat', '');
        $lng = $request->input('lng', '');
        if ($lat && $lng) {
            return "geo:{$lat},{$lng}";
        }
        return "geo:{$content}";
    }

    private function formatMpesa(string $content, Request $request): string
    {
        $till = preg_replace('/[^0-9]/', '', $content);
        if (!$till) {
            return 'https://example.com';
        }
        
        $amount = $request->input('mpesa_amount', '');
        $ref = $request->input('mpesa_ref', '');
        
        // Generate a URL that will trigger M-Pesa STK Push
        // Format: /mpesa/{till}?amount={amount}&ref={reference}
        $url = route('mpesa.qr', ['till' => $till]);
        
        if ($amount) {
            $cleanAmount = preg_replace('/[^0-9]/', '', $amount);
            $url .= '?amount=' . $cleanAmount;
        }
        
        if ($ref) {
            $cleanRef = substr(preg_replace('/[^a-zA-Z0-9]/', '', $ref), 0, 20);
            $url .= (strpos($url, '?') ? '&' : '?') . 'ref=' . $cleanRef;
        }
        
        return $url;
    }

    public function handleMpesaQR(Request $request, $till)
    {
        $till = preg_replace('/[^0-9]/', '', $till);
        $amount = $request->input('amount', '');
        $ref = $request->input('ref', '');
        
        // Return a page that triggers M-Pesa STK Push
        return view('features.mpesa-qr-handler', [
            'till' => $till,
            'amount' => $amount,
            'ref' => $ref,
        ]);
    }
}
