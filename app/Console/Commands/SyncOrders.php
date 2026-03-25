<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Support\Facades\Http;
use Illuminate\Console\Command;

class SyncOrders extends Command
{
    protected $signature = 'sync:orders';
    protected $description = 'Сколько там заказов';

    public function handle()
    {
    $this->info('Начинаем синхронизацию заказов...');
    
    $page = 1;
    $totalSynced = 0;

    do {
        $response = Http::get('http://109.73.206.144:6969/api/orders', [
            'dateFrom' => '2024-01-01',
            'dateTo'   => now()->format('Y-m-d'),
            'key'      => env('WB_API_KEY'),
            'limit'    => 500,
            'page'     => $page
        ]);

        if (!$response->successful()) {
            $this->error('Ошибка API на странице ' . $page . ': ' . $response->status());
            break;
        }

        $json = $response->json();
        $data = $json['data'] ?? []; // Берем данные из ключа data

        if (empty($data)) {
            break; // Если данных на этой странице нет — выходим из цикла
        }

        $this->comment("Обработка страницы {$page}...");
        $bar = $this->output->createProgressBar(count($data));
        $bar->start();

        foreach ($data as $item) {
            \App\Models\Order::updateOrCreate(
                ['g_number' => (string)$item['g_number']], // Приводим к строке на всякий случай
                [
                    'date' => $item['date'],
                    'last_change_date' => $item['last_change_date'],
                    'supplier_article' => $item['supplier_article'],
                    'tech_size' => $item['tech_size'],
                    'barcode' => $item['barcode'],
                    'total_price' => $item['total_price'],
                    'discount_percent' => $item['discount_percent'],
                    'warehouse_name' => $item['warehouse_name'],
                    'oblast' => $item['oblast'],
                    'nm_id' => $item['nm_id'],
                ]
            );
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        
        $totalSynced += count($data);
        $page++;

        // Если пришло меньше 500, значит это была последняя страница
    } while (count($data) <=10);

    $this->info("Синхронизация завершена успешно! Всего заказов: {$totalSynced}");
}
    }
//спасибо джиминай
