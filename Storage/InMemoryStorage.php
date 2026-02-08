<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Storage;

use Nick\PicoCsrf\Token;

final class InMemoryStorage implements TokenStorageInterface
{
    private ?Token $token = null;

    public function get(): ?Token
    {
        return $this->token;
    }

    public function set(Token $token): void
    {
        $this->token = $token;
    }

    public function clear(): void
    {
        $this->token = null;
    }
}
