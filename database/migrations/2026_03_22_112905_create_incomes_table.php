<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) 
        {
            $table->id();
            $table->bigInteger('income_id');
            $table->string('number')->nullable(); // Строка (может быть пустой "")
            $table->date('date');                 // Только дата
            $table->date('last_change_date');     // Только дата
            $table->string('supplier_article');   // Строка
            $table->string('tech_size')->nullable();
            $table->string('barcode');            // Храним как строку (надежнее для штрихкодов)
            $table->integer('quantity');          // Целое число
            $table->decimal('total_price', 10, 2)->default(0); // Деньги
            $table->date('date_close');           // Только дата
            $table->string('warehouse_name');     // Строка
            $table->bigInteger('nm_id');          // Большое число (артикул WB)
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
