<?php

namespace App\Rules;

/**
 * Centralized Validation Rules
 * 
 * Provides consistent validation rules across the application
 */
class ValidationRules
{
    /**
     * User registration validation rules
     */
    public static function userRegistration(): array
    {
        return [
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s\-\']+$/',
            'email' => 'required|email:rfc,dns|unique:users,email|max:255',
            'password' => 'required|min:8|confirmed',
        ];
    }

    /**
     * User login validation rules
     */
    public static function userLogin(): array
    {
        return [
            'email' => 'required|email:rfc|max:255',
            'password' => 'required|string|min:6|max:255',
        ];
    }

    /**
     * User profile update validation rules
     */
    public static function userProfileUpdate(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255|regex:/^[a-zA-Z\s\-\']+$/',
            'email' => 'sometimes|required|email:rfc,dns|unique:users,email|max:255',
            'current_password' => 'required_with:password|string',
            'password' => 'sometimes|required|min:8|confirmed',
        ];
    }

    /**
     * Document upload validation rules
     */
    public static function documentUpload(): array
    {
        return [
            'title' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-_\.]+$/',
            'file' => 'required|file|mimes:txt,pdf,doc,docx|max:10240',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Document text input validation rules
     */
    public static function documentText(): array
    {
        return [
            'title' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-_\.]+$/',
            'content' => 'required|string|min:10|max:50000',
        ];
    }

    /**
     * Plagiarism check validation rules
     */
    public static function plagiarismCheck(): array
    {
        return [
            'text' => 'required|string|min:10|max:50000',
            'compare_with' => 'nullable|array',
            'compare_with.*' => 'uuid|exists:documents,id',
        ];
    }

    /**
     * AI detection validation rules
     */
    public static function aiDetection(): array
    {
        return [
            'text' => 'required|string|min:10|max:50000',
        ];
    }

    /**
     * Text summary validation rules
     */
    public static function textSummary(): array
    {
        return [
            'text' => 'required|string|min:50|max:50000',
            'length' => 'required|in:short,medium,long',
        ];
    }

    /**
     * Sentiment analysis validation rules
     */
    public static function sentimentAnalysis(): array
    {
        return [
            'text' => 'required|string|min:10|max:50000',
        ];
    }

    /**
     * Text statistics validation rules
     */
    public static function textStatistics(): array
    {
        return [
            'text' => 'required|string|min:10|max:50000',
        ];
    }

    /**
     * URL shortener validation rules
     */
    public static function urlShortener(): array
    {
        return [
            'url' => 'required|url|max:2048',
            'custom_code' => 'nullable|string|max:20|regex:/^[a-zA-Z0-9\-_]+$/',
        ];
    }

    /**
     * QR code generation validation rules
     */
    public static function qrGenerator(): array
    {
        return [
            'data' => 'required|string|max:2953',
            'size' => 'nullable|integer|min:100|max:1000',
            'format' => 'nullable|in:png,jpg,svg',
        ];
    }

    /**
     * Text-to-speech validation rules
     */
    public static function textToSpeech(): array
    {
        return [
            'text' => 'required|string|min:1|max:5000',
            'voice_id' => 'required|string|max:50',
            'language' => 'nullable|string|max:10',
        ];
    }

    /**
     * Form builder validation rules
     */
    public static function formCreate(): array
    {
        return [
            'title' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-_\.]+$/',
            'description' => 'nullable|string|max:1000',
            'fields' => 'required|array|min:1|max:100',
            'fields.*.name' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-_]+$/',
            'fields.*.type' => 'required|in:text,email,number,textarea,select,checkbox,radio,date,file',
            'fields.*.required' => 'boolean',
            'fields.*.options' => 'nullable|array',
            'settings' => 'nullable|array',
            'settings.allow_multiple' => 'boolean',
            'settings.close_date' => 'nullable|date|after:today',
        ];
    }

    /**
     * Form update validation rules
     */
    public static function formUpdate(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255|regex:/^[a-zA-Z0-9\s\-_\.]+$/',
            'description' => 'nullable|string|max:1000',
            'fields' => 'sometimes|required|array|min:1|max:100',
            'fields.*.name' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-_]+$/',
            'fields.*.type' => 'required|in:text,email,number,textarea,select,checkbox,radio,date,file',
            'fields.*.required' => 'boolean',
            'fields.*.options' => 'nullable|array',
            'settings' => 'nullable|array',
        ];
    }

    /**
     * Form submission validation rules
     */
    public static function formSubmission(array $formFields): array
    {
        $rules = [];

        foreach ($formFields as $field) {
            $fieldRules = [];

            if ($field['required'] ?? false) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            switch ($field['type'] ?? 'text') {
                case 'email':
                    $fieldRules[] = 'email:rfc';
                    break;
                case 'number':
                    $fieldRules[] = 'numeric';
                    break;
                case 'date':
                    $fieldRules[] = 'date';
                    break;
                case 'file':
                    $fieldRules[] = 'file|max:10240';
                    break;
                case 'textarea':
                case 'text':
                default:
                    $fieldRules[] = 'string|max:5000';
                    break;
            }

            $rules['fields.' . $field['name']] = implode('|', $fieldRules);
        }

        return $rules;
    }

    /**
     * Payment initialization validation rules
     */
    public static function paymentInitialize(): array
    {
        return [
            'plan' => 'required|string|exists:subscription_plans,slug|max:50',
        ];
    }

    /**
     * Admin user update validation rules
     */
    public static function adminUserUpdate(): array
    {
        return [
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s\-\']+$/',
            'email' => 'required|email:rfc,dns|max:255',
            'subscription_plan' => 'required|in:free,pro,enterprise,basic,business,premium',
            'role' => 'required|in:user,admin',
            'is_blacklisted' => 'boolean',
        ];
    }

    /**
     * Admin subscription create validation rules
     */
    public static function adminSubscriptionCreate(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'subscription_plan' => 'required|in:pro,enterprise,basic,business,premium',
            'duration' => 'required|integer|min:1|max:60',
            'payment_method' => 'nullable|string|max:50',
        ];
    }

    /**
     * Admin plan create validation rules
     */
    public static function adminPlanCreate(): array
    {
        return [
            'name' => 'required|string|unique:subscription_plans,name|max:255',
            'slug' => 'required|string|unique:subscription_plans,slug|max:50|regex:/^[a-z0-9\-]+$/',
            'price' => 'required|numeric|min:0|max:999999.99',
            'description' => 'nullable|string|max:1000',
            'features' => 'nullable|array',
            'max_documents' => 'nullable|integer|min:-1',
            'max_forms' => 'nullable|integer|min:-1',
        ];
    }

    /**
     * Admin plan update validation rules
     */
    public static function adminPlanUpdate(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:50|regex:/^[a-z0-9\-]+$/',
            'price' => 'required|numeric|min:0|max:999999.99',
            'description' => 'nullable|string|max:1000',
            'max_documents' => 'nullable|integer|min:-1',
            'max_forms' => 'nullable|integer|min:-1',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Image converter validation rules
     */
    public static function imageConverter(): array
    {
        return [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'format' => 'required|in:jpeg,png,jpg,gif,webp,bmp,tiff',
            'quality' => 'nullable|integer|min:1|max:100',
        ];
    }

    /**
     * Document converter validation rules
     */
    public static function documentConverter(): array
    {
        return [
            'document' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:10240',
            'format' => 'required|in:pdf,doc,docx,xls,xlsx,ppt,pptx,txt',
        ];
    }

    /**
     * Video converter validation rules
     */
    public static function videoConverter(): array
    {
        return [
            'video' => 'required|file|mimes:mp4,avi,mov,mkv,flv,wmv|max:102400',
            'format' => 'required|in:mp3,wav,aac,flac',
        ];
    }

    /**
     * Get custom error messages
     */
    public static function messages(): array
    {
        return [
            'required' => 'The :attribute field is required.',
            'email' => 'The :attribute must be a valid email address.',
            'unique' => 'The :attribute has already been taken.',
            'min' => 'The :attribute must be at least :min characters.',
            'max' => 'The :attribute may not be greater than :max characters.',
            'regex' => 'The :attribute format is invalid.',
            'url' => 'The :attribute must be a valid URL.',
            'file' => 'The :attribute must be a file.',
            'mimes' => 'The :attribute must be a file of type: :values.',
            'exists' => 'The selected :attribute is invalid.',
            'confirmed' => 'The :attribute confirmation does not match.',
            'numeric' => 'The :attribute must be a number.',
            'integer' => 'The :attribute must be an integer.',
            'date' => 'The :attribute must be a valid date.',
            'array' => 'The :attribute must be an array.',
            'in' => 'The :attribute is invalid.',
        ];
    }
}
