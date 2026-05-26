<?php

use App\Models\Album;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function (Request $request) {
    Log::info("Meu dado");
    return "Hello World";
});

Route::get('/create-test-album', function () {
    // Cria um álbum de teste com dados estáticos e salva via Model
    $album = Album::create([
        'nome' => 'Álbum de Teste',
        'artista' => 'Artista de Exemplo',
        'ano_lancamento' => 2020,
        'url_imagem' => 'https://example.com/imagem.jpg',
    ]);

    // chama o álbum criado como JSON
    return response()->json($album, 201);
});

Route::get('/albuns', function () {
    // Recupera todos os álbuns ordenados pelo created_at (mais recentes primeiro)
    $albuns = Album::orderBy('created_at', 'desc')->get();

    // Retorna a coleção como JSON
    return response()->json($albuns);
});

Route::get('/perfil', function () {
    $nome = "Orangotango";
    $tarefas = ['Estudar Blade','Salvar este mundo corrupto','Dormir :)'];
    return view('perfil', ['nome'=> $nome, 'tarefas'=> $tarefas]);
});
