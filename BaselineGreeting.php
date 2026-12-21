<?php

declare(strict_types=1);

namespace OrgControl;

final class BaselineGreeting
{
    public function forName(string $name): string
    {
        return sprintf('Hello from the trusted owner baseline, %s!', $name);
    }
}
