<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('process_docs', function (Blueprint $table) {
            $table->id();
            $table -> string('doc_number');
            $table -> integer('stock_transaction_out_id');
            $table -> timestamp('date') -> useCurrent();
            $table -> integer('store_id');
            $table -> decimal('total_materials_amount');
            $table -> decimal('total_items_amount');
            $table -> decimal('other_cost_amount');
            $table -> text('notes');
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
        Schema::dropIfExists('process_docs');
    }
}
