<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\books;


//rutas de Gestion Biblioteca

//obtener todos los libros
Route:: get('/books',[books:: class,'index']);
//obtener libros por estado
Route:: get('/books/{estado}',[books:: class,'state']);
//obtener libros por isbn
Route:: get('/books/{isbn}',[books:: class,'show']);
//obtener libro por titulo
Route:: get('/books/{titulo}',[books:: class,'title']);


//prestar libro
Route:: post('/loans',[books:: class,'loan']);
//devolver libro
Route:: post('/return/{isbn}',[books:: class,'return']);

