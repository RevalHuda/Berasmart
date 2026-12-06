<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;
use Throwable;

class MidtransService
{
    public function configureSdk(): void
    {
        $serverKey = $this->configuredKey('midtrans.server_key');
        $clientKey = $this->configuredKey('midtrans.client_key');
        $isProduction = filter_var(
            config('midtrans.is_production'),
            FILTER_VALIDATE_BOOLEAN,
            FILTER_NULL_ON_FAILURE
        );

        if ($isProduction !== false) {
            throw new RuntimeException(
                'The Midtrans integration is configured for Sandbox only.'
            );
        }

        if (
            str_starts_with($serverKey, 'Mid-server-') ||
            str_starts_with($clientKey, 'Mid-client-')
        ) {
            throw new RuntimeException(
                'Production Midtrans credentials cannot be used with Sandbox.'
            );
        }

        Config::$serverKey = $serverKey;
        Config::$clientKey = $clientKey;
        Config::$isProduction = false;
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);
        Config::$appendNotifUrl = null;
        Config::$overrideNotifUrl = $this->notificationUrl();
        Config::$paymentIdempotencyKey = null;
        Config::$curlOptions = [];
    }

    /**
     * @return array{
     *     server_key_configured: bool,
     *     server_key_environment: string,
     *     server_key_has_outer_whitespace: bool,
     *     server_key_sdk_matches: bool,
     *     client_key_configured: bool,
     *     client_key_environment: string,
     *     client_key_has_outer_whitespace: bool,
     *     client_key_sdk_matches: bool,
     *     sandbox_active: bool,
     *     snap_endpoint: string,
     *     config_cached: bool
     * }
     */
    public static function safeConfigurationDiagnostics(): array
    {
        $serverKey = config('midtrans.server_key');
        $clientKey = config('midtrans.client_key');
        $serverKeyValue = is_string($serverKey) ? $serverKey : '';
        $clientKeyValue = is_string($clientKey) ? $clientKey : '';

        return [
            'server_key_configured' => trim($serverKeyValue) !== '',
            'server_key_environment' => self::keyEnvironment(
                $serverKeyValue,
                'SB-Mid-server-',
                'Mid-server-'
            ),
            'server_key_has_outer_whitespace' => $serverKeyValue !== trim($serverKeyValue),
            'server_key_sdk_matches' => trim($serverKeyValue) !== '' &&
                hash_equals(trim($serverKeyValue), (string) Config::$serverKey),
            'client_key_configured' => trim($clientKeyValue) !== '',
            'client_key_environment' => self::keyEnvironment(
                $clientKeyValue,
                'SB-Mid-client-',
                'Mid-client-'
            ),
            'client_key_has_outer_whitespace' => $clientKeyValue !== trim($clientKeyValue),
            'client_key_sdk_matches' => trim($clientKeyValue) !== '' &&
                hash_equals(trim($clientKeyValue), (string) Config::$clientKey),
            'sandbox_active' => Config::$isProduction === false &&
                filter_var(
                    config('midtrans.is_production'),
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                ) === false,
            'snap_endpoint' => Config::getSnapBaseUrl(),
            'config_cached' => app()->configurationIsCached(),
        ];
    }

    public function createTransaction(array $parameters): object
    {
        $this->configureSdk();

        return Snap::createTransaction($parameters);
    }

    public function getSnapToken(array $parameters): string
    {
        $this->configureSdk();

        return Snap::getSnapToken($parameters);
    }

    public function transactionStatus(string $orderId): object
    {
        $this->configureSdk();

        return Transaction::status($orderId);
    }

    public function verifyNotificationSignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signature
    ): bool {
        $serverKey = $this->configuredKey('midtrans.server_key');
        $expectedSignature = hash(
            'sha512',
            $orderId.$statusCode.$grossAmount.$serverKey
        );

        return hash_equals($expectedSignature, $signature);
    }

    /**
     * @return array{
     *     exception_class: class-string<Throwable>,
     *     exception_message: string,
     *     exception_code: int,
     *     midtrans_http_status: ?int,
     *     midtrans_response_message: ?string
     * }
     */
    public static function safeExceptionLogContext(Throwable $exception): array
    {
        $message = $exception->getMessage();
        $responseMessage = null;
        $httpStatus = $exception->getCode();

        if (! is_int($httpStatus) || $httpStatus < 100 || $httpStatus > 599) {
            $httpStatus = null;
        }

        if (
            preg_match('/HTTP status code:\s*(\d{3})/i', $message, $statusMatch) === 1
        ) {
            $httpStatus ??= (int) $statusMatch[1];
        }

        if (preg_match('/API response:\s*(\{.*\})/s', $message, $responseMatch) === 1) {
            $response = json_decode($responseMatch[1]);

            if (is_object($response)) {
                foreach (['error', 'status_message', 'message'] as $field) {
                    if (
                        isset($response->{$field}) &&
                        is_string($response->{$field})
                    ) {
                        $responseMessage = $response->{$field};

                        break;
                    }
                }
            }

            $message = preg_replace(
                '/API response:\s*\{.*\}/s',
                'API response: [details omitted]',
                $message
            ) ?? '[Exception message could not be sanitized]';
        }

        foreach (['midtrans.server_key', 'midtrans.client_key'] as $key) {
            $secret = config($key);

            if (is_string($secret) && $secret !== '') {
                $message = str_replace($secret, '[REDACTED]', $message);
            }
        }

        $message = preg_replace(
            '/(authorization\s*[:=]\s*)(?:(?:basic|bearer)\s+)?[^\s,;"\'}]+/i',
            '$1[REDACTED]',
            $message
        ) ?? '[Exception message could not be sanitized]';
        $message = preg_replace(
            '/(["\']?(?:server[_-]?key|client[_-]?key|password|secret|authorization|access[_-]?token|refresh[_-]?token|token)["\']?\s*[:=]\s*["\']?)[^,"\'}\s]+/i',
            '$1[REDACTED]',
            $message
        ) ?? '[Exception message could not be sanitized]';

        if ($responseMessage !== null) {
            $responseMessage = self::sanitizeDiagnosticText($responseMessage);
        }

        return [
            'exception_class' => $exception::class,
            'exception_message' => $message,
            'exception_code' => $exception->getCode(),
            'midtrans_http_status' => $httpStatus,
            'midtrans_response_message' => $responseMessage,
        ];
    }

    private function configuredKey(string $key): string
    {
        $value = config($key);

        if (! is_string($value) || trim($value) === '') {
            throw new RuntimeException(
                'Midtrans credentials are not configured.'
            );
        }

        return trim($value);
    }

    private function notificationUrl(): string
    {
        $configuredUrl = config('midtrans.notification_url');
        $hasConfiguredUrl = is_string($configuredUrl) && trim($configuredUrl) !== '';
        $url = $hasConfiguredUrl
            ? trim($configuredUrl)
            : route('midtrans.notifikasi');
        $parts = parse_url($url);
        $host = is_array($parts) && isset($parts['host'])
            ? strtolower(rtrim(trim($parts['host'], '[]'), '.'))
            : '';
        $path = is_array($parts) && isset($parts['path'])
            ? rtrim($parts['path'], '/')
            : '';
        $isTestingFallback = ! $hasConfiguredUrl && app()->environment('testing');
        $isLocalHost = $host === 'localhost' ||
            str_ends_with($host, '.localhost') ||
            str_ends_with($host, '.local') ||
            str_ends_with($host, '.test') ||
            str_ends_with($host, '.internal');
        $isNonPublicIp = filter_var($host, FILTER_VALIDATE_IP) !== false &&
            filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) === false;

        if (
            filter_var($url, FILTER_VALIDATE_URL) === false ||
            ! is_array($parts) ||
            $path !== '/midtrans/notifikasi' ||
            isset($parts['user']) ||
            isset($parts['pass']) ||
            isset($parts['query']) ||
            isset($parts['fragment']) ||
            (
                strtolower((string) ($parts['scheme'] ?? '')) !== 'https' &&
                ! $isTestingFallback
            ) ||
            (
                ! $isTestingFallback &&
                ($isLocalHost || $isNonPublicIp)
            )
        ) {
            throw new RuntimeException(
                'Midtrans notification URL must be a publicly reachable HTTPS URL ending in /midtrans/notifikasi.'
            );
        }

        return $url;
    }

    private static function keyEnvironment(
        string $key,
        string $sandboxPrefix,
        string $productionPrefix
    ): string {
        if (str_starts_with(trim($key), $sandboxPrefix)) {
            return 'sandbox';
        }

        if (str_starts_with(trim($key), $productionPrefix)) {
            return 'production';
        }

        return 'unrecognized';
    }

    private static function sanitizeDiagnosticText(string $text): string
    {
        foreach (['midtrans.server_key', 'midtrans.client_key'] as $key) {
            $secret = config($key);

            if (is_string($secret) && $secret !== '') {
                $text = str_replace($secret, '[REDACTED]', $text);
            }
        }

        $text = preg_replace(
            '/(authorization\s*[:=]\s*)(?:(?:basic|bearer)\s+)?[^\s,;"\'}]+/i',
            '$1[REDACTED]',
            $text
        ) ?? '[Message omitted]';

        $text = preg_replace(
            '/(["\']?(?:server[_-]?key|client[_-]?key|password|secret|authorization|access[_-]?token|refresh[_-]?token|token)["\']?\s*[:=]\s*["\']?)[^,"\'}\s]+/i',
            '$1[REDACTED]',
            $text
        ) ?? '[Message omitted]';

        return mb_substr($text, 0, 300);
    }
}
