<?php

namespace Modules\Notifikasi\Libraries;

use Config\Database;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

/**
 * Firebase Cloud Messaging (FCM) HTTP v1 sender.
 * Uses Service Account JSON credentials (no extra Composer package needed).
 */
class FcmService
{
    private const CACHE_KEY = 'fcm_oauth2_access_token';
    private const SCOPE     = 'https://www.googleapis.com/auth/firebase.messaging';

    protected ?array $credentials = null;
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client(['timeout' => 8.0, 'connect_timeout' => 4.0]);
        $this->loadCredentials();
    }

    public function isConfigured(): bool
    {
        return is_array($this->credentials)
            && !empty($this->credentials['project_id'])
            && !empty($this->credentials['client_email'])
            && !empty($this->credentials['private_key']);
    }

    /**
     * Send push notification to all active Android devices for a pegawai.
     */
    public function sendToPegawai(int $pegawaiId, string $title, string $body, array $data = []): bool
    {
        if ($pegawaiId <= 0 || !$this->isConfigured()) {
            return false;
        }

        $db = Database::connect();
        if (!$db->tableExists('fcm_tokens')) {
            return false;
        }

        $tokens = $db->table('fcm_tokens')
            ->where('pegawai_id', $pegawaiId)
            ->where('is_active', 1)
            ->get()
            ->getResultArray();

        if (empty($tokens)) {
            return false;
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return false;
        }

        $projectId = $this->credentials['project_id'];
        $endpoint  = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        // FCM data values must all be strings
        $stringData = [];
        foreach ($data as $k => $v) {
            if ($v !== null) {
                $stringData[(string) $k] = (string) $v;
            }
        }
        $stringData['title'] = $title;
        $stringData['body']  = $body;

        $anySuccess = false;
        foreach ($tokens as $row) {
            $fcmToken = trim((string) ($row['fcm_token'] ?? ''));
            if ($fcmToken === '') {
                continue;
            }

            try {
                $this->http->post($endpoint, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $accessToken,
                        'Content-Type'  => 'application/json',
                    ],
                    'json' => [
                        'message' => [
                            'token'        => $fcmToken,
                            'notification' => [
                                'title' => $title,
                                'body'  => $body,
                            ],
                            'data'    => $stringData,
                            'android' => [
                                'priority'     => 'HIGH',
                                'notification' => [
                                    'channel_id' => 'doku_notif_channel',
                                    'sound'      => 'default',
                                ],
                            ],
                        ],
                    ],
                ]);
                $anySuccess = true;
            } catch (RequestException $e) {
                $respBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
                if (
                    str_contains($respBody, 'UNREGISTERED')
                    || str_contains($respBody, 'NOT_FOUND')
                    || str_contains($respBody, 'INVALID_ARGUMENT')
                ) {
                    $db->table('fcm_tokens')
                        ->where('id', $row['id'])
                        ->update([
                            'is_active'  => 0,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                }
                log_message('warning', '[FcmService] Gagal kirim ke token id=' . $row['id'] . ': ' . $e->getMessage());
            } catch (\Throwable $e) {
                log_message('warning', '[FcmService] Error kirim FCM: ' . $e->getMessage());
            }
        }

        return $anySuccess;
    }

    private function loadCredentials(): void
    {
        $path = env('FCM_CREDENTIALS_PATH', WRITEPATH . 'firebase-service-account.json');
        if (!is_string($path) || $path === '' || !is_file($path)) {
            return;
        }

        $raw = @file_get_contents($path);
        if ($raw === false) {
            return;
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $this->credentials = $decoded;
        }
    }

    private function getAccessToken(): ?string
    {
        $cache = cache();
        $cached = $cache->get(self::CACHE_KEY);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        if (!$this->isConfigured()) {
            return null;
        }

        $now = time();
        $header = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claim  = $this->base64UrlEncode(json_encode([
            'iss'   => $this->credentials['client_email'],
            'scope' => self::SCOPE,
            'aud'   => 'https://oauth2.googleapis.com/token',
            'iat'   => $now,
            'exp'   => $now + 3600,
        ]));

        $signingInput = $header . '.' . $claim;
        $signature    = '';
        $ok = @openssl_sign($signingInput, $signature, $this->credentials['private_key'], OPENSSL_ALGO_SHA256);
        if (!$ok) {
            log_message('error', '[FcmService] Gagal sign JWT dengan private_key Firebase.');
            return null;
        }

        $jwt = $signingInput . '.' . $this->base64UrlEncode($signature);

        try {
            $response = $this->http->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion'  => $jwt,
                ],
            ]);
            $json = json_decode((string) $response->getBody(), true);
            $token = $json['access_token'] ?? null;
            if (is_string($token) && $token !== '') {
                $cache->save(self::CACHE_KEY, $token, 3000);
                return $token;
            }
        } catch (\Throwable $e) {
            log_message('error', '[FcmService] Gagal memperoleh OAuth2 access token: ' . $e->getMessage());
        }

        return null;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
