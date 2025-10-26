<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRetuenPurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('retuen_purchases', function (Blueprint $table) {
            $table->id();
            $table -> string('bill_number');
            $table -> integer('purchase_id');
            $table -> timestamp('date');
            $table -> integer('store_id');
            $table -> integer('supplier_id');
            $table -> text('notes');
            $table -> decimal('net');
            $table -> integer('state');
            $table -> integer('user_ins') -> default(0);
            $table -> integer('user_upd') -> default(0);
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
        Schema::dropIfExists('retuen_purchases');
    }
}
