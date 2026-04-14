<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_service_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_service_id')->constrained()->cascadeOnDelete();
            $table->enum('status', [
                'open',
                'waiting_approval',
                'approved',
                'in_progress',
                'completed',
                'canceled',
            ]);
            $table->foreignId('changed_by')->constrained('users')->restrictOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('changed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_service_histories');
    }
};
