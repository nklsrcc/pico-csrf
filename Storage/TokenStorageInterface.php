<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Storage;

use Nick\PicoCsrf\Token;

interface TokenStorageInterface
{
    public function get(): ?Token;

    public function set(Token $token): void;

    public function clear(): void;
}
