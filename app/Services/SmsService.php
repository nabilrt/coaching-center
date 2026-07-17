<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\SmsLog;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * GreenWeb BD SMS gateway integration (https://sms.greenweb.com.bd).
 *
 * Endpoint: https://api.greenweb.com.bd/api.php
 * Params:   token, to (comma-separated MSISDNs), message
 */
class SmsService
{
    protected string $token;
    protected string $url;

    public function __construct()
    {
        // Runtime setting overrides the .env default so admins can change it in the UI.
        $this->token = (string) (Setting::get('sms_token') ?: config('services.greenweb.token'));
        $this->url = (string) config('services.greenweb.url');
    }

    public function isConfigured(): bool
    {
        return $this->token !== '';
    }

    /**
     * Send an SMS to one recipient and record it in the log.
     *
     * @return array{success: bool, response: string}
     */
    public function send(string $to, string $message, string $type = 'manual', ?int $studentId = null): array
    {
        $to = $this->normalize($to);

        if (! $this->isConfigured()) {
            return $this->log($to, $message, $type, false, 'SMS gateway token not configured.', $studentId);
        }

        if ($to === '') {
            return $this->log($to, $message, $type, false, 'Empty / invalid recipient number.', $studentId);
        }

        try {
            $response = Http::asForm()->timeout(20)->post($this->url, [
                'token' => $this->token,
                'to' => $to,
                'message' => $message,
            ]);

            $body = trim($response->body());
            // GreenWeb returns plain text; treat explicit error keywords as failure.
            $success = $response->successful()
                && ! preg_match('/error|invalid|fail|not\s|insufficient/i', $body);

            return $this->log($to, $message, $type, $success, $body, $studentId);
        } catch (\Throwable $e) {
            Log::error('GreenWeb SMS failed: '.$e->getMessage());

            return $this->log($to, $message, $type, false, $e->getMessage(), $studentId);
        }
    }

    /**
     * Send the same message to many recipients. Returns [sent, failed] counts.
     *
     * @param  array<int, array{to: string, student_id?: int|null}>  $recipients
     * @return array{sent: int, failed: int}
     */
    public function sendBulk(array $recipients, string $message, string $type = 'bulk'): array
    {
        $sent = 0;
        $failed = 0;

        foreach ($recipients as $r) {
            $result = $this->send($r['to'], $message, $type, $r['student_id'] ?? null);
            $result['success'] ? $sent++ : $failed++;
        }

        return ['sent' => $sent, 'failed' => $failed];
    }

    /**
     * Query the GreenWeb account balance (best-effort).
     */
    public function balance(): ?string
    {
        if (! $this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::timeout(15)->get($this->url, [
                'token' => $this->token,
                'balance' => 'true',
            ]);

            return trim($response->body());
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Normalize BD numbers to the 88017XXXXXXXX form the gateway expects.
     */
    public function normalize(string $number): string
    {
        $number = preg_replace('/[^0-9]/', '', $number) ?? '';

        if ($number === '') {
            return '';
        }

        if (str_starts_with($number, '880')) {
            return $number;
        }
        if (str_starts_with($number, '0')) {
            return '88'.$number;
        }
        if (str_starts_with($number, '1') && strlen($number) === 10) {
            return '880'.$number;
        }

        return $number;
    }

    /**
     * Estimate how many SMS segments a message uses (Unicode/Bangla = 70 chars/segment).
     */
    public function segments(string $message): int
    {
        $isUnicode = strlen($message) !== mb_strlen($message);
        $len = mb_strlen($message);
        $perSegment = $isUnicode ? 70 : 160;

        return max(1, (int) ceil($len / $perSegment));
    }

    protected function log(string $to, string $message, string $type, bool $success, string $response, ?int $studentId): array
    {
        SmsLog::create([
            'recipient' => $to,
            'message' => $message,
            'type' => $type,
            'status' => $success ? 'sent' : 'failed',
            'response' => $response,
            'sms_count' => $this->segments($message),
            'student_id' => $studentId,
            'sent_by' => Auth::id(),
        ]);

        return ['success' => $success, 'response' => $response];
    }

    /**
     * Render a template, replacing {placeholders} with values.
     *
     * @param  array<string, string|int|float>  $vars
     */
    public static function render(string $template, array $vars): string
    {
        foreach ($vars as $key => $value) {
            $template = str_replace('{'.$key.'}', (string) $value, $template);
        }

        return $template;
    }
}
