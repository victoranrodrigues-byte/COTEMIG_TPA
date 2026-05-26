<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Exemplos para criar o modelo no caso Models e eu que tô criando aqui o models

class Album extends Model
{
    // Define a tabela (opcional se usar plural padrão "albuns")
    protected $table = 'albuns';

    // Campos que podem ser preenchidos em massa (mass assignment)
    protected $fillable = [
        'nome',
        'artista',
        'ano_lancamento',
        'url_imagem',
    ];

    // Se desejar controlar o formato das datas, pode adicionar casts:
    protected $casts = [
        'ano_lancamento' => 'integer',
    ];
}
