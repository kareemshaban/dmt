<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessDocItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('process_doc_items', function (Blueprint $table) {
            $table->id();
            $table -> integer('process_id');
            $table -> integer('item_id');
            $table -> decimal('quantity');
            $table -> decimal('cost');
            $table -> decimal('price');
            $table -> decimal('service');
            $table -> decimal('total');
            $table -> integer('user_ins') -> default(0);
            $table -> integer('user_upd')-> default(0);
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
        Schema::dropIfExists('process_doc_items');
    }
}
