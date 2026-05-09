<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\ItemService;
use App\Application\ItemsClient;
use App\Http\ItemsController;
use App\Support\Logger;
use PHPUnit\Framework\TestCase;

final class ItemsControllerTest extends TestCase
{
    public function testItReturnsDataAndMetaForTheEndpointResponseShape(): void
    {
        $controller = new ItemsController(new ItemService(
            new class implements ItemsClient
            {
                public function fetchItems(): array
                {
                    return [
                        ['name' => 'Bob', 'active' => false],
                        ['name' => 'Alice', 'active' => true],
                    ];
                }
            },
            new class implements Logger
            {
                public function error(string $message): void
                {
                }
            },
        ));

        self::assertSame([
            'data' => [
                ['name' => 'Alice', 'active' => true],
                ['name' => 'Bob', 'active' => false],
            ],
            'meta' => [
                'status' => 'all',
                'search' => '',
                'sort' => 'name',
                'direction' => 'asc',
                'count' => 2,
            ],
        ], $controller->index([
            'status' => 'all',
            'search' => '',
            'sort' => 'name',
            'direction' => 'asc',
        ]));
    }
}
