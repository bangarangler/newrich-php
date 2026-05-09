<?php

declare(strict_types=1);

namespace App\Support;

interface Logger
{
    public function error(string $message): void;
}
