<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCadastrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cadastros', function (Blueprint $table) {
            $table->id();
             $table->string('nome');
            $table->string('sobrenome');
            $table->string('email')->unique();
            $table->foreignId('provincia_id')->constrained('provincias')->cascadeOnDelete();
            $table->string('comarca_id');   
            $table->string('codigo');
            $table->string('bilhete');      
            $table->string('certificado'); 
            $table->string('requerimento'); 
            $table->softDeletes();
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
       Schema::table('cadastros', function (Blueprint $table) {
        $table->dropColumn('deleted_at');
    });
    }
}
