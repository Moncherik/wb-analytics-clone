<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('sync:incomes')]
#[Description('Command description')]
class SyncIncomes extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $page = 1;
    $this->info("Запуск синхронизации Incomes...");

    do {
        $response = Http::retry(3, 100)->get('http://109.73.206.144:6969/api/incomes', [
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
            $this->info("Данные закончились на странице $page.");
            break;
        }

        $this->comment(" Обработка страницы $page (" . count($data) . " записей)");
        $bar = $this->output->createProgressBar(count($data));

        foreach ($data as $item) {
            \App\Models\Income::updateOrCreate(
                // Уникальная пара для идентификации записи
                ['income_id' => $item['income_id'], 'barcode' => $item['barcode']], 
                [
                    'number' => $item['number'] ?? '',
                    'date' => $item['date'],
                    'last_change_date' => $item['last_change_date'],
                    'supplier_article' => $item['supplier_article'],
                    'tech_size' => $item['tech_size'],
                    'quantity' => (int)$item['quantity'],
                    'total_price' => (float)$item['total_price'],
                    'date_close' => $item['date_close'],
                    'warehouse_name' => $item['warehouse_name'],
                    'nm_id' => $item['nm_id'],
                ]
            );
            $bar->advance();
        }
        
        $bar->finish();
        $this->line(""); // Перенос строки после бара
        $page++;

    } while (count($data) > 0);

    $this->info("Синхронизация Incomes успешно завершена!");
    }
}
