<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('idempotency_key')->unique();     // kunci anti-dobel
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete(); // siapa yang mencatat
            $table->string('type', 3);                     // in | out
            $table->string('kind', 10)->default('regular'); // regular | correction | opname
            $table->unsignedInteger('quantity');           // selalu > 0
            $table->date('transaction_date');
            $table->string('party', 150)->nullable();      // supplier (masuk) / tujuan (keluar)
            $table->text('note')->nullable();              // keterangan
            $table->foreignId('corrects_id')->nullable()->unique()
                ->constrained('stock_transactions')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent(); // sengaja tanpa updated_at

            $table->index(['item_id', 'transaction_date']); // mempercepat saldo & rekap
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE stock_transactions ADD CONSTRAINT st_qty_positive CHECK (quantity > 0)');
        }

        // BONUS: database sendiri menolak UPDATE/DELETE pada ledger.
        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION stock_transactions_immutable() RETURNS trigger AS $$
            BEGIN
                RAISE EXCEPTION 'Transaksi tidak boleh diubah atau dihapus';
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER stock_transactions_no_change
            BEFORE UPDATE OR DELETE ON stock_transactions
            FOR EACH ROW EXECUTE FUNCTION stock_transactions_immutable();
        SQL);
        }

        if (DB::getDriverName() === 'mysql') {
            DB::unprepared("CREATE TRIGGER stock_transactions_no_update BEFORE UPDATE ON stock_transactions
            FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi tidak boleh diubah'");
            DB::unprepared("CREATE TRIGGER stock_transactions_no_delete BEFORE DELETE ON stock_transactions
            FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi tidak boleh dihapus'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');

        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared('DROP FUNCTION IF EXISTS stock_transactions_immutable() CASCADE');
        }
    }
};
