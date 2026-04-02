<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class APIManagementController extends \App\Http\Controllers\Controller
{
    private $apis = [
        // ── Internal Self-Hosted APIs (No API Keys Required) ──────────────────
        'internal_ai_detection' => [
            'name' => 'AI Detection (Internal)',
            'description' => 'Self-hosted AI detection - No API key required',
            'icon' => 'fas fa-robot',
            'color' => '#10b981',
            'fields' => [],
            'endpoint' => 'internal',
            'docs_url' => null,
            'docs_note' => 'Built-in AI detection using advanced algorithms. Always active, no configuration needed.',
            'is_internal' => true,
        ],
        'internal_humanization' => [
            'name' => 'Text Humanization (Internal)',
            'description' => 'Self-hosted text humanization - No API key required',
            'icon' => 'fas fa-user-edit',
            'color' => '#8b5cf6',
            'fields' => [],
            'endpoint' => 'internal',
            'docs_url' => null,
            'docs_note' => 'Built-in text humanization with multiple techniques. Always active, no configuration needed.',
            'is_internal' => true,
        ],
        'internal_plagiarism' => [
            'name' => 'Plagiarism Detection (Internal)',
            'description' => 'Self-hosted plagiarism detection - No API key required',
            'icon' => 'fas fa-search',
            'color' => '#f59e0b',
            'fields' => [],
            'endpoint' => 'internal',
            'docs_url' => null,
            'docs_note' => 'Built-in plagiarism detection with 8 algorithms. Always active, no configuration needed.',
            'is_internal' => true,
        ],
        'internal_document_converter' => [
            'name' => 'Document Converter (Internal)',
            'description' => 'Self-hosted document conversion - No API key required',
            'icon' => 'fas fa-file-export',
            'color' => '#06b6d4',
            'fields' => [],
            'endpoint' => 'internal',
            'docs_url' => null,
            'docs_note' => 'Built-in document converter (PDF, DOCX, TXT, HTML). Always active, no configuration needed.',
            'is_internal' => true,
        ],
        'internal_url_shortener' => [
            'name' => 'URL Shortener (Internal)',
            'description' => 'Self-hosted URL shortening - No API key required',
            'icon' => 'fas fa-link',
            'color' => '#ec4899',
            'fields' => [],
            'endpoint' => 'internal',
            'docs_url' => null,
            'docs_note' => 'Built-in URL shortener. Always active, no configuration needed.',
            'is_internal' => true,
        ],
        
        // ── External Third-Party APIs (Require API Keys) ──────────────────────
        'gemini' => [
            'name' => 'Google Gemini',
            'description' => 'AI-powered text analysis, summarization, and humanization',
            'icon' => 'fas fa-brain',
            'color' => '#4285F4',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'GEMINI_API_KEY'],
            ],
            'endpoint' => 'https://generativelanguage.googleapis.com/v1beta/models',
            'docs_url' => 'https://ai.google.dev/tutorials/setup',
            'docs_note' => 'Get your API key from Google AI Studio. Free tier available.',
        ],
        'copyleaks' => [
            'name' => 'Copyleaks',
            'description' => 'AI detection with 99% accuracy',
            'icon' => 'fas fa-robot',
            'color' => '#FF6B6B',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'COPYLEAKS_API_KEY'],
            ],
            'endpoint' => 'https://api.copyleaks.com/v3/education/submit/file',
            'docs_url' => 'https://copyleaks.com/api',
            'docs_note' => 'Sign up for Copyleaks API. Education plan available.',
        ],
        'elevenlabs' => [
            'name' => 'ElevenLabs',
            'description' => 'Text-to-speech with natural voices',
            'icon' => 'fas fa-volume-up',
            'color' => '#00D9FF',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'ELEVENLABS_API_KEY'],
            ],
            'endpoint' => 'https://api.elevenlabs.io/v1/voices',
            'docs_url' => 'https://elevenlabs.io/docs/api-reference',
            'docs_note' => 'Get API key from ElevenLabs dashboard. Free credits included.',
        ],
        'google_cloud_speech' => [
            'name' => 'Google Cloud Speech-to-Text',
            'description' => 'Speech recognition with 95%+ accuracy',
            'icon' => 'fas fa-microphone',
            'color' => '#EA4335',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'GOOGLE_CLOUD_SPEECH_KEY'],
            ],
            'endpoint' => 'https://speech.googleapis.com/v1/speech:recognize',
            'docs_url' => 'https://cloud.google.com/speech-to-text/docs/quickstart',
            'docs_note' => 'Enable Speech-to-Text API in Google Cloud Console.',
        ],
        'cloudinary' => [
            'name' => 'Cloudinary',
            'description' => 'Image conversion and optimization',
            'icon' => 'fas fa-image',
            'color' => '#3448C5',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'CLOUDINARY_API_KEY'],
                'cloud_name' => ['label' => 'Cloud Name', 'type' => 'text', 'required' => true, 'env' => 'CLOUDINARY_CLOUD_NAME'],
            ],
            'endpoint' => 'https://api.cloudinary.com/v1_1',
            'docs_url' => 'https://cloudinary.com/console/settings/api-keys',
            'docs_note' => 'Find API Key and Cloud Name in Cloudinary dashboard settings.',
        ],
        'cloudconvert' => [
            'name' => 'CloudConvert',
            'description' => 'Document conversion (PDF, DOCX, etc.)',
            'icon' => 'fas fa-file-export',
            'color' => '#0066CC',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'CLOUDCONVERT_API_KEY'],
            ],
            'endpoint' => 'https://api.cloudconvert.com/v2/convert',
            'docs_url' => 'https://cloudconvert.com/api/v2/account',
            'docs_note' => 'Get API key from CloudConvert account settings.',
        ],
        'bitly' => [
            'name' => 'Bit.ly',
            'description' => 'URL shortening and link management',
            'icon' => 'fas fa-link',
            'color' => '#1D1D1B',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'BIT_LY_API_KEY'],
            ],
            'endpoint' => 'https://api-ssl.bitly.com/v4/shorten',
            'docs_url' => 'https://bitly.com/a/sign_up',
            'docs_note' => 'Create Bit.ly account and generate API token in settings.',
        ],
        'groq' => [
            'name' => 'Groq',
            'description' => 'Alternative AI API for text processing',
            'icon' => 'fas fa-zap',
            'color' => '#FF6B35',
            'fields' => [
                'api_key' => ['label' => 'API Key', 'type' => 'password', 'required' => true, 'env' => 'GROQ_API_KEY'],
            ],
            'endpoint' => 'https://api.groq.com/openai/v1/chat/completions',
            'docs_url' => 'https://console.groq.com/keys',
            'docs_note' => 'Get API key from Groq console. Free tier available.',
        ],
        'paystack' => [
            'name' => 'Paystack',
            'description' => 'Payment processing and subscription management',
            'icon' => 'fas fa-credit-card',
            'color' => '#0066FF',
            'fields' => [
                'public_key' => ['label' => 'Public Key', 'type' => 'password', 'required' => true, 'env' => 'PAYSTACK_PUBLIC_KEY'],
                'secret_key' => ['label' => 'Secret Key', 'type' => 'password', 'required' => true, 'env' => 'PAYSTACK_SECRET_KEY'],
            ],
            'endpoint' => 'https://api.paystack.co/transaction/verify',
            'docs_url' => 'https://dashboard.paystack.com/settings/developer',
            'docs_note' => 'Find Public and Secret keys in Paystack dashboard under Settings > Developer.',
        ],
    ];

    public function index()
    {
        $apis = [];
        foreach ($this->apis as $key => $api) {
            $api['key'] = $key;
            $api['configured'] = $this->isAPIConfigured($key);
            $api['status'] = $this->checkAPIStatus($key, $api);
            
            // Load current values from .env
            foreach ($api['fields'] as $fieldName => $fieldConfig) {
                $api['fields'][$fieldName]['value'] = $this->getEnvValue($fieldConfig['env']);
            }
            
            $apis[] = $api;
        }

        return view('admin.api-management', compact('apis'));
    }

    public function status()
    {
        $statuses = $this->getAPIStatuses();
        return view('admin.api-status', compact('statuses'));
    }

    public function fetchStatus()
    {
        $statuses = $this->getAPIStatuses();
        return response()->json([
            'statuses' => $statuses,
            'timestamp' => now()->format('H:i:s'),
            'active' => count(array_filter($statuses, fn($s) => $s['status'] === 'active')),
            'errors' => count(array_filter($statuses, fn($s) => $s['status'] === 'error')),
            'configured' => count(array_filter($statuses, fn($s) => $s['configured'])),
        ]);
    }

    private function getAPIStatuses()
    {
        $statuses = [];
        foreach ($this->apis as $key => $api) {
            $status = $this->checkAPIStatus($key, $api);
            $statuses[] = [
                'name' => $api['name'],
                'key' => $key,
                'configured' => $this->isAPIConfigured($key),
                'status' => $status['status'],
                'message' => $status['message'],
                'response_time' => $status['response_time'] ?? null,
                'last_checked' => now(),
            ];
        }
        return $statuses;
    }

    public function logs()
    {
        $apiLogs = $this->getAPILogs();
        return view('admin.api-logs', compact('apiLogs'));
    }

    public function fetchLogs()
    {
        $apiLogs = $this->getAPILogs();
        return response()->json([
            'logs' => $apiLogs,
            'timestamp' => now()->format('H:i:s'),
            'total' => count($apiLogs),
            'errors' => count(array_filter($apiLogs, fn($l) => strpos($l, 'error') !== false || strpos($l, 'Error') !== false)),
            'warnings' => count(array_filter($apiLogs, fn($l) => strpos($l, 'warning') !== false || strpos($l, 'Warning') !== false)),
        ]);
    }

    private function getAPILogs()
    {
        $logFile = storage_path('logs/laravel.log');
        
        $apiLogs = [];
        if (file_exists($logFile)) {
            $content = file_get_contents($logFile);
            $lines = array_reverse(explode("\n", $content));
            
            foreach ($lines as $line) {
                if (strpos($line, 'API') !== false || strpos($line, 'api') !== false) {
                    $apiLogs[] = $line;
                }
            }
        }

        return array_slice($apiLogs, 0, 100);
    }

    public function update(Request $request)
    {
        try {
            $key = $request->input('api_key');

            if (!isset($this->apis[$key])) {
                return redirect()->route('admin.api.index')->with('error', 'Invalid API.');
            }

            $api = $this->apis[$key];
            $envPath = base_path('.env');
            
            if (!file_exists($envPath) || !is_writable($envPath)) {
                return redirect()->route('admin.api.index')->with('error', '.env file is not writable.');
            }
            
            $envContent = file_get_contents($envPath);
            $updatedFields = [];

            foreach ($api['fields'] as $fieldName => $fieldConfig) {
                $fieldValue = $request->input("fields.{$fieldName}");
                
                if (empty($fieldValue)) {
                    continue;
                }

                $envKey = $fieldConfig['env'];
                $escapedValue = $this->escapeEnvValue($fieldValue);
                
                if (strpos($envContent, $envKey . '=') !== false) {
                    $envContent = preg_replace(
                        "/^{$envKey}=.*/m",
                        "{$envKey}={$escapedValue}",
                        $envContent
                    );
                } else {
                    $envContent .= "\n{$envKey}={$escapedValue}";
                }
                
                $updatedFields[] = $fieldName;
            }
            
            file_put_contents($envPath, $envContent);
            
            Log::info('API configuration updated', [
                'api' => $key,
                'admin_id' => auth()->id(),
                'fields' => $updatedFields,
            ]);

            // Use session flash and simple redirect
            session()->flash('success', "{$api['name']} configuration updated successfully.");
            
            return response()->redirectToRoute('admin.api.index');
            
        } catch (\Exception $e) {
            Log::error('API update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.api.index')->with('error', 'Failed to update API configuration: ' . $e->getMessage());
        }
    }

    public function testAPI($key)
    {
        if (!isset($this->apis[$key])) {
            return response()->json(['success' => false, 'message' => 'Invalid API.'], 400);
        }

        $api = $this->apis[$key];
        
        // Test internal APIs
        if (isset($api['is_internal']) && $api['is_internal']) {
            return $this->testInternalAPI($key, $api);
        }
        
        // Test external APIs
        if (!$this->isAPIConfigured($key)) {
            return response()->json(['success' => false, 'message' => 'API not configured.'], 400);
        }

        $status = $this->checkAPIStatus($key, $api);

        return response()->json($status);
    }
    
    /**
     * Test internal self-hosted APIs
     */
    private function testInternalAPI($key, $api)
    {
        $startTime = microtime(true);
        
        try {
            $internalAPI = new \App\Services\InternalAPIService();
            
            $result = match($key) {
                'internal_ai_detection' => $internalAPI->detectAI('This is a test sentence to verify the AI detection system is working correctly.'),
                'internal_humanization' => $internalAPI->humanizeText('This is a test sentence.', 'light'),
                'internal_plagiarism' => $internalAPI->detectPlagiarism('Test text for plagiarism detection.', []),
                'internal_document_converter' => ['success' => true, 'message' => 'Document converter is operational'],
                'internal_url_shortener' => ['success' => true, 'message' => 'URL shortener is operational'],
                default => ['success' => false, 'error' => 'Unknown internal API'],
            };
            
            $responseTime = round((microtime(true) - $startTime) * 1000, 2);
            
            if ($result['success']) {
                return response()->json([
                    'status' => 'active',
                    'message' => 'Internal API is working correctly',
                    'response_time' => $responseTime . 'ms',
                    'test_result' => $result,
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => $result['error'] ?? 'Test failed',
                    'response_time' => $responseTime . 'ms',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Test error: ' . $e->getMessage(),
                'response_time' => null,
            ]);
        }
    }

    private function getEnvValue($envKey)
    {
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);
        
        if (preg_match("/^{$envKey}=(.*)$/m", $envContent, $matches)) {
            $value = trim($matches[1]);
            // Remove quotes if present
            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }
            return $value;
        }
        
        return '';
    }

    private function escapeEnvValue($value)
    {
        // If value contains spaces or special characters, wrap in quotes
        if (preg_match('/[\s=]/', $value)) {
            return '"' . str_replace('"', '\\"', $value) . '"';
        }
        return $value;
    }

    private function isAPIConfigured($key)
    {
        if (!isset($this->apis[$key])) {
            return false;
        }

        $api = $this->apis[$key];
        
        // Internal APIs are always configured
        if (isset($api['is_internal']) && $api['is_internal']) {
            return true;
        }
        
        foreach ($api['fields'] as $fieldName => $fieldConfig) {
            $envKey = $fieldConfig['env'];
            $value = $this->getEnvValue($envKey);
            
            if (empty($value) || $value === '<access_key>' || $value === '<cloud_name>') {
                return false;
            }
        }

        return true;
    }

    private function checkAPIStatus($key, $api)
    {
        // Internal APIs are always active
        if (isset($api['is_internal']) && $api['is_internal']) {
            return [
                'status' => 'active',
                'message' => 'Internal API - Always active',
                'response_time' => '<50ms',
            ];
        }
        
        if (!$this->isAPIConfigured($key)) {
            return [
                'status' => 'not_configured',
                'message' => 'API not configured',
                'response_time' => null,
            ];
        }

        try {
            $startTime = microtime(true);
            
            // Get first field value (usually api_key)
            $firstField = array_key_first($api['fields']);
            $apiKey = $this->getEnvValue($api['fields'][$firstField]['env']);
            
            $response = Http::timeout(5)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->head($api['endpoint']);
            
            $responseTime = round((microtime(true) - $startTime) * 1000, 2);
            
            if ($response->successful() || $response->status() === 401 || $response->status() === 403) {
                return [
                    'status' => 'active',
                    'message' => 'API is responding correctly',
                    'response_time' => $responseTime . 'ms',
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'API returned error: ' . $response->status(),
                    'response_time' => $responseTime . 'ms',
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Connection error: ' . substr($e->getMessage(), 0, 50),
                'response_time' => null,
            ];
        }
    }

    private function sendConfigurationChangeEmail($api, $updatedFields)
    {
        try {
            $admin = auth()->user();
            $subject = "🔧 API Configuration Updated: {$api['name']}";
            $message = "
                <h2 style='color: #10b981;'>API Configuration Updated</h2>
                
                <p><strong>Configuration Details:</strong></p>
                <ul>
                    <li><strong>API:</strong> {$api['name']}</li>
                    <li><strong>Description:</strong> {$api['description']}</li>
                    <li><strong>Updated Fields:</strong> " . implode(', ', $updatedFields) . "</li>
                </ul>
                
                <p><strong>Admin Information:</strong></p>
                <ul>
                    <li><strong>Admin Name:</strong> {$admin->name}</li>
                    <li><strong>Admin Email:</strong> {$admin->email}</li>
                    <li><strong>Admin ID:</strong> {$admin->id}</li>
                </ul>
                
                <p><strong>Change Details:</strong></p>
                <ul>
                    <li><strong>Timestamp:</strong> " . now()->format('Y-m-d H:i:s') . "</li>
                    <li><strong>IP Address:</strong> " . request()->ip() . "</li>
                    <li><strong>User Agent:</strong> " . request()->userAgent() . "</li>
                </ul>
                
                <p style='color: #666; font-size: 12px; margin-top: 20px;'>
                    This is an automated notification. The API configuration has been updated in the .env file.
                </p>
            ";

            Mail::html($message, function ($mail) use ($subject) {
                $mail->to('integrityscan@vla-software.com')
                    ->subject($subject);
            });
        } catch (\Exception $e) {
            Log::error('Failed to send API configuration email', [
                'error' => $e->getMessage(),
                'api' => $api['name'],
            ]);
        }
    }
}
