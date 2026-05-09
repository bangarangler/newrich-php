<?php

declare(strict_types=1);

namespace App\Domain;

final readonly class Item
{
    public function __construct(public string $name, public bool $active)
    {
    }

    /**
     * @return array{name:string, active:bool}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'active' => $this->active,
        ];
    }
}
