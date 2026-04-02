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
            'type'             => 'required|in:url,text,email,phone,sms,wifi,vcard,location,whatsapp,instagram,twitter',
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

    private function formatVcard(Request $request): string
    {
        $name    = $request->input('vcard_name', '');
        $phone   = $request->input('vcard_phone', '');
        $email   = $request->input('vcard_email', '');
        $org     = $request->input('vcard_organization', '');
        $title   = $request->input('vcard_title', '');
        $website = $request->input('vcard_website', '');
        $address = $request->input('vcard_address', '');

        $vcard  = "BEGIN:VCARD\nVERSION:3.0\nFN:{$name}\n";
        if ($phone)   $vcard .= "TEL:{$phone}\n";
        if ($email)   $vcard .= "EMAIL:{$email}\n";
        if ($org)     $vcard .= "ORG:{$org}\n";
        if ($title)   $vcard .= "TITLE:{$title}\n";
        if ($website) $vcard .= "URL:{$website}\n";
        if ($address) $vcard .= "ADR:;;{$address};;;;\n";
        $vcard .= "END:VCARD";
        return $vcard;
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
}
