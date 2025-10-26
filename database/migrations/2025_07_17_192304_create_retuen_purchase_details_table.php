<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRetuenPurchaseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('retuen_purchase_details', function (Blueprint $table) {
            $table->id();
            $table -> integer('bill_id');
            $table -> integer('material_id');
            $table -> decimal('quantity');
            $table -> decimal('price');
            $table -> decimal('total');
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
        Schema::dropIfExists('retuen_purchase_details');
    }
}
