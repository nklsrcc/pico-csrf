<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Extractor;

use Nick\PicoCsrf\Exception\TokenMissingException;

final class BodyTokenExtractor implements TokenExtractorInterface
{
    public function __construct(
        private string $fieldName = '_csrf_token',
    ) {}

    public function extract(TokenSource $source): string
    {
        $body = $source->body();

        if (! isset($body[$this->fieldName])) {
            throw new TokenMissingException('CSRF token not found in body');
        }

        if (! is_array(($body[$this->fieldName]))) {
            return (string) $body[$this->fieldName];
        }

        throw new TokenMissingException('CSRF token not found in body');
    }
}
