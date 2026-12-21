<?php

namespace App\Exceptions;

use RuntimeException;

class WebsiteNotReadyException extends RuntimeException
{
    /** @param list<string> $problems */
    public function __construct(public readonly array $problems)
    {
        parent::__construct('The website cannot be published yet: '.implode(' ', $problems));
    }
}
