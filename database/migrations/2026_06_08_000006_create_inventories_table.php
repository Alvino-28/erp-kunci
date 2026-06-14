<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->integer('opening_stock')->default(0);
            $table->integer('received_qty')->default(0);
            $table->integer('duplicate_qty')->default(0);
            $table->integer('current_stock')->default(0);
            $table->integer('minimum_stock')->default(5);
            $table->timestamp('last_adjusted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique('item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
