<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\DecodeException;
use App\Application\FetchException;
use App\Application\ItemsClient;
use JsonException;

class RemoteItemsClient implements ItemsClient
{
    public function __construct(private readonly string $url)
    {
    }

    /**
     * @return array<int, array{name:mixed, active:mixed}>
     */
    public function fetchItems(): array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 5,
                'ignore_errors' => true,
                'header' => "Accept: application/json\r\n",
            ],
        ]);

        $response = @file_get_contents($this->url, false, $context);

        if ($response === false) {
            $message = error_get_last()['message'] ?? 'Unknown error';
            throw new FetchException($message);
        }

        try {
            $decoded = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new DecodeException('Invalid JSON response', 0, $exception);
        }

        return is_array($decoded) ? $decoded : [];
    }
}
