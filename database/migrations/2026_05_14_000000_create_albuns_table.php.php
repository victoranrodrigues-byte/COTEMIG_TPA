<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//Deixando de exemplo pra saber como faz 

class CreateAlbunsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Cria a tabela `albuns` com as colunas solicitadas.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('albuns', function (Blueprint $table) {
            $table->id(); // id autoincrement
            $table->string('nome'); // nome do álbum
            $table->string('artista'); // nome do artista
            $table->year('ano_lancamento')->nullable(); // ano de lançamento (nullable caso não informado)
            $table->string('url_imagem')->nullable(); // URL da imagem do álbum (nullable)
            $table->timestamps(); // created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * Remove a tabela `albuns`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('albuns');
    }
}
