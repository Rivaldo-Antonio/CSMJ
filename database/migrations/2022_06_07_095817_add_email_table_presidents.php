<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailTablePresidents extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('presidents', function (Blueprint $table) {
            $table->string('email')->nullable();
            $table->string('contact')->nullable();
            $table->string('address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('presidents', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->dropColumn('contact');
            $table->dropColumn('address');
        });
    }
}
