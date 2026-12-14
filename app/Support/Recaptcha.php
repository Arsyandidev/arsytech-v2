<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class Recaptcha
{
    public static function enabled(): bool
    {
        return filled(config('services.recaptcha.site_key')) && filled(config('services.recaptcha.secret_key'));
    }

    public static function siteKey(): ?string
    {
        return config('services.recaptcha.site_key');
    }

    public static function verify(?string $token, string $action, ?string $ip = null): bool
    {
        if (! static::enabled()) {
            return true;
        }

        if (blank($token)) {
            return false;
        }

        try {
            $result = Http::asForm()
                ->timeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', array_filter([
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]))
                ->json();
        } catch (Throwable $e) {
            Log::warning('Verifikasi reCAPTCHA gagal dihubungi', ['error' => $e->getMessage()]);

            return false;
        }

        $passed = ($result['success'] ?? false) === true
            && ($result['action'] ?? null) === $action
            && (float) ($result['score'] ?? 0) >= (float) config('services.recaptcha.min_score', 0.5);

        if (! $passed) {
            Log::info('reCAPTCHA menolak permintaan', [
                'action' => $result['action'] ?? null,
                'score' => $result['score'] ?? null,
                'errors' => $result['error-codes'] ?? [],
                'ip' => $ip,
            ]);
        }

        return $passed;
    }
}
