<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Extractor;

final readonly class TokenSource
{
    /**
     * @param array<int|string, string|string[]> $headers
     * @param array<int|string, string|string[]> $body
     * @param array<int|string, string|string[]> $cookies
     */
    public function __construct(
        private array $headers = [],
        private array $body = [],
        private array $cookies = [],
    ) {}

    /**
     * @return array<int|string, string|string[]>
     */
    public function headers(): array
    {
        return $this->headers;
    }

    /**
     * @return array<int|string, string|string[]>
     */
    public function body(): array
    {
        return $this->body;
    }

    /**
     * @return array<int|string, string|string[]>
     */
    public function cookies(): array
    {
        return $this->cookies;
    }
}
