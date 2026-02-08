<?php

declare(strict_types=1);

namespace Nick\PicoCsrf\Extractor;

use Nick\PicoCsrf\Exception\TokenMissingException;

interface TokenExtractorInterface
{
    /**
     * @throws TokenMissingException
     */
    public function extract(TokenSource $source): string;
}
