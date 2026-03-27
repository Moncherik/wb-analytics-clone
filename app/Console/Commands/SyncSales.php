<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('sync:sales')]
#[Description('Command description')]
class SyncSales extends Command
{

    public function handle()
    {
        $page = 1;
    $this->info("Запуск синхронизации Sales...");

    do {
        $response = Http::retry(3, 100)->get('http://109.73.206.144:6969/api/sales', [
            'dateFrom' => '2024-01-01',
            'dateTo'   => now()->format('Y-m-d'),
            'key' => env('WB_API_KEY'),
            'page' => $page
        ]);

        if ($response->failed()) {
            $this->error("Ошибка API на странице $page");
            break;
        }

        $data = $response->json()['data'] ?? $response->json();

        if (empty($data)) {
            $this->info("Продажи загружены полностью.");
            break;
        }

        $this->comment(" Страница $page: сохранение " . count($data) . " строк");
        $bar = $this->output->createProgressBar(count($data));

        foreach ($data as $item) {
            \App\Models\Sale::updateOrCreate(
                ['sale_id' => $item['sale_id']], // sale_id всегда уникален
                [
                    'g_number' => $item['g_number'],
                    'date' => $item['date'],
                    'last_change_date' => $item['last_change_date'],
                    'supplier_article' => $item['supplier_article'],
                    'tech_size' => $item['tech_size'],
                    'barcode' => $item['barcode'],
                    'total_price' => (float)$item['total_price'],
                    'discount_percent' => (int)$item['discount_percent'],
                    'is_supply' => (bool)$item['is_supply'],
                    'is_realization' => (bool)$item['is_realization'],
                    'promo_code_discount' => $item['promo_code_discount'] ?? 0,
                    'warehouse_name' => $item['warehouse_name'],
                    'country_name' => $item['country_name'],
                    'oblast_okrug_name' => $item['oblast_okrug_name'],
                    'region_name' => $item['region_name'],
                    'income_id' => $item['income_id'],
                    'spp' => (int)($item['spp'] ?? 0),
                    'for_pay' => (float)($item['for_pay'] ?? 0),
                    'finished_price' => (float)($item['finished_price'] ?? 0),
                    'price_with_disc' => (float)($item['price_with_disc'] ?? 0),
                    'nm_id' => $item['nm_id'],
                    'subject' => $item['subject'],
                    'category' => $item['category'],
                    'brand' => $item['brand'],
                ]
            );
            $bar->advance();
        }
        
        $bar->finish();
        $this->line("");
        $page++;

    } while ($page <=1);

    $this->info("Синхронизация Sales завершена!");
    }
}
