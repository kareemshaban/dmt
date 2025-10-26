<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterialQuantitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('material_quantities', function (Blueprint $table) {
            $table->id();

            $table -> integer('store_id');
            $table -> integer('material_id');
            $table -> decimal('opening_quantity');
            $table -> decimal('quantity_in');
            $table -> decimal('quantity_out');
            $table -> decimal('balance');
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
        Schema::dropIfExists('material_quantities');
    }
}
