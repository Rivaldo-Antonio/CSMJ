<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comarcas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('provincia_id'); // chave estrangeira
            $table->string('nome');
            $table->string('codigo_comarca');
            $table->timestamps();

            $table->foreign('provincia_id')->references('id')->on('provincias')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comarcas');
    }
};
