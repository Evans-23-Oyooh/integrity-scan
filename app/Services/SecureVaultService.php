<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Exception;

class SecureVaultService
{
    private $driver;
    private $config;
    private $cachePrefix = 'vault:';

    public function __construct()
    {
        $this->config = config('vault');
        $this->driver = $this->config['driver'];
    }

    /**
     * Retrieve a secret from the vault
     */
    public function get(string $key, $default = null)
    {
        try {
            // Check cache first
            $cached = $this->getFromCache($key);
            if ($cached !== null) {
                return $cached;
            }

            // Retrieve from vault backend
            $value = match ($this->driver) {
                'env' => $this->getFromEnv($key),
                'aws-secrets' => $this->getFromAwsSecrets($key),
                'vault' => $this->getFromHashiCorpVault($key),
                'azure-keyvault' => $this->getFromAzureKeyVault($key),
                default => env($key, $default),
            };

            // Cache the result
            if ($value !== null) {
                $this->cacheSecret($key, $value);
            }

            // Audit log
            $this->auditLog('SECRET_RETRIEVED', $key);

            return $value ?? $default;
        } catch (Exception $e) {
            Log::error('Vault retrieval failed', [
                'key' => $key,
                'driver' => $this->driver,
                'error' => $e->getMessage(),
            ]);

            return $default;
        }
    }

    /**
     * Store a secret in the vault
     */
    public function put(string $key, $value): bool
    {
        try {
            $result = match ($this->driver) {
                'env' => $this->putInEnv($key, $value),
                'aws-secrets' => $this->putInAwsSecrets($key, $value),
                'vault' => $this->putInHashiCorpVault($key, $value),
                'azure-keyvault' => $this->putInAzureKeyVault($key, $value),
                default => false,
            };

            if ($result) {
                $this->cacheSecret($key, $value);
                $this->auditLog('SECRET_STORED', $key);
            }

            return $result;
        } catch (Exception $e) {
            Log::error('Vault storage failed', [
                'key' => $key,
                'driver' => $this->driver,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Delete a secret from the vault
     */
    public function delete(string $key): bool
    {
        try {
            $result = match ($this->driver) {
                'env' => false, // Cannot delete from .env
                'aws-secrets' => $this->deleteFromAwsSecrets($key),
                'vault' => $this->deleteFromHashiCorpVault($key),
                'azure-keyvault' => $this->deleteFromAzureKeyVault($key),
                default => false,
            };

            if ($result) {
                Cache::forget($this->cachePrefix . $key);
                $this->auditLog('SECRET_DELETED', $key);
            }

            return $result;
        } catch (Exception $e) {
            Log::error('Vault deletion failed', [
                'key' => $key,
                'driver' => $this->driver,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get secret from environment variables
     */
    private function getFromEnv(string $key)
    {
        return env($key);
    }

    /**
     * Put secret in environment (not recommended for production)
     */
    private function putInEnv(string $key, $value): bool
    {
        // This is a placeholder - in production, use actual vault
        Log::warning('Attempting to store secret in .env - use proper vault backend');
        return false;
    }

    /**
     * Get secret from AWS Secrets Manager
     */
    private function getFromAwsSecrets(string $key)
    {
        try {
            $client = new \Aws\SecretsManager\SecretsManagerClient([
                'region' => $this->config['aws']['region'],
                'version' => 'latest',
            ]);

            $secretName = $this->config['aws']['secret_name'];
            $result = $client->getSecretValue(['SecretId' => $secretName]);

            $secret = json_decode($result['SecretString'], true);
            return $secret[$key] ?? null;
        } catch (Exception $e) {
            Log::error('AWS Secrets Manager error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Put secret in AWS Secrets Manager
     */
    private function putInAwsSecrets(string $key, $value): bool
    {
        try {
            $client = new \Aws\SecretsManager\SecretsManagerClient([
                'region' => $this->config['aws']['region'],
                'version' => 'latest',
            ]);

            $secretName = $this->config['aws']['secret_name'];
            $result = $client->getSecretValue(['SecretId' => $secretName]);
            $secret = json_decode($result['SecretString'], true);
            $secret[$key] = $value;

            $client->putSecretValue([
                'SecretId' => $secretName,
                'SecretString' => json_encode($secret),
            ]);

            return true;
        } catch (Exception $e) {
            Log::error('AWS Secrets Manager put error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Delete secret from AWS Secrets Manager
     */
    private function deleteFromAwsSecrets(string $key): bool
    {
        try {
            $client = new \Aws\SecretsManager\SecretsManagerClient([
                'region' => $this->config['aws']['region'],
                'version' => 'latest',
            ]);

            $secretName = $this->config['aws']['secret_name'];
            $result = $client->getSecretValue(['SecretId' => $secretName]);
            $secret = json_decode($result['SecretString'], true);
            unset($secret[$key]);

            $client->putSecretValue([
                'SecretId' => $secretName,
                'SecretString' => json_encode($secret),
            ]);

            return true;
        } catch (Exception $e) {
            Log::error('AWS Secrets Manager delete error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get secret from HashiCorp Vault
     */
    private function getFromHashiCorpVault(string $key)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->get(
                $this->config['vault']['address'] . '/v1/' . $this->config['vault']['path'],
                [
                    'headers' => [
                        'X-Vault-Token' => $this->config['vault']['token'],
                    ],
                ]
            );

            $data = json_decode($response->getBody(), true);
            return $data['data']['data'][$key] ?? null;
        } catch (Exception $e) {
            Log::error('HashiCorp Vault error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Put secret in HashiCorp Vault
     */
    private function putInHashiCorpVault(string $key, $value): bool
    {
        try {
            $client = new \GuzzleHttp\Client();
            $client->post(
                $this->config['vault']['address'] . '/v1/' . $this->config['vault']['path'],
                [
                    'headers' => [
                        'X-Vault-Token' => $this->config['vault']['token'],
                    ],
                    'json' => [$key => $value],
                ]
            );

            return true;
        } catch (Exception $e) {
            Log::error('HashiCorp Vault put error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Delete secret from HashiCorp Vault
     */
    private function deleteFromHashiCorpVault(string $key): bool
    {
        try {
            $client = new \GuzzleHttp\Client();
            $client->delete(
                $this->config['vault']['address'] . '/v1/' . $this->config['vault']['path'] . '?list=true',
                [
                    'headers' => [
                        'X-Vault-Token' => $this->config['vault']['token'],
                    ],
                ]
            );

            return true;
        } catch (Exception $e) {
            Log::error('HashiCorp Vault delete error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get secret from Azure Key Vault
     */
    private function getFromAzureKeyVault(string $key)
    {
        try {
            $token = $this->getAzureToken();
            $client = new \GuzzleHttp\Client();
            $response = $client->get(
                'https://' . $this->config['azure']['vault_name'] . '.vault.azure.net/secrets/' . $key . '?api-version=7.3',
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]
            );

            $data = json_decode($response->getBody(), true);
            return $data['value'] ?? null;
        } catch (Exception $e) {
            Log::error('Azure Key Vault error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Put secret in Azure Key Vault
     */
    private function putInAzureKeyVault(string $key, $value): bool
    {
        try {
            $token = $this->getAzureToken();
            $client = new \GuzzleHttp\Client();
            $client->put(
                'https://' . $this->config['azure']['vault_name'] . '.vault.azure.net/secrets/' . $key . '?api-version=7.3',
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                    ],
                    'json' => ['value' => $value],
                ]
            );

            return true;
        } catch (Exception $e) {
            Log::error('Azure Key Vault put error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Delete secret from Azure Key Vault
     */
    private function deleteFromAzureKeyVault(string $key): bool
    {
        try {
            $token = $this->getAzureToken();
            $client = new \GuzzleHttp\Client();
            $client->delete(
                'https://' . $this->config['azure']['vault_name'] . '.vault.azure.net/secrets/' . $key . '?api-version=7.3',
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]
            );

            return true;
        } catch (Exception $e) {
            Log::error('Azure Key Vault delete error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get Azure authentication token
     */
    private function getAzureToken()
    {
        $cacheKey = 'azure_token';
        $cached = Cache::get($cacheKey);

        if ($cached) {
            return $cached;
        }

        $client = new \GuzzleHttp\Client();
        $response = $client->post(
            'https://login.microsoftonline.com/' . $this->config['azure']['tenant_id'] . '/oauth2/v2.0/token',
            [
                'form_params' => [
                    'client_id' => $this->config['azure']['client_id'],
                    'client_secret' => $this->config['azure']['client_secret'],
                    'scope' => 'https://vault.azure.net/.default',
                    'grant_type' => 'client_credentials',
                ],
            ]
        );

        $data = json_decode($response->getBody(), true);
        $token = $data['access_token'];

        Cache::put($cacheKey, $token, now()->addSeconds($data['expires_in'] - 60));

        return $token;
    }

    /**
     * Cache a secret
     */
    private function cacheSecret(string $key, $value): void
    {
        $ttl = $this->config[$this->driver]['cache_ttl'] ?? 3600;
        Cache::put($this->cachePrefix . $key, $value, now()->addSeconds($ttl));
    }

    /**
     * Get secret from cache
     */
    private function getFromCache(string $key)
    {
        return Cache::get($this->cachePrefix . $key);
    }

    /**
     * Audit log vault access
     */
    private function auditLog(string $action, string $key): void
    {
        if (!$this->config['audit']['enabled']) {
            return;
        }

        Log::channel($this->config['audit']['log_channel'])->info('Vault Access', [
            'action' => $action,
            'key' => $key,
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'timestamp' => now(),
        ]);
    }
}
