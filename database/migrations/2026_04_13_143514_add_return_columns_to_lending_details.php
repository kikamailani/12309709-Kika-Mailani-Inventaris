<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('lending_details', function (Blueprint $table) {
            $table->integer('returned_qty')->default(0);
            $table->dateTime('returned_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('lending_details', function (Blueprint $table) {
            $table->dropColumn(['returned_qty', 'returned_at']);
        });
    }
};
