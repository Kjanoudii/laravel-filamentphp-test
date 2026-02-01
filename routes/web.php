<?php

use App\Models\Todo;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
$todos = Todo::all();
return view('welcome', ['todos' => $todos]);
});

Route::get('/todos/{todo}', function (Todo $todo) {
return view('todo', ['todo' => $todo]);
})->name('todos.show');