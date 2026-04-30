<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 30px; border-radius: 0 0 8px 8px; }
        .response-item { background: white; padding: 15px; margin-bottom: 15px; border-radius: 6px; border-left: 4px solid #10b981; }
        .label { font-weight: 600; color: #374151; margin-bottom: 5px; }
        .value { color: #6b7280; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0;">Form Submission Confirmation</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">{{ $form->title }}</p>
        </div>
        <div class="content">
            <p>Thank you for your submission! Here's a copy of your responses:</p>
            
            @foreach($form->fields as $field)
                @if(isset($responses[$field['id']]))
                <div class="response-item">
                    <div class="label">{{ $field['label'] }}</div>
                    <div class="value">{{ is_array($responses[$field['id']]) ? implode(', ', $responses[$field['id']]) : $responses[$field['id']] }}</div>
                </div>
                @endif
            @endforeach
            
            <p style="margin-top: 20px; color: #6b7280;">Submitted on {{ now()->format('F d, Y \a\t h:i A') }}</p>
        </div>
        <div class="footer">
            <p>Powered by IntegrityScan | VLA-Softwares</p>
        </div>
    </div>
</body>
</html>
