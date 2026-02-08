<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Extractor;

use http\Exception\InvalidArgumentException;
use Nick\PicoCsrf\Exception\TokenMissingException;

final class HeaderTokenExtractor implements TokenExtractorInterface
{
    public function __construct(
        private string $headerName = 'X-CSRF-Token',
    ) {}

    public function extract(TokenSource $source): string
    {
        $headers = $source->headers();

        foreach ($headers as $name => $value) {
            if (! is_string($name)) {
                throw new InvalidArgumentException();
            }

            if (strcasecmp($name, $this->headerName) === 0) {
                return is_array($value) ? (string) $value[0] : (string) $value;
            }
        }

        throw new TokenMissingException('CSRF token not found in headers');
    }
}
