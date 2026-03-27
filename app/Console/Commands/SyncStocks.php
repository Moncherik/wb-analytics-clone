<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Stock;

class SyncStocks extends Command
{
    // Это то, что ты будешь писать в терминале: php artisan stocks:sync
    protected $signature = 'stocks:sync';

    // Описание команды (просто для cебя)
    protected $description = 'Синхронизация остатков товаров с WB API';

    
public function handle()
{
    $this->info('Начинаем синхронизацию...');

    $response = Http::get('http://109.73.206.144:6969/api/stocks', 
    [
        'dateFrom' => now()->format('Y-m-d'),
        'dateTo'   => now()->format('Y-m-d'),
        'key' => env('WB_API_KEY')
    ]);

    if (!$response->successful()) {
        $this->error('Ошибка API: ' . $response->body());
        return; // Выходим, если запрос не удался
    }

    // Сначала извлекаем данные
    $data = $response->json()['data'] ?? $response->json(); 

    if (empty($data)) {
        $this->warn('API вернул пустой массив товаров.');
        return;
    }

    $this->info('Получено товаров: ' . count($data));
    // Прогресс-бар в консоли — это всегда красиво
    $bar = $this->output->createProgressBar(count($data));
    $bar->start();

foreach ($data as $item) {
    Stock::updateOrCreate(
        [
            // В миграции у тебя, скорее всего, nmId или nmid. 
            // А из API (справа) пришло строго 'nm_id'
            'nmid' => $item['nm_id'], 
            'warehouseName' => $item['warehouse_name'] // В API пришло с подчеркиванием!
        ],
        [
            'barcode' => $item['barcode'] ?? '',
            'quantity' => $item['quantity'] ?? 0,
            // В API цена пришла как 'price', тут всё ок. 
            // Но обрати внимание, что там есть еще и 'discount'.
            'price' => $item['price'] ?? 0,
        ]
    );
    $bar->advance();
}

    $bar->finish();
    $this->newLine();
    $this->info('Синхронизация завершена успешно!');
}
}