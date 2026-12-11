<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class Desk2App
{
    private function http(): PendingRequest
    {
        return Http::baseUrl(config('services.desk2app.url'))
            ->withToken(config('services.desk2app.key'))
            ->acceptJson()
            ->timeout(10);
    }

    private function call(string $method, string $path, array $payload = []): array
    {
        $res = $this->http()->send($method, $path, $payload ? ['json' => $payload] : []);
        if ($res->failed()) {
            throw new Desk2AppException($res->status(), $res->json('error.code', 'http_error'));
        }

        return $res->json();
    }

    public function createPairing(string $userId, ?string $displayName = null): array
    {
        return $this->call('POST', '/v1/pairing-tokens', ['userId' => $userId, 'displayName' => $displayName]);
    }

    public function sendNotification(array $fields): array
    {
        return $this->call('POST', '/v1/notifications', $fields);
    }

    public function requestApproval(array $fields): array
    {
        return $this->call('POST', '/v1/approvals', $fields);
    }

    public function getApproval(string $id): array
    {
        return $this->call('GET', '/v1/approvals/'.rawurlencode($id));
    }

    /** Verify the desk2app-signature header: t=<unix>,v1=<hex HMAC-SHA256 of "<t>.<raw body>">. */
    public function verifyWebhook(string $raw, ?string $header, int $tolerance = 300): array
    {
        $parts = [];
        foreach (explode(',', (string) $header) as $part) {
            [$k, $v] = array_pad(explode('=', trim($part), 2), 2, '');
            $parts[$k] = $v;
        }
        $t = (int) ($parts['t'] ?? 0);
        $v1 = (string) ($parts['v1'] ?? '');
        if (! $t || abs(time() - $t) > $tolerance) {
            throw new RuntimeException('stale or missing timestamp');
        }
        $expected = hash_hmac('sha256', $t.'.'.$raw, (string) config('services.desk2app.webhook_secret'));
        if (! hash_equals($expected, $v1)) {
            throw new RuntimeException('bad signature');
        }

        return json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
    }
}
