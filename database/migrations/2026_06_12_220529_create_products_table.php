<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('name_ar');
            $table->string('name_en');

            $table->string('slug')->unique();

            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();

            $table->string('image')->nullable();

            $table->string('status_ar')->default('متاح');
            $table->string('status_en')->default('Available');

            $table->string('trade_type_ar')->default('استيراد / تصدير / توريد');
            $table->string('trade_type_en')->default('Import / Export / Supply');

            $table->string('quantity_ar')->default('حسب الطلب');
            $table->string('quantity_en')->default('Upon Request');

            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};