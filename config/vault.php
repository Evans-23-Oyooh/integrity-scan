<?php

/**
 * Secure Vault Configuration
 * 
 * This configuration file manages sensitive credentials using environment variables
 * and supports multiple vault backends (AWS Secrets Manager, HashiCorp Vault, etc.)
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Vault Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "env", "aws-secrets", "vault", "azure-keyvault"
    | Default: "env" (uses .env file with encryption)
    |
    */
    'driver' => env('VAULT_DRIVER', 'env'),

    /*
    |--------------------------------------------------------------------------
    | AWS Secrets Manager Configuration
    |--------------------------------------------------------------------------
    */
    'aws' => [
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        'secret_name' => env('AWS_SECRET_NAME', 'integrityscan/production'),
        'cache_ttl' => env('AWS_SECRET_CACHE_TTL', 3600), // 1 hour
    ],

    /*
    |--------------------------------------------------------------------------
    | HashiCorp Vault Configuration
    |--------------------------------------------------------------------------
    */
    'vault' => [
        'address' => env('VAULT_ADDR', 'http://localhost:8200'),
        'token' => env('VAULT_TOKEN'),
        'path' => env('VAULT_PATH', 'secret/data/integrityscan'),
        'cache_ttl' => env('VAULT_CACHE_TTL', 3600),
    ],

    /*
    |--------------------------------------------------------------------------
    | Azure Key Vault Configuration
    |--------------------------------------------------------------------------
    */
    'azure' => [
        'vault_name' => env('AZURE_VAULT_NAME'),
        'client_id' => env('AZURE_CLIENT_ID'),
        'client_secret' => env('AZURE_CLIENT_SECRET'),
        'tenant_id' => env('AZURE_TENANT_ID'),
        'cache_ttl' => env('AZURE_CACHE_TTL', 3600),
    ],

    /*
    |--------------------------------------------------------------------------
    | Sensitive Keys to Protect
    |--------------------------------------------------------------------------
    |
    | List of environment variables that should be retrieved from vault
    |
    */
    'protected_keys' => [
        'PAYSTACK_SECRET_KEY',
        'PAYSTACK_PUBLIC_KEY',
        'ELEVENLABS_API_KEY',
        'AWS_ACCESS_KEY_ID',
        'AWS_SECRET_ACCESS_KEY',
        'DB_PASSWORD',
        'MAIL_PASSWORD',
        'REDIS_PASSWORD',
        'APP_KEY',
    ],

    /*
    |--------------------------------------------------------------------------
    | Encryption Configuration
    |--------------------------------------------------------------------------
    |
    | Encrypt sensitive data at rest in the database
    |
    */
    'encryption' => [
        'enabled' => env('VAULT_ENCRYPTION_ENABLED', true),
        'cipher' => env('VAULT_CIPHER', 'AES-256-CBC'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Logging
    |--------------------------------------------------------------------------
    |
    | Log all vault access for security auditing
    |
    */
    'audit' => [
        'enabled' => env('VAULT_AUDIT_ENABLED', true),
        'log_channel' => env('VAULT_LOG_CHANNEL', 'vault'),
    ],
];
