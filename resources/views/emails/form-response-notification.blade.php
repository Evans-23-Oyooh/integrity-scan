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
        .btn { display: inline-block; background: #10b981; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin-top: 20px; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0;">New Form Response</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">{{ $form->title }}</p>
        </div>
        <div class="content">
            <p>You have received a new response to your form!</p>
            
            @if($respondentEmail)
            <div style="background: #dbeafe; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                <strong>Respondent Email:</strong> {{ $respondentEmail }}
            </div>
            @endif
            
            @foreach($form->fields as $field)
                @if(isset($responses[$field['id']]))
                <div class="response-item">
                    <div class="label">{{ $field['label'] }}</div>
                    <div class="value">{{ is_array($responses[$field['id']]) ? implode(', ', $responses[$field['id']]) : $responses[$field['id']] }}</div>
                </div>
                @endif
            @endforeach
            
            <p style="margin-top: 20px; color: #6b7280;">Submitted on {{ now()->format('F d, Y \a\t h:i A') }}</p>
            
            <a href="{{ route('forms.responses', $form->id) }}" class="btn">View All Responses</a>
        </div>
        <div class="footer">
            <p>Powered by IntegrityScan | VLA-Softwares</p>
        </div>
    </div>
</body>
</html>
