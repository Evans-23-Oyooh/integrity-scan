@extends('layouts.admin')
@section('title', 'API Configuration - Admin Panel')

@section('content')
<div style="padding: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin: 0; font-size: 28px; font-weight: 700; color: #111827;">API Configuration</h1>
            <p style="margin: 8px 0 0 0; color: #6b7280; font-size: 14px;">Manage all API keys and integrations - Settings are saved to .env</p>
        </div>
        <a href="{{ route('admin.api.status') }}" style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-heartbeat"></i> API Status
        </a>
    </div>

    @if(session('success'))
    <div style="background: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
        <i class="fas fa-check-circle" style="font-size: 20px;"></i>
        <div>{{ session('success') }}</div>
    </div>
    @endif

    @if(session('error'))
    <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
        <i class="fas fa-exclamation-circle" style="font-size: 20px;"></i>
        <div>{{ session('error') }}</div>
    </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(420px, 1fr)); gap: 24px;">
        @foreach($apis as $api)
        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; transition: all 0.3s;">
            <div style="padding: 24px; border-bottom: 1px solid #f3f4f6;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 48px; height: 48px; border-radius: 10px; background: {{ $api['color'] }}20; display: flex; align-items: center; justify-content: center; color: {{ $api['color'] }}; font-size: 24px;">
                        <i class="{{ $api['icon'] }}"></i>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #111827;">{{ $api['name'] }}</h3>
                        <p style="margin: 4px 0 0 0; font-size: 12px; color: #6b7280;">{{ $api['description'] }}</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px; margin-top: 12px; flex-wrap: wrap;">
                    @if($api['configured'])
                    <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-check-circle"></i> Configured
                    </span>
                    @else
                    <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-exclamation-circle"></i> Not Configured
                    </span>
                    @endif
                    
                    @if($api['status']['status'] === 'active')
                    <span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-circle" style="font-size: 8px;"></i> Active
                    </span>
                    @elseif($api['status']['status'] === 'error')
                    <span style="background: #fecaca; color: #7f1d1d; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-circle" style="font-size: 8px;"></i> Error
                    </span>
                    @else
                    <span style="background: #f3f4f6; color: #6b7280; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-circle" style="font-size: 8px;"></i> Unknown
                    </span>
                    @endif
                </div>

                @if(isset($api['docs_note']))
                <div style="margin-top: 12px; padding: 12px; background: #eff6ff; border-left: 3px solid #3b82f6; border-radius: 4px;">
                    <p style="margin: 0; font-size: 12px; color: #1e40af; line-height: 1.5;">
                        <i class="fas fa-info-circle" style="margin-right: 6px;"></i>
                        {{ $api['docs_note'] }}
                    </p>
                    @if(isset($api['docs_url']))
                    <a href="{{ $api['docs_url'] }}" target="_blank" style="display: inline-block; margin-top: 8px; color: #2563eb; font-size: 12px; font-weight: 600; text-decoration: none;">
                        <i class="fas fa-external-link-alt" style="margin-right: 4px;"></i> Get API Key
                    </a>
                    @endif
                </div>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.api.update') }}" style="padding: 20px;">
                @csrf
                <input type="hidden" name="api_key" value="{{ $api['key'] }}">

                @foreach($api['fields'] as $fieldName => $fieldConfig)
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #6b7280; margin-bottom: 8px; text-transform: uppercase;">
                        {{ $fieldConfig['label'] }}
                        @if($fieldConfig['required'])
                        <span style="color: #dc2626;">*</span>
                        @endif
                    </label>
                    <div style="position: relative;">
                        <input 
                            type="{{ $fieldConfig['type'] }}" 
                            name="fields[{{ $fieldName }}]" 
                            value="{{ $fieldConfig['value'] }}"
                            placeholder="Enter {{ strtolower($fieldConfig['label']) }}..." 
                            style="width: 100%; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 13px; box-sizing: border-box;"
                        >
                        @if($fieldConfig['value'])
                        <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #10b981; font-size: 14px;">
                            <i class="fas fa-check-circle"></i>
                        </span>
                        @endif
                    </div>
                    <small style="display: block; margin-top: 4px; color: #9ca3af; font-size: 11px;">
                        Env: <code style="background: #f3f4f6; padding: 2px 6px; border-radius: 3px;">{{ $fieldConfig['env'] }}</code>
                    </small>
                </div>
                @endforeach

                <div style="display: flex; gap: 8px; margin-top: 20px;">
                    <button type="submit" style="flex: 1; background: #10b981; color: white; padding: 10px 16px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s;">
                        <i class="fas fa-save"></i> Save to .env
                    </button>
                    <button type="button" onclick="testAPI('{{ $api['key'] }}')" style="flex: 1; background: #f3f4f6; color: #374151; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s;">
                        <i class="fas fa-flask"></i> Test
                    </button>
                </div>

                @if($api['status']['response_time'])
                <div style="margin-top: 12px; padding: 10px; background: #f9fafb; border-radius: 6px; font-size: 12px; color: #6b7280;">
                    <strong>Response Time:</strong> {{ $api['status']['response_time'] }}
                </div>
                @endif
            </form>
        </div>
        @endforeach
    </div>
</div>

<script>
function testAPI(key) {
    const btn = event.target;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing...';

    fetch('{{ route("admin.api.test", ":key") }}'.replace(':key', key), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'active') {
            alert('✓ API is working correctly!\nResponse Time: ' + data.response_time);
        } else if (data.status === 'not_configured') {
            alert('⚠ API not configured. Please save your configuration first.');
        } else {
            alert('✗ API Error:\n' + data.message);
        }
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-flask"></i> Test';
    })
    .catch(e => {
        alert('Error testing API: ' + e.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-flask"></i> Test';
    });
}
</script>
@endsection
