<?php

namespace App\Services\Export;

use Illuminate\Support\Facades\Http;

readonly class ExportOrderApiClient
{
    public function __construct(
        public string $url,
    ) {}

    public function send(array $payload): bool
    {
        $response = Http::timeout(10)
            ->retry(1, 500)
            ->post($this->url, $payload);

        return $response->successful();
    }
}
