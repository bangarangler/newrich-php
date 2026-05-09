<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\DecodeException;
use App\Application\FetchException;
use App\Application\ItemService;
use App\Application\ItemsClient;
use App\Domain\Item;
use App\Domain\ItemQuery;
use App\Support\Logger;
use PHPUnit\Framework\TestCase;
use Tests\Support\InMemoryLogger;

final class ItemServiceTest extends TestCase
{
    public function testItReturnsUppercaseNamesForActiveItems(): void
    {
        $service = new ItemService(
            new class implements ItemsClient
            {
                public function fetchItems(): array
                {
                    return [
                        ['name' => 'Alice', 'active' => true],
                        ['name' => 'Bob', 'active' => false],
                        ['name' => 'Charlie', 'active' => true],
                    ];
                }
            },
            new class implements Logger
            {
                public function error(string $message): void
                {
                }
            },
        );

        self::assertSame(['ALICE', 'CHARLIE'], $service->getActiveUppercaseNames());
    }

    public function testItReturnsEmptyDataAndLogsOnFetchFailure(): void
    {
        $logger = new InMemoryLogger();

        $service = new ItemService(
            new class implements ItemsClient
            {
                public function fetchItems(): array
                {
                    throw new FetchException('Connection refused');
                }
            },
            $logger,
        );

        self::assertSame([], $service->getActiveUppercaseNames());
        self::assertSame([], $service->getItems(ItemQuery::fromArray([])));
        self::assertContains('Error fetching data: Connection refused', $logger->messages);
    }

    public function testItReturnsEmptyDataAndLogsOnInvalidJson(): void
    {
        $logger = new InMemoryLogger();

        $service = new ItemService(
            new class implements ItemsClient
            {
                public function fetchItems(): array
                {
                    throw new DecodeException('Invalid JSON response');
                }
            },
            $logger,
        );

        self::assertSame([], $service->getActiveUppercaseNames());
        self::assertContains('Error decoding JSON', $logger->messages);
    }

    public function testItFiltersSearchesAndSortsItems(): void
    {
        $service = new ItemService(
            new class implements ItemsClient
            {
                public function fetchItems(): array
                {
                    return [
                        ['name' => 'Charlie', 'active' => true],
                        ['name' => 'Bob', 'active' => false],
                        ['name' => 'Alice', 'active' => true],
                        ['name' => 'Diana', 'active' => false],
                    ];
                }
            },
            new InMemoryLogger(),
        );

        $activeItems = $service->getItems(ItemQuery::fromArray(['status' => 'active']));
        $searchItems = $service->getItems(ItemQuery::fromArray(['search' => 'ia']));
        $descendingByName = $service->getItems(ItemQuery::fromArray(['sort' => 'name', 'direction' => 'desc']));
        $sortedByStatus = $service->getItems(ItemQuery::fromArray(['sort' => 'active', 'direction' => 'asc']));

        self::assertSame([
            ['name' => 'Alice', 'active' => true],
            ['name' => 'Charlie', 'active' => true],
        ], $this->itemsToArrays($activeItems));

        self::assertSame([
            ['name' => 'Diana', 'active' => false],
        ], $this->itemsToArrays($searchItems));

        self::assertSame([
            'Diana',
            'Charlie',
            'Bob',
            'Alice',
        ], array_map(static fn (Item $item): string => $item->name, $descendingByName));

        self::assertSame([
            ['name' => 'Bob', 'active' => false],
            ['name' => 'Diana', 'active' => false],
            ['name' => 'Alice', 'active' => true],
            ['name' => 'Charlie', 'active' => true],
        ], $this->itemsToArrays($sortedByStatus));
    }

    public function testItFallsBackToSafeQueryDefaults(): void
    {
        $service = new ItemService(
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
            new InMemoryLogger(),
        );

        $items = $service->getItems(ItemQuery::fromArray([
            'status' => 'something-else',
            'sort' => 'unsupported',
            'direction' => 'sideways',
        ]));

        self::assertSame(['Alice', 'Bob'], array_map(static fn (Item $item): string => $item->name, $items));
    }

    /**
     * @param list<Item> $items
     * @return list<array{name:string, active:bool}>
     */
    private function itemsToArrays(array $items): array
    {
        return array_map(static fn (Item $item): array => $item->toArray(), $items);
    }
}
