<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Extractor;

use Nick\PicoCsrf\Exception\TokenMissingException;

final class CookieTokenExtractor implements TokenExtractorInterface
{
    public function __construct(
        private string $cookieName = '_csrf_token',
    ) {}

    public function extract(TokenSource $source): string
    {
        $cookies = $source->cookies();

        if (! isset($cookies[$this->cookieName])) {
            throw new TokenMissingException('CSRF token not found in the cookies');
        }

        if (! is_array($cookies[$this->cookieName])) {
            return (string) $cookies[$this->cookieName];
        }

        throw new TokenMissingException('CSRF token not found in the cookies');
    }

}
