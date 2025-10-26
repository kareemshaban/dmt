<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManualDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manual_docs', function (Blueprint $table) {
            $table->id();
            $table -> timestamp('date')->useCurrent();
            $table -> string('bill_number');
            $table -> integer('document_type');
            $table -> integer('debitor_id');
            $table -> integer('creditor_id');
            $table -> decimal('amount', 20, 2);
            $table->text('notes')->nullable();
            $table->integer('state')->default(0); // Assuming 1 is the default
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
        Schema::dropIfExists('manual_docs');
    }
}
