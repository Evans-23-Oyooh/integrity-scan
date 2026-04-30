<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f3f4f6;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f3f4f6; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 30px 40px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 700;">
                                <i style="font-style: normal;">📰</i> New Blog Post
                            </h1>
                            <p style="margin: 8px 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">IntegrityScan Newsletter</p>
                        </td>
                    </tr>

                    <!-- Featured Image -->
                    @if($post->featured_image)
                    <tr>
                        <td style="padding: 0;">
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" style="width: 100%; height: auto; display: block;">
                        </td>
                    </tr>
                    @endif

                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px;">
                            <h2 style="margin: 0 0 16px; color: #1a1a1a; font-size: 22px; font-weight: 700; line-height: 1.3;">
                                {{ $post->title }}
                            </h2>

                            @if($post->excerpt)
                            <p style="margin: 0 0 24px; color: #6b7280; font-size: 15px; line-height: 1.6; font-style: italic; border-left: 3px solid #10b981; padding-left: 16px;">
                                {{ $post->excerpt }}
                            </p>
                            @endif

                            <div style="color: #374151; font-size: 14px; line-height: 1.7;">
                                {!! $post->content !!}
                            </div>

                            <!-- Attachments -->
                            @if($post->attachments && count($post->attachments) > 0)
                            <div style="margin-top: 30px; padding: 20px; background-color: #f9fafb; border-radius: 8px; border: 1px solid #e5e7eb;">
                                <h3 style="margin: 0 0 12px; color: #374151; font-size: 14px; font-weight: 600;">
                                    <i style="font-style: normal;">📎</i> Attachments
                                </h3>
                                @foreach($post->attachments as $attachment)
                                <div style="margin-bottom: 8px;">
                                    <a href="{{ asset('storage/' . $attachment['path']) }}" style="color: #10b981; text-decoration: none; font-size: 13px; font-weight: 500;">
                                        <i style="font-style: normal;">📄</i> {{ $attachment['name'] }}
                                    </a>
                                    <span style="color: #9ca3af; font-size: 12px; margin-left: 8px;">
                                        ({{ number_format($attachment['size'] / 1024, 1) }} KB)
                                    </span>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            <!-- Post Meta -->
                            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                                <p style="margin: 0; color: #9ca3af; font-size: 12px;">
                                    Published by {{ $post->user->name }} on {{ $post->published_at->format('F d, Y') }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px 40px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0 0 12px; color: #6b7280; font-size: 13px;">
                                Hi {{ $user->name }}, you're receiving this because you're a valued member of IntegrityScan.
                            </p>
                            <p style="margin: 0; color: #9ca3af; font-size: 12px;">
                                &copy; {{ date('Y') }} IntegrityScan. All rights reserved.
                            </p>
                            <p style="margin: 12px 0 0; color: #9ca3af; font-size: 11px;">
                                Powered by VLA-Softwares
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
