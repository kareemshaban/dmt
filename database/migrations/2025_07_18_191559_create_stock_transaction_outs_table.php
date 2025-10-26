<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockTransactionOutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_transaction_outs', function (Blueprint $table) {
            $table->id();
            $table -> string('bill_number');
            $table -> timestamp('date');
            $table -> integer('store_id');
            $table -> integer('state');
            $table -> text('notes');
            $table -> integer('user_ins');
            $table -> integer('user_upd');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stock_transaction_outs');
    }
}
