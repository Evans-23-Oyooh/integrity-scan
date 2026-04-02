<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
        <meta name="description" content="IntegrityScan - AI-powered plagiarism detection, AI content detection, text summarization, and 15+ content analysis tools for students, creators, and professionals.">
        <meta name="keywords" content="plagiarism detector, AI detection, text summarization, content analysis, document checker, form builder, URL shortener, QR code generator">
        <meta name="author" content="VLA-Softwares">
        <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
        <meta name="theme-color" content="#10b981">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        
        <!-- Open Graph Tags -->
        <meta property="og:type" content="website">
        <meta property="og:title" content="IntegrityScan - AI-Powered Content Analysis Platform">
        <meta property="og:description" content="Detect plagiarism, analyze AI content, summarize text, and access 15+ powerful tools for content creators, students, and professionals.">
        <meta property="og:url" content="{{ config('app.url') }}">
        <meta property="og:site_name" content="IntegrityScan">
        <meta property="og:image" content="{{ asset('logo.png') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        
        <!-- Twitter Card Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="IntegrityScan - AI-Powered Content Analysis Platform">
        <meta name="twitter:description" content="Detect plagiarism, analyze AI content, summarize text, and access 15+ powerful tools.">
        <meta name="twitter:image" content="{{ asset('logo.png') }}">
        
        <!-- Canonical URL -->
        <link rel="canonical" href="{{ config('app.url') }}">
        
        <!-- Preconnect & DNS Prefetch -->
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
        <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
        
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        
        <title>IntegrityScan - AI-Powered Plagiarism Detection & Content Analysis</title>
        
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8f9fa; }
            
            .navbar-top {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                padding: 16px 24px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                position: sticky;
                top: 0;
                z-index: 1000;
            }
            
            .navbar-brand { color: white; font-weight: 700; font-size: 20px; text-decoration: none; display: flex; align-items: center; gap: 8px; }
            .navbar-brand i { color: white; }
            
            .nav-buttons { display: flex; gap: 12px; align-items: center; }
            .nav-btn {
                padding: 8px 20px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 600;
                font-size: 14px;
                transition: all 0.2s;
                border: 2px solid transparent;
            }
            .nav-btn-outline { color: white; border-color: rgba(255,255,255,0.3); }
            .nav-btn-outline:hover { background: rgba(255,255,255,0.1); border-color: white; }
            .nav-btn-solid { background: white; color: #059669; }
            .nav-btn-solid:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
            
            .container { max-width: 1200px; margin: 0 auto; padding: 40px 24px; }
            
            .hero-section { text-align: center; margin-bottom: 50px; }
            .hero-section h1 { font-size: 42px; font-weight: 700; color: #1a1a1a; margin-bottom: 16px; }
            .hero-section p { font-size: 18px; color: #666; max-width: 700px; margin: 0 auto 30px; line-height: 1.6; }
            .hero-cta { display: inline-flex; gap: 16px; }
            .cta-btn {
                padding: 14px 32px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 700;
                font-size: 16px;
                transition: all 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }
            .cta-primary { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
            .cta-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(16,185,129,0.4); }
            .cta-secondary { background: white; color: #059669; border: 2px solid #10b981; }
            .cta-secondary:hover { background: #f0fdf4; }
            
            .section-title { font-size: 28px; font-weight: 700; color: #1a1a1a; margin-bottom: 30px; text-align: center; }
            
            .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-bottom: 60px; }
            .feature-card {
                background: white;
                border-radius: 12px;
                padding: 30px 24px;
                text-align: center;
                text-decoration: none;
                color: inherit;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                transition: all 0.3s;
                cursor: pointer;
                border: 2px solid transparent;
            }
            .feature-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 28px rgba(0,0,0,0.15);
                border-color: #10b981;
            }
            .feature-icon {
                width: 70px;
                height: 70px;
                margin: 0 auto 20px;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 32px;
                color: white;
            }
            .feature-title { font-size: 18px; font-weight: 700; color: #1a1a1a; margin-bottom: 12px; }
            .feature-desc { font-size: 14px; color: #666; line-height: 1.6; }
            
            .stats-section {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                border-radius: 16px;
                padding: 50px 40px;
                margin-bottom: 60px;
                color: white;
            }
            .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: center; }
            .stat-item h3 { font-size: 48px; font-weight: 700; margin-bottom: 8px; }
            .stat-item p { font-size: 16px; opacity: 0.9; }
            
            .footer {
                background: #1a1a1a;
                color: white;
                padding: 40px 24px;
                text-align: center;
                margin-top: 60px;
            }
            .footer p { margin: 0; opacity: 0.8; }
            
            @media (max-width: 768px) {
                .hero-section h1 { font-size: 32px; }
                .hero-section p { font-size: 16px; }
                .features-grid { grid-template-columns: 1fr; }
                .stats-grid { grid-template-columns: repeat(2, 1fr); }
                .hero-cta { flex-direction: column; width: 100%; }
                .cta-btn { width: 100%; justify-content: center; }
            }
        </style>
        
        <!-- JSON-LD Structured Data -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "IntegrityScan",
            "url": "{{ config('app.url') }}",
            "logo": "{{ asset('logo.png') }}",
            "description": "AI-powered content analysis platform for plagiarism detection, AI content detection, and text analysis",
            "sameAs": [
                "https://www.facebook.com/integrityscan",
                "https://twitter.com/integrityscan",
                "https://www.linkedin.com/company/integrityscan"
            ],
            "contactPoint": {
                "@type": "ContactPoint",
                "contactType": "Customer Support",
                "email": "support@vla-software.com"
            }
        }
        </script>
        
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "IntegrityScan",
            "url": "{{ config('app.url') }}",
            "potentialAction": {
                "@type": "SearchAction",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "{{ config('app.url') }}/search?q={search_term_string}"
                },
                "query-input": "required name=search_term_string"
            }
        }
        </script>
        
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "SoftwareApplication",
            "name": "IntegrityScan",
            "description": "AI-powered content analysis platform with plagiarism detection, AI detection, and 15+ tools",
            "url": "{{ config('app.url') }}",
            "applicationCategory": "BusinessApplication",
            "offers": {
                "@type": "Offer",
                "price": "0",
                "priceCurrency": "USD"
            },
            "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "4.8",
                "ratingCount": "2500"
            }
        }
        </script>
    </head>
    <body>
        <header class="navbar-top" role="banner">
            <a href="/" class="navbar-brand" aria-label="IntegrityScan Home">
                <i class="fas fa-shield-alt" aria-hidden="true"></i>
                <span>IntegrityScan</span>
            </a>
            <nav class="nav-buttons" role="navigation" aria-label="Main Navigation">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-btn nav-btn-solid">
                        <i class="fas fa-tachometer-alt" aria-hidden="true"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-btn nav-btn-outline">Log in</a>
                    <a href="{{ route('register') }}" class="nav-btn nav-btn-solid">Get Started</a>
                @endauth
            </nav>
        </header>

        <main class="container" role="main">
            <section class="hero-section" aria-labelledby="hero-title">
                <h1 id="hero-title">🚀 AI-Powered Content Analysis Platform</h1>
                <p>Detect plagiarism, analyze AI content, summarize text, and access 15+ powerful tools for content creators, students, and professionals.</p>
                <div class="hero-cta">
                    @auth
                        <a href="{{ route('dashboard') }}" class="cta-btn cta-primary">
                            <i class="fas fa-tachometer-alt" aria-hidden="true"></i> Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="cta-btn cta-primary">
                            <i class="fas fa-rocket" aria-hidden="true"></i> Start Free Trial
                        </a>
                        <a href="{{ route('login') }}" class="cta-btn cta-secondary">
                            <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Sign In
                        </a>
                    @endauth
                </div>
            </section>

            <section aria-labelledby="features-title">
                <h2 class="section-title" id="features-title">✨ Powerful Features at Your Fingertips</h2>
                
                <div class="features-grid" role="list">
                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('plagiarism.check') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-search"></i></div>
                        <h3 class="feature-title">Plagiarism Detection</h3>
                        <p class="feature-desc">Advanced multi-algorithm plagiarism checking with detailed similarity reports</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('ai.detection') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-robot"></i></div>
                        <h3 class="feature-title">AI Content Detection</h3>
                        <p class="feature-desc">Identify AI-generated content and humanize text for authenticity</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('text.summary') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-compress-alt"></i></div>
                        <h3 class="feature-title">Text Summarization</h3>
                        <p class="feature-desc">Generate concise summaries from long documents instantly</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('sentiment.analysis') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-smile"></i></div>
                        <h3 class="feature-title">Sentiment Analysis</h3>
                        <p class="feature-desc">Analyze emotional tone and sentiment in any text</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('documents.create') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-file-alt"></i></div>
                        <h3 class="feature-title">Document Management</h3>
                        <p class="feature-desc">Upload, organize, and analyze your documents in one place</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('forms.create') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-wpforms"></i></div>
                        <h3 class="feature-title">Form Builder</h3>
                        <p class="feature-desc">Create custom forms and collect responses effortlessly</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('url.shortener') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-link"></i></div>
                        <h3 class="feature-title">URL Shortener</h3>
                        <p class="feature-desc">Shorten links and track clicks with detailed analytics</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('qr.generator') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-qrcode"></i></div>
                        <h3 class="feature-title">QR Code Generator</h3>
                        <p class="feature-desc">Generate QR codes for URLs, text, WiFi, and 10+ types</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('text.tts') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-volume-up"></i></div>
                        <h3 class="feature-title">Text to Speech</h3>
                        <p class="feature-desc">Convert text to natural-sounding audio in multiple voices</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('stt.index') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-microphone"></i></div>
                        <h3 class="feature-title">Speech to Text</h3>
                        <p class="feature-desc">Transcribe audio recordings to text accurately</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('image.converter') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-image"></i></div>
                        <h3 class="feature-title">Image Converter</h3>
                        <p class="feature-desc">Convert images between formats (JPG, PNG, WebP, etc.)</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('document.converter') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-file-export"></i></div>
                        <h3 class="feature-title">Document Converter</h3>
                        <p class="feature-desc">Convert documents between PDF, DOCX, TXT, and more</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('text.statistics') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-chart-pie"></i></div>
                        <h3 class="feature-title">Text Statistics</h3>
                        <p class="feature-desc">Get detailed word count, readability, and text metrics</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('plagiarism.removal') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-eraser"></i></div>
                        <h3 class="feature-title">Plagiarism Removal</h3>
                        <p class="feature-desc">Automatically rewrite content to remove plagiarism</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('video.converter') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-film"></i></div>
                        <h3 class="feature-title">Video to Audio</h3>
                        <p class="feature-desc">Extract audio from video files in various formats</p>
                    </article>

                    <article class="feature-card" role="listitem" onclick="handleFeatureClick('{{ route('analytics') }}')">
                        <div class="feature-icon" aria-hidden="true"><i class="fas fa-chart-line"></i></div>
                        <h3 class="feature-title">Analytics Dashboard</h3>
                        <p class="feature-desc">Track your usage and analyze your content patterns</p>
                    </article>
                </div>
            </section>

            <section class="stats-section" aria-labelledby="stats-title">
                <h2 id="stats-title" style="text-align: center; margin-bottom: 40px; font-size: 32px;">Trusted by Thousands</h2>
                <div class="stats-grid" role="list">
                    <div class="stat-item" role="listitem">
                        <h3>50K+</h3>
                        <p>Documents Analyzed</p>
                    </div>
                    <div class="stat-item" role="listitem">
                        <h3>10K+</h3>
                        <p>Active Users</p>
                    </div>
                    <div class="stat-item" role="listitem">
                        <h3>99.9%</h3>
                        <p>Accuracy Rate</p>
                    </div>
                    <div class="stat-item" role="listitem">
                        <h3>15+</h3>
                        <p>Powerful Tools</p>
                    </div>
                </div>
            </section>

            <section style="text-align: center; margin-bottom: 60px;" aria-labelledby="cta-title">
                <h2 class="section-title" id="cta-title">Ready to Get Started?</h2>
                <p style="font-size: 18px; color: #666; margin-bottom: 30px;">Join thousands of users who trust IntegrityScan for their content analysis needs</p>
                @auth
                    <a href="{{ route('dashboard') }}" class="cta-btn cta-primary">
                        <i class="fas fa-tachometer-alt" aria-hidden="true"></i> Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="cta-btn cta-primary">
                        <i class="fas fa-rocket" aria-hidden="true"></i> Create Free Account
                    </a>
                @endauth
            </section>
        </main>

        <footer class="footer" role="contentinfo">
            <p>&copy; {{ date('Y') }} IntegrityScan. All rights reserved. Powered by VLA-Softwares</p>
        </footer>

        <script>
            function handleFeatureClick(route) {
                @auth
                    window.location.href = route;
                @else
                    sessionStorage.setItem('intended_url', route);
                    window.location.href = '{{ route('login') }}';
                @endauth
            }
        </script>
    </body>
</html>
