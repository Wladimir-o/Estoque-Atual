<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNoticiaPhotosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('noticia_photos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('noticias_id');

            $table->string('tipo');
            $table->string('arquivo');

            $table->foreign('noticias_id')
                        ->references('id')
                        ->on('noticias')
                        ->onDelete('cascade');
                        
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
        Schema::dropIfExists('noticia_photos');
    }
}
