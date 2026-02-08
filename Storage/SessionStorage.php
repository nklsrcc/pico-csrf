<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Storage;

use http\Exception\InvalidArgumentException;
use Nick\PicoCsrf\Token;
use RuntimeException;

final class SessionStorage implements TokenStorageInterface
{
    private string $key;

    public function __construct(string $key = '_pico_csrf_token')
    {
        $this->key = $key;
    }

    public function get(): ?Token
    {
        if (! isset($_SESSION[$this->key])) {
            return null;
        }

        $data = $_SESSION[$this->key];

        if (! is_array($data) || ! isset($data['value'], $data['expires_at'])) {
            return null;
        }

        if (! is_string($data['value'])) {
            throw new InvalidArgumentException();
        }

        if (! is_int($data['expires_at'])) {
            throw new InvalidArgumentException();
        }

        return new Token(
            $data['value'],
            $data['expires_at'],
        );
    }

    public function set(Token $token): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new RuntimeException('Session must be started before using SessionStorage');
        }

        $_SESSION[$this->key] = [
            'value' => $token->value,
            'expires_at' => $token->expiresAt,
        ];
    }

    public function clear(): void
    {
        unset($_SESSION[$this->key]);
    }
}
