<?php

declare(strict_types=1);

namespace App\Http;

use App\Application\ItemService;
use App\Domain\ItemQuery;

class ItemsController
{
    public function __construct(private readonly ItemService $service)
    {
    }

    /**
     * @param array{status?:mixed, search?:mixed, sort?:mixed, direction?:mixed} $queryParams
     * @return array{
     *     data:list<array{name:string, active:bool}>,
     *     meta:array{status:string, search:string, sort:string, direction:string, count:int}
     * }
     */
    public function index(array $queryParams): array
    {
        $query = ItemQuery::fromArray($queryParams);
        $items = $this->service->getItems($query);

        return [
            'data' => array_map(static fn ($item): array => $item->toArray(), $items),
            'meta' => [
                'status' => $query->status,
                'search' => $query->search,
                'sort' => $query->sort,
                'direction' => $query->direction,
                'count' => count($items),
            ],
        ];
    }
}
