<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Pesa Payment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 16px;
            padding: 40px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        .logo {
            font-size: 48px;
            margin-bottom: 20px;
        }
        h1 {
            font-size: 24px;
            color: #1a1a1a;
            margin-bottom: 12px;
        }
        .till-number {
            background: #f0fdf4;
            border: 2px solid #10b981;
            border-radius: 12px;
            padding: 16px;
            margin: 20px 0;
            font-size: 18px;
            font-weight: 700;
            color: #065f46;
            font-family: monospace;
            letter-spacing: 2px;
        }
        .amount-display {
            background: #f9fafb;
            border-radius: 12px;
            padding: 16px;
            margin: 16px 0;
            display: none;
        }
        .amount-display.show { display: block; }
        .amount-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .amount-value {
            font-size: 28px;
            font-weight: 700;
            color: #10b981;
        }
        .instructions {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
            text-align: left;
            font-size: 14px;
            color: #065f46;
            line-height: 1.6;
        }
        .instructions h3 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #059669;
        }
        .instructions ol {
            margin-left: 20px;
        }
        .instructions li {
            margin-bottom: 8px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            width: 100%;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        }
        .button:active {
            transform: translateY(0);
        }
        .reference {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e5e5e5;
        }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
            vertical-align: middle;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .status {
            display: none;
            padding: 16px;
            border-radius: 10px;
            margin: 20px 0;
            font-weight: 600;
        }
        .status.processing {
            display: block;
            background: #dbeafe;
            color: #1e40af;
        }
        .status.success {
            display: block;
            background: #d1fae5;
            color: #065f46;
        }
        .status.error {
            display: block;
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">💳</div>
        <h1>M-Pesa Payment</h1>
        
        <div class="till-number">
            {{ $till }}
        </div>

        @if($amount)
        <div class="amount-display show">
            <div class="amount-label">Amount to Pay</div>
            <div class="amount-value">KES {{ number_format($amount) }}</div>
        </div>
        @endif

        <div class="instructions">
            <h3>How to Complete Payment:</h3>
            <ol>
                <li>Open M-Pesa on your phone</li>
                <li>Select <strong>Lipa na M-Pesa Online</strong></li>
                <li>Enter the Till/Paybill: <strong>{{ $till }}</strong></li>
                @if($amount)
                <li>Enter Amount: <strong>KES {{ number_format($amount) }}</strong></li>
                @else
                <li>Enter your desired amount</li>
                @endif
                <li>Enter your M-Pesa PIN</li>
                <li>Wait for confirmation</li>
            </ol>
        </div>

        <div class="status processing" id="processingStatus">
            <span class="spinner"></span>
            Waiting for payment confirmation...
        </div>

        <div class="status success" id="successStatus">
            ✓ Payment received successfully!
        </div>

        <div class="status error" id="errorStatus">
            ✗ Payment failed or was cancelled
        </div>

        <button class="button" onclick="initiatePayment()">
            Initiate M-Pesa Payment
        </button>

        @if($ref)
        <div class="reference">
            Reference: {{ $ref }}
        </div>
        @endif
    </div>

    <script>
        function initiatePayment() {
            const till = '{{ $till }}';
            const amount = '{{ $amount }}' || '';
            const ref = '{{ $ref }}' || '';

            // Show processing status
            document.getElementById('processingStatus').style.display = 'block';
            document.getElementById('successStatus').style.display = 'none';
            document.getElementById('errorStatus').style.display = 'none';

            // In a real implementation, this would:
            // 1. Call your backend API to initiate STK Push
            // 2. Poll for payment status
            // 3. Show success/error based on response

            // For now, we'll show instructions
            console.log('Initiating M-Pesa payment:', {
                till: till,
                amount: amount,
                reference: ref
            });

            // Simulate payment processing
            setTimeout(() => {
                document.getElementById('processingStatus').style.display = 'none';
                // In production, check actual payment status
                // For demo, show success after 3 seconds
                document.getElementById('successStatus').style.display = 'block';
            }, 3000);
        }

        // Auto-initiate on page load if amount is provided
        window.addEventListener('load', () => {
            @if($amount)
            // Uncomment to auto-initiate:
            // initiatePayment();
            @endif
        });
    </script>
</body>
</html>
