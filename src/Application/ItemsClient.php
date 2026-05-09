<?php

declare(strict_types=1);

namespace App\Application;

interface ItemsClient
{
    /**
     * @return array<int, array{name:mixed, active:mixed}>
     */
    public function fetchItems(): array;
}
