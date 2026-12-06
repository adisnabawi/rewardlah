<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Verifies a Cloudflare Turnstile token server-side.
 *
 * @see https://developers.cloudflare.com/turnstile/get-started/server-side-validation/
 */
class Turnstile implements ValidationRule
{
    public const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function __construct(private ?string $ip = null) {}

    public static function enabled(): bool
    {
        return filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key'));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '' || strlen($value) > 2048) {
            $fail('Please complete the security check.');

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post(self::VERIFY_URL, array_filter([
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $value,
                    'remoteip' => $this->ip,
                ]));
        } catch (\Throwable $e) {
            Log::warning('Turnstile verification failed: '.$e->getMessage());
            $fail('The security check could not be verified. Please try again.');

            return;
        }

        if (! $response->successful() || $response->json('success') !== true) {
            $fail('The security check failed. Please try again.');
        }
    }

    /**
     * Validation rules to merge into a form request; empty when Turnstile is not configured.
     *
     * @return array<string, array<int, mixed>>
     */
    public static function rules(?string $ip = null): array
    {
        return self::enabled()
            ? ['cf-turnstile-response' => ['required', new self($ip)]]
            : [];
    }
}
