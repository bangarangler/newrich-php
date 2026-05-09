<?php

declare(strict_types=1);

namespace App\Domain;

final readonly class ItemQuery
{
    private const DEFAULT_STATUS = 'all';
    private const DEFAULT_SORT = 'name';
    private const DEFAULT_DIRECTION = 'asc';
    private const ALLOWED_STATUSES = ['all', 'active', 'inactive'];
    private const ALLOWED_SORTS = ['name', 'active'];
    private const ALLOWED_DIRECTIONS = ['asc', 'desc'];

    public function __construct(
        public string $status = self::DEFAULT_STATUS,
        public string $search = '',
        public string $sort = self::DEFAULT_SORT,
        public string $direction = self::DEFAULT_DIRECTION,
    ) {
    }

    /**
     * @param array{status?:mixed, search?:mixed, sort?:mixed, direction?:mixed} $input
     */
    public static function fromArray(array $input): self
    {
        $status = is_string($input['status'] ?? null) ? strtolower($input['status']) : self::DEFAULT_STATUS;
        $search = is_string($input['search'] ?? null) ? trim($input['search']) : '';
        $sort = is_string($input['sort'] ?? null) ? strtolower($input['sort']) : self::DEFAULT_SORT;
        $direction = is_string($input['direction'] ?? null)
            ? strtolower($input['direction'])
            : self::DEFAULT_DIRECTION;

        return new self(
            in_array($status, self::ALLOWED_STATUSES, true) ? $status : self::DEFAULT_STATUS,
            $search,
            in_array($sort, self::ALLOWED_SORTS, true) ? $sort : self::DEFAULT_SORT,
            in_array($direction, self::ALLOWED_DIRECTIONS, true) ? $direction : self::DEFAULT_DIRECTION,
        );
    }
}
