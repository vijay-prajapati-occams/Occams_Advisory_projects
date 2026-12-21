<?php

namespace App\Services\Domains;

final readonly class VerificationResult
{
    private function __construct(public bool $verified, public ?string $method = null, public ?string $error = null) {}

    public static function ok(string $method): self
    {
        return new self(true, $method);
    }

    public static function failed(string $error): self
    {
        return new self(false, null, $error);
    }
}
