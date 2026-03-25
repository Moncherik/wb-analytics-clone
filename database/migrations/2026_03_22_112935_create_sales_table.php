<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('sale_id')->unique(); // Уникальный ID продажи
            $table->string('g_number');          // Номер заказа
            $table->date('date');
            $table->date('last_change_date');
            $table->string('supplier_article');
            $table->string('tech_size')->nullable();
            $table->bigInteger('barcode');
            // Финансы
            $table->decimal('total_price', 10, 2);
            $table->decimal('for_pay', 10, 2)->default(0);
            $table->decimal('finished_price', 10, 2)->default(0);
            $table->decimal('price_with_disc', 10, 2)->default(0);
            $table->decimal('promo_code_discount', 10, 2)->nullable();
            // Скидки и флаги
            $table->integer('discount_percent')->default(0);
            $table->integer('spp')->default(0);
            $table->boolean('is_supply');
            $table->boolean('is_realization');
            $table->boolean('is_storno')->nullable();
            // География и инфо
            $table->string('warehouse_name');
            $table->string('country_name');
            $table->string('oblast_okrug_name');
            $table->string('region_name');
            $table->bigInteger('income_id')->nullable();
            $table->bigInteger('nm_id');
            $table->string('subject')->nullable();
            $table->string('category')->nullable();
            $table->string('brand')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
