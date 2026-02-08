<?php

declare(strict_types=1);

namespace Nick\PicoCsrf;

use InvalidArgumentException;
use Nick\PicoCsrf\Exception\TokenExpiredException;
use Nick\PicoCsrf\Exception\TokenMismatchException;
use Nick\PicoCsrf\Exception\TokenMissingException;
use Nick\PicoCsrf\Storage\TokenStorageInterface;
use Random\RandomException;

final readonly class CsrfManager
{
    public function __construct(
        private TokenStorageInterface $storage,
        private CsrfConfig $config = new CsrfConfig(),
    ) {}

    /**
     * Generate and store a new CSRF token.
     * @throws RandomException
     */
    public function generate(): string
    {
        $length = $this->config->tokenLength;

        if ($length < 1) {
            throw new InvalidArgumentException('Token length must be at least 1');
        }

        $token = new Token(
            bin2hex(random_bytes($length)),
            time() + $this->config->ttl,
        );

        $this->storage->set($token);

        return $token->value;
    }

    /**
     * Validate a provided CSRF token.
     *
     * @throws TokenMissingException
     * @throws TokenExpiredException
     * @throws TokenMismatchException
     * @throws RandomException
     */
    public function validate(string $providedToken): void
    {
        if ($providedToken === '') {
            throw new TokenMissingException('Empty CSRF token provided');
        }

        $stored = $this->storage->get();

        if ($stored === null) {
            throw new TokenMissingException('No CSRF token stored');
        }

        if ($stored->isExpired()) {
            $this->storage->clear();

            throw new TokenExpiredException('CSRF token has expired');
        }

        if (! hash_equals($stored->value, $providedToken)) {
            throw new TokenMismatchException('CSRF token mismatch');
        }

        if ($this->config->rotateOnSuccess) {
            $this->generate();
        } elseif (! $this->config->allowReuse) {
            $this->storage->clear();
        }
    }
}
