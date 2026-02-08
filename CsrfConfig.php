<?php

declare(strict_types=1);

namespace Nick\PicoCsrf;

use InvalidArgumentException;

final readonly class CsrfConfig
{
    public function __construct(
        public string $headerName = 'X-CSRF-Token',
        public int $tokenLength = 32,       // bytes
        public int $ttl = 900,               // seconds
        public bool $rotateOnSuccess = true,
        public bool $allowReuse = false,
    ) {
        if ($this->tokenLength < 16) {
            throw new InvalidArgumentException('Token length must be at least 16 bytes');
        }

        if ($this->ttl <= 0) {
            throw new InvalidArgumentException('TTL must be greater than zero');
        }
    }
}
