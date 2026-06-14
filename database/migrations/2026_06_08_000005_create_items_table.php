<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->string('name');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('sub_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('item_type');
            $table->string('status')->default('Aktif');
            $table->integer('initial_stock')->default(0);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->integer('min_stock')->default(5);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['category_id', 'sub_category_id', 'supplier_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
