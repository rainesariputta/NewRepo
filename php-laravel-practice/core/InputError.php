<?php

namespace Core;

use InvalidArgumentException;

/**
 * Thrown when user input breaks a rule. The message is a stable key
 * (e.g. "receipt.empty"); Messages::fromError() turns it into UI text.
 */
class InputError extends InvalidArgumentException
{
    /** @param array<int, scalar> $args values for the UI message placeholders */
    public function __construct(string $key, private array $args = [])
    {
        parent::__construct($key);
    }

    /** @return array<int, scalar> */
    public function args(): array
    {
        return $this->args;
    }
}
