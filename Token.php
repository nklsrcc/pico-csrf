<?php

declare(strict_types=1);

namespace Nick\PicoCsrf;

final readonly class Token
{
    public function __construct(
        public string $value,
        public int $expiresAt,
    ) {}

    public function isExpired(): bool
    {
        return time() >= $this->expiresAt;
    }
}
