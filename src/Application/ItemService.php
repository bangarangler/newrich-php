<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Item;
use App\Domain\ItemQuery;
use App\Support\Logger;
use Throwable;

class ItemService
{
    public function __construct(
        private readonly ItemsClient $client,
        private readonly Logger $logger,
    ) {
    }

    /**
     * @return list<string>
     */
    public function getActiveUppercaseNames(): array
    {
        return array_map(
            static fn (Item $item): string => strtoupper($item->name),
            array_values(array_filter(
                $this->fetchItemsSafely(),
                static fn (Item $item): bool => $item->active,
            )),
        );
    }

    /**
     * @return list<Item>
     */
    public function getItems(ItemQuery $query): array
    {
        $items = $this->fetchItemsSafely();

        $items = array_values(array_filter($items, function (Item $item) use ($query): bool {
            if ($query->status === 'active' && !$item->active) {
                return false;
            }

            if ($query->status === 'inactive' && $item->active) {
                return false;
            }

            if ($query->search === '') {
                return true;
            }

            return stripos($item->name, $query->search) !== false;
        }));

        usort($items, function (Item $left, Item $right) use ($query): int {
            $comparison = match ($query->sort) {
                'active' => ($left->active <=> $right->active) ?: strcasecmp($left->name, $right->name),
                default => strcasecmp($left->name, $right->name),
            };

            return $query->direction === 'desc' ? $comparison * -1 : $comparison;
        });

        return $items;
    }

    /**
     * @return list<Item>
     */
    private function fetchItemsSafely(): array
    {
        try {
            return $this->hydrateItems($this->client->fetchItems());
        } catch (FetchException $exception) {
            $this->logger->error(sprintf('Error fetching data: %s', $exception->getMessage()));

            return [];
        } catch (DecodeException) {
            $this->logger->error('Error decoding JSON');

            return [];
        } catch (Throwable $exception) {
            $this->logger->error(sprintf('Unexpected error: %s', $exception->getMessage()));

            return [];
        }
    }

    /**
     * @param array<int, array{name:mixed, active:mixed}> $payload
     * @return list<Item>
     */
    private function hydrateItems(array $payload): array
    {
        $items = [];

        foreach ($payload as $item) {
            if (!is_string($item['name'] ?? null) || !is_bool($item['active'] ?? null)) {
                continue;
            }

            $items[] = new Item($item['name'], $item['active']);
        }

        return $items;
    }
}
