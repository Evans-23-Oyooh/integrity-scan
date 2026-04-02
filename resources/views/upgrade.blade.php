@extends('layouts.app')

@section('content')
<style>
    .up-wrap { max-width:1200px; margin:0 auto; padding:20px 16px; }

    /* Header */
    .up-header { text-align:center; margin-bottom:32px; }
    .up-header h1 { font-size:clamp(22px,5vw,34px); font-weight:700; color:#1a1a1a; margin:0 0 8px; }
    .up-header p  { font-size:14px; color:#666; margin:0 0 20px; }

    /* Billing toggle */
    .billing-toggle { display:flex; align-items:center; justify-content:center; flex-wrap:wrap; gap:8px; margin-bottom:16px; }
    .billing-toggle .toggle-wrap { display:flex; background:white; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.08); padding:4px; }
    .billing-toggle button { padding:9px 20px; border:none; border-radius:7px; font-weight:600; font-size:13px; cursor:pointer; transition:all .2s; background:transparent; color:#666; }
    .billing-toggle button.active { background:#10b981; color:white; }
    .save-badge { background:#fef3c7; color:#92400e; padding:5px 10px; border-radius:8px; font-size:11px; font-weight:700; white-space:nowrap; }

    /* Currency */
    .currency-row { display:flex; align-items:center; justify-content:center; flex-wrap:wrap; gap:8px; margin-bottom:12px; }
    .currency-row select { padding:8px 12px; border:2px solid #e5e5e5; border-radius:8px; font-size:13px; font-weight:600; background:white; max-width:220px; width:100%; }

    /* Pricing grid */
    .pricing-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:48px; }
    @media(max-width:900px){ .pricing-grid { grid-template-columns:1fr; max-width:420px; margin-left:auto; margin-right:auto; } }

    .pricing-card { background:white; border-radius:16px; padding:24px 20px; box-shadow:0 4px 16px rgba(0,0,0,0.08); position:relative; border:2px solid transparent; transition:transform .2s,box-shadow .2s; }
    .pricing-card:hover { transform:translateY(-4px); box-shadow:0 8px 24px rgba(0,0,0,0.12); }
    .pricing-card.featured { border-color:#10b981; }
    .pricing-card.current  { border-color:#ef4444; }

    .plan-badge { position:absolute; top:-13px; left:50%; transform:translateX(-50%); padding:4px 14px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; letter-spacing:.4px; }
    .badge-green { background:#10b981; color:#fff; }
    .badge-blue  { background:#ef4444; color:#fff; }

    .plan-name  { font-size:20px; font-weight:700; text-align:center; margin:0 0 4px; }
    .plan-price { font-size:36px; font-weight:800; color:#1a1a1a; text-align:center; line-height:1.1; margin:12px 0 4px; }
    .plan-price span { font-size:14px; color:#888; font-weight:400; }
    .plan-desc  { text-align:center; color:#888; font-size:12px; margin:0 0 16px; }
    .plan-savings { text-align:center; color:#10b981; font-size:12px; font-weight:700; margin:0 0 12px; display:none; }

    .plan-features { list-style:none; padding:0; margin:0 0 16px; }
    .plan-features li { padding:5px 0; font-size:13px; color:#555; display:flex; align-items:center; gap:8px; }
    .plan-features li i { flex-shrink:0; font-size:13px; }

    .btn-plan { width:100%; padding:12px; border-radius:8px; font-weight:700; border:none; cursor:pointer; font-size:14px; transition:all .2s; }
    .btn-current    { background:#e5e7eb; color:#6b7280; cursor:not-allowed; }
    .btn-pro        { background:linear-gradient(135deg,#10b981,#059669); color:white; }
    .btn-pro:hover  { box-shadow:0 4px 14px rgba(16,185,129,.4); transform:translateY(-1px); }
    .btn-ent        { background:linear-gradient(135deg,#3b82f6,#1d4ed8); color:white; }
    .btn-ent:hover  { box-shadow:0 4px 14px rgba(59,130,246,.4); transform:translateY(-1px); }
    .btn-usage      { width:100%; padding:10px; border-radius:8px; font-weight:600; border:1px solid #e5e7eb; cursor:pointer; font-size:13px; margin-top:8px; background:#f9fafb; color:#374151; transition:background .2s; }
    .btn-usage:hover { background:#e5e7eb; }

    /* FAQ */
    .faq-section { margin-top:48px; }
    .faq-section h2 { font-size:clamp(18px,3vw,26px); font-weight:700; text-align:center; margin:0 0 20px; color:#1a1a1a; }
    .faq-item { background:white; border-radius:10px; padding:18px 20px; margin-bottom:12px; box-shadow:0 2px 8px rgba(0,0,0,0.06); }
    .faq-item h3 { font-size:14px; font-weight:600; margin:0 0 6px; color:#1a1a1a; }
    .faq-item p  { font-size:13px; color:#666; margin:0; line-height:1.6; }

    /* Usage modal */
    .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999; align-items:center; justify-content:center; padding:16px; }
    .modal-box { background:white; border-radius:16px; padding:24px; width:100%; max-width:520px; max-height:90vh; overflow-y:auto; position:relative; }

    /* Mobile fixes */
    @media(max-width:600px) {
        .up-wrap { padding:12px 10px; }
        .up-header h1 { font-size:22px; }
        .billing-toggle { gap:6px; }
        .billing-toggle button { padding:8px 14px; font-size:12px; }
        .currency-row select { max-width:100%; }
        .pricing-grid { grid-template-columns:1fr; max-width:100%; gap:16px; }
        .pricing-card { padding:20px 16px; }
        .plan-price { font-size:28px; }
        .modal-box { padding:16px; }
    }
</style>

<div class="up-wrap">

    @if(session('success'))
    <div style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="up-header">
        <h1>{{ $headerTitle }}</h1>
        <p>{{ $headerDescription }}</p>

        <div class="billing-toggle">
            <div class="toggle-wrap">
                <button id="monthlyBtn" class="active" onclick="toggleBilling('monthly')">Monthly</button>
                <button id="yearlyBtn" onclick="toggleBilling('yearly')">Yearly</button>
            </div>
            <span class="save-badge"><i class="fas fa-tag"></i> {{ $yearlySavingsText }}</span>
        </div>

        <div class="currency-row">
            <i class="fas fa-globe" style="color:#10b981;"></i>
            <select id="currencySelector" onchange="convertCurrency()">
                <option value="USD" data-rate="0.0077" data-symbol="$" selected>🇺🇸 USD</option>
                <option value="KES" data-rate="1" data-symbol="KSh">🇰🇪 KES</option>
                <option value="EUR" data-rate="0.0071" data-symbol="€">🇪🇺 EUR</option>
                <option value="GBP" data-rate="0.0061" data-symbol="£">🇬🇧 GBP</option>
                <option value="ZAR" data-rate="0.14" data-symbol="R">🇿🇦 ZAR</option>
                <option value="NGN" data-rate="11.89" data-symbol="₦">🇳🇬 NGN</option>
                <option value="GHS" data-rate="0.12" data-symbol="₵">🇬🇭 GHS</option>
                <option value="TZS" data-rate="19.35" data-symbol="TSh">🇹🇿 TZS</option>
                <option value="UGX" data-rate="28.35" data-symbol="USh">🇺🇬 UGX</option>
            </select>
        </div>

        <a href="{{ route('payment.history') }}" style="font-size:13px;color:#10b981;text-decoration:none;">
            <i class="fas fa-receipt"></i> View Payment History
        </a>
    </div>

    {{-- Pricing Cards --}}
    <div class="pricing-grid">

        {{-- Free --}}
        <div class="pricing-card {{ $currentPlan === 'free' ? 'current' : '' }}">
            @if($currentPlan === 'free')<div class="plan-badge badge-blue">CURRENT PLAN</div>@endif
            <div class="plan-name">Free</div>
            <div class="plan-price" data-base-price="0"><span class="currency-symbol">$</span> <span class="amount">0</span><span>/mo</span></div>
            <div class="plan-desc">Essential tools, no credit card</div>
            <ul class="plan-features">
                @php
                    $freePlan = $plans->where('slug', 'free')->first();
                    $freeFeatures = $freePlan?->features_access ?? [];
                    $featureLabels = [
                        'plagiarism_check' => 'Plagiarism Check',
                        'plagiarism_removal' => 'Plagiarism Removal',
                        'ai_detection' => 'AI Detection',
                        'text_summary' => 'Text Summary',
                        'sentiment_analysis' => 'Sentiment Analysis',
                        'text_statistics' => 'Text Statistics',
                        'text_to_speech' => 'Text to Speech',
                        'speech_to_text' => 'Speech to Text',
                        'url_shortener' => 'URL Shortener',
                        'qr_generator' => 'QR Generator',
                        'add_document' => 'Add Document',
                        'create_form' => 'Create Form',
                        'analytics' => 'Analytics',
                        'image_converter' => 'Image Converter',
                        'doc_converter' => 'Document Converter',
                        'video_to_audio' => 'Video to Audio',
                    ];
                @endphp
                @foreach($featureLabels as $key => $label)
                    @php
                        $access = $freeFeatures[$key] ?? null;
                        $enabled = $access && $access['enabled'];
                        $limit = $access['limit'] ?? 0;
                    @endphp
                    @if($enabled)
                        <li><i class="fas fa-check-circle" style="color:#10b981;"></i>{{ $limit === -1 ? $label . ' (unlimited)' : $limit . ' ' . $label . '/month' }}</li>
                    @else
                        <li><i class="fas fa-times-circle" style="color:#d1d5db;"></i>{{ $label }}</li>
                    @endif
                @endforeach
            </ul>
            <button class="btn-plan btn-current" disabled>{{ $currentPlan === 'free' ? 'Current Plan' : 'Free Plan' }}</button>
        </div>

        @foreach($plans->where('slug', '!=', 'free') as $plan)
        <div class="pricing-card {{ $plan->slug === 'pro' ? 'featured' : '' }} {{ $currentPlan === $plan->slug ? 'current' : '' }}">
            @if($currentPlan === $plan->slug)
                <div class="plan-badge badge-blue">CURRENT PLAN</div>
            @elseif($plan->slug === 'pro')
                <div class="plan-badge badge-green">MOST POPULAR</div>
            @endif

            <div class="plan-name">{{ $plan->name }}</div>
            <div class="plan-price" data-base-price="{{ $plan->price }}" data-yearly-price="{{ $plan->price * 12 * 0.8 }}">
                <span class="currency-symbol">$</span> <span class="amount">{{ number_format($plan->price * 0.0077, 2) }}</span><span class="billing-period">/mo</span>
            </div>
            <div class="plan-savings yearly-savings">
                <i class="fas fa-check-circle"></i> Save <span class="currency-symbol">$</span> <span class="savings-amount">{{ number_format($plan->price * 12 * 0.2 * 0.0077, 2) }}</span>/year
            </div>
            <div class="plan-desc">{{ $plan->description }}</div>

            <ul class="plan-features">
                @php
                    $planFeatures = $plan->features_access ?? [];
                    $featureLabels = [
                        'plagiarism_check' => 'Plagiarism Check',
                        'plagiarism_removal' => 'Plagiarism Removal',
                        'ai_detection' => 'AI Detection',
                        'text_summary' => 'Text Summary',
                        'sentiment_analysis' => 'Sentiment Analysis',
                        'text_statistics' => 'Text Statistics',
                        'text_to_speech' => 'Text to Speech',
                        'speech_to_text' => 'Speech to Text',
                        'url_shortener' => 'URL Shortener',
                        'qr_generator' => 'QR Generator',
                        'add_document' => 'Add Document',
                        'create_form' => 'Create Form',
                        'analytics' => 'Analytics',
                        'image_converter' => 'Image Converter',
                        'doc_converter' => 'Document Converter',
                        'video_to_audio' => 'Video to Audio',
                    ];
                @endphp
                @foreach($featureLabels as $key => $label)
                    @php
                        $access = $planFeatures[$key] ?? null;
                        $enabled = $access && $access['enabled'];
                        $limit = $access['limit'] ?? 0;
                    @endphp
                    @if($enabled)
                        <li><i class="fas fa-check-circle" style="color:#10b981;"></i>{{ $limit === -1 ? $label . ' (unlimited)' : $limit . ' ' . $label . '/month' }}</li>
                    @else
                        <li><i class="fas fa-times-circle" style="color:#d1d5db;"></i>{{ $label }}</li>
                    @endif
                @endforeach
            </ul>

            @if($currentPlan === $plan->slug)
                <button class="btn-plan btn-current" disabled>Current Plan</button>
                <button type="button" class="btn-usage" onclick="document.getElementById('usage-modal').style.display='flex'">
                    <i class="fas fa-chart-bar" style="color:#10b981;margin-right:6px;"></i> View My Usage
                </button>
            @else
                <form method="POST" action="{{ route('payment.initialize') }}">
                    @csrf
                    <input type="hidden" name="plan" value="{{ $plan->slug }}">
                    <input type="hidden" name="billing_period" class="billing-period-input" value="monthly">
                    <button type="submit" class="btn-plan {{ $plan->slug === 'enterprise' ? 'btn-ent' : 'btn-pro' }}" id="submit-{{ $plan->slug }}">
                        <span class="btn-text-monthly">Upgrade — <span class="currency-symbol">$</span> <span class="upgrade-amount" data-base="{{ $plan->price }}">{{ number_format($plan->price * 0.0077, 2) }}</span>/mo</span>
                        <span class="btn-text-yearly" style="display:none;">Upgrade — <span class="currency-symbol">$</span> <span class="upgrade-amount-yr" data-base="{{ $plan->price * 12 * 0.8 }}">{{ number_format($plan->price * 12 * 0.8 * 0.0077, 2) }}</span>/yr</span>
                    </button>
                </form>
            @endif
        </div>
        @endforeach
    </div>



    {{-- FAQ --}}
    @if($showFaqSection)
    <div class="faq-section">
        <h2>Frequently Asked Questions</h2>
        @foreach($faqItems as $item)
        <div class="faq-item">
            <h3>{{ $item['question'] }}</h3>
            <p>{{ $item['answer'] }}</p>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- Usage Modal --}}
@if($currentPlan !== 'free' && !empty($activePlanAccess))
<div id="usage-modal" class="modal-overlay">
    <div class="modal-box">
        <button onclick="document.getElementById('usage-modal').style.display='none'"
            style="position:absolute;top:14px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:#666;">&times;</button>
        <h2 style="font-size:18px;font-weight:700;margin:0 0 4px;">{{ ucfirst($currentPlan) }} Plan — Usage</h2>
        <p style="color:#888;font-size:12px;margin:0 0 20px;">Your usage this month vs. plan limits</p>
        @php
            $usageRows = [
                'plagiarism_check'   => ['label'=>'Plagiarism Checks',  'icon'=>'fa-search',      'color'=>'#10b981'],
                'ai_detection'       => ['label'=>'AI Detections',       'icon'=>'fa-robot',       'color'=>'#3b82f6'],
                'text_summary'       => ['label'=>'Text Summaries',      'icon'=>'fa-compress-alt','color'=>'#8b5cf6'],
                'sentiment_analysis' => ['label'=>'Sentiment Analyses',  'icon'=>'fa-smile',       'color'=>'#f59e0b'],
                'url_shortener'      => ['label'=>'URLs Shortened',      'icon'=>'fa-link',        'color'=>'#06b6d4'],
                'add_document'       => ['label'=>'Documents Added',     'icon'=>'fa-file-alt',    'color'=>'#6366f1'],
                'create_form'        => ['label'=>'Forms Created',       'icon'=>'fa-wpforms',     'color'=>'#f59e0b'],
            ];
        @endphp
        @foreach($usageRows as $key => $meta)
            @php
                $access = $activePlanAccess[$key] ?? null;
                if (!$access || !$access['enabled']) continue;
                $used  = $featureUsage[$key] ?? 0;
                $limit = (int)$access['limit'];
                $isUnlimited = $limit === -1;
                $pct  = $isUnlimited ? 100 : min(100, $limit > 0 ? round($used/$limit*100) : 0);
                $barColor = $pct >= 90 ? '#ef4444' : ($pct >= 70 ? '#f59e0b' : $meta['color']);
            @endphp
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                    <span style="font-size:13px;font-weight:600;color:#333;">
                        <i class="fas {{ $meta['icon'] }}" style="color:{{ $meta['color'] }};margin-right:6px;"></i>{{ $meta['label'] }}
                    </span>
                    <span style="font-size:12px;font-weight:700;color:{{ $barColor }};">
                        {{ $used }} / {{ $isUnlimited ? '∞' : $limit }}
                    </span>
                </div>
                <div style="background:#e5e7eb;height:7px;border-radius:4px;overflow:hidden;">
                    <div style="background:{{ $barColor }};height:100%;width:{{ $pct }}%;transition:width .3s;"></div>
                </div>
            </div>
        @endforeach
        @php $daysLeft = auth()->user()->subscription_ends_at ? (int)now()->diffInDays(auth()->user()->subscription_ends_at,false) : null; @endphp
        @if($daysLeft !== null)
        <div style="background:#f0fdf4;border-radius:8px;padding:12px 14px;margin-top:8px;display:flex;justify-content:space-between;align-items:center;">
            <span style="font-size:13px;font-weight:600;color:#065f46;"><i class="fas fa-calendar-alt" style="margin-right:6px;"></i>Renews in</span>
            <span style="font-size:13px;font-weight:700;color:{{ $daysLeft<=5?'#ef4444':'#10b981' }};">{{ $daysLeft }} days</span>
        </div>
        @endif
        <button onclick="document.getElementById('usage-modal').style.display='none'"
            style="width:100%;margin-top:16px;padding:11px;background:#10b981;color:white;border:none;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer;">
            Close
        </button>
    </div>
</div>
@endif

<script>
let billingPeriod = 'monthly';

function toggleBilling(p) {
    billingPeriod = p;
    document.getElementById('monthlyBtn').classList.toggle('active', p==='monthly');
    document.getElementById('yearlyBtn').classList.toggle('active', p==='yearly');
    document.querySelectorAll('.billing-period').forEach(el => el.textContent = p==='monthly' ? '/mo' : '/yr');
    document.querySelectorAll('.yearly-savings').forEach(el => el.style.display = p==='yearly' ? 'block' : 'none');
    document.querySelectorAll('.btn-text-monthly').forEach(el => el.style.display = p==='monthly' ? 'inline' : 'none');
    document.querySelectorAll('.btn-text-yearly').forEach(el => el.style.display = p==='yearly' ? 'inline' : 'none');
    document.querySelectorAll('.billing-period-input').forEach(el => el.value = p);
    updatePrices();
}

function convertCurrency() {
    const sel = document.getElementById('currencySelector');
    const opt = sel.options[sel.selectedIndex];
    const rate = parseFloat(opt.dataset.rate);
    const sym  = opt.dataset.symbol;
    document.querySelectorAll('.currency-symbol').forEach(el => el.textContent = sym);
    updatePrices();
    document.querySelectorAll('.upgrade-amount[data-base]').forEach(el => {
        const v = parseFloat(el.dataset.base) * rate;
        el.textContent = v < 1 ? v.toFixed(2) : Math.round(v).toLocaleString();
    });
    document.querySelectorAll('.upgrade-amount-yr[data-base]').forEach(el => {
        const v = parseFloat(el.dataset.base) * rate;
        el.textContent = v < 1 ? v.toFixed(2) : Math.round(v).toLocaleString();
    });
}

function updatePrices() {
    const sel  = document.getElementById('currencySelector');
    const rate = parseFloat(sel.options[sel.selectedIndex].dataset.rate);
    document.querySelectorAll('.plan-price[data-base-price]').forEach(el => {
        const base   = parseFloat(el.dataset.basePrice);
        const yearly = parseFloat(el.dataset.yearlyPrice || 0);
        const val    = (billingPeriod === 'yearly' && yearly) ? yearly : base;
        const conv   = val * rate;
        const amtEl  = el.querySelector('.amount');
        if (amtEl) amtEl.textContent = conv < 1 ? conv.toFixed(2) : Math.round(conv).toLocaleString();
    });
    document.querySelectorAll('.savings-amount').forEach((el, i) => {
        const cards = document.querySelectorAll('.plan-price[data-base-price]');
        const card  = cards[i + 1];
        if (!card) return;
        const base = parseFloat(card.dataset.basePrice);
        const v = base * 12 * 0.2 * rate;
        el.textContent = v < 1 ? v.toFixed(2) : Math.round(v).toLocaleString();
    });
}

document.addEventListener('DOMContentLoaded', convertCurrency);

// Close modal on backdrop click
document.getElementById('usage-modal')?.addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
@endsection
