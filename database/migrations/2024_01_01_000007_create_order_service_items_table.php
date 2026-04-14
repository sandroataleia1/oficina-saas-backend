<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_service_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_service_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['service', 'product']);
            $table->unsignedBigInteger('item_id');
            $table->string('item_name'); // snapshot at time of adding
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('total_price', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_service_items');
    }
};
