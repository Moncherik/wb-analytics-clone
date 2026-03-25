<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('test:api')]
#[Description('Проверка структуры API ответов')]
class TestApi extends Command
{
    public function handle()
    {
        $endpoint = 'stocks'; 
        $this->info("Проверяем структуру для: $endpoint");

        $queryParams = 
        [
            'dateFrom' => '2024-01-01',
            'dateTo'   => now()->toDateString(),
            'key'      => env('WB_API_KEY'),
            'limit'    => 1,
            'page'     => 1,
        ];
        $response = Http::get("http://109.73.206.144:6969/api/$endpoint", $queryParams);
    if ($response->failed()) 
        {
            $this->error("Ошибка: {$response->status()} — {$response->reason()}");
            return self::FAILURE;
        }
        $json = $response->json();
        $firstItem = collect($json['data'] ?? $json)->first() ?? 'Данных нет';
        $this->info("--- СТРУКТУРА JSON ---");
        dump($firstItem);
        $this->info("----------------------");

        return self::SUCCESS;
}
    }

