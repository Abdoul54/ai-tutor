<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/test-ollama', function (Request $request) {
    $response = Http::post('http://ollama:11434/api/generate', [
        'model' => 'llama3.2',
        'prompt' => $request->input('prompt', 'Why is the sky blue?'),
        'stream' => false,
    ]);

    return $response->json();
});

Route::post('/test-embedding', function (Request $request) {
    $response = Http::post('http://ollama:11434/api/embeddings', [
        'model' => 'nomic-embed-text',
        'prompt' => $request->input('text', 'Hello world'),
    ]);

    return $response->json();
});
