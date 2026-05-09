<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Support\Logger;

final class InMemoryLogger implements Logger
{
    /**
     * @var list<string>
     */
    public array $messages = [];

    public function error(string $message): void
    {
        $this->messages[] = $message;
    }
}
