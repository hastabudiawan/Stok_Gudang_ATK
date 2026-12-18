<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();          // kode barang unik (syarat soal)
            $table->string('name');
            $table->string('unit', 20);                    // pcs, box, rim, ...
            $table->unsignedInteger('min_stock')->default(0);
            $table->unsignedInteger('current_stock')->default(0); // cache saldo
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE items ADD CONSTRAINT items_stock_not_negative CHECK (current_stock >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
