<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Support\Logger;

class FileLogger implements Logger
{
    public function __construct(private readonly string $logFile)
    {
    }

    public function error(string $message): void
    {
        file_put_contents(
            $this->logFile,
            sprintf("%s %s%s", date('c'), $message, PHP_EOL),
            FILE_APPEND,
        );
    }
}
