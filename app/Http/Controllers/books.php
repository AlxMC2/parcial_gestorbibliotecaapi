<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\books as Modelbooks;
use App\Http\Requests\StoreBooksRequest;

class books extends Controller
{

////// RUTAS GET

    //mostrar todos los libros
    public function index()
    {
        $books = Modelbooks::all();
        return response()->json($books);
    }

    //mostrar libro por isbn

    public function show($isbn)
    {
        $books = Modelbooks::find($isbn);
        if ($books) {
            return response()->json($books);
        } else {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
    }

    //mostrar libro por titulo
    public function title($titulo)
    {
        $books = Modelbooks::where('titulo', $titulo)->get();
        return response()->json($books);
    }

    // mostrar libros por estado
    public function state($estado)
    {
        $books = Modelbooks::find($estado);
        return response()->json($books);
        
    }


    ////////////////RUTAS POST


    //prestar un libro
    public function loan(StoreBooksRequest $request)
    {
        $data = $request->validated();


        //reduce copias diponibles en 1 y pasar el estado a no disponible si llega a 0

        $data['copias_disponibles'] = $data['copias_disponibles'] - 1;
        if ($data['copias_disponibles'] <= 0) {
            $data['estado'] = false;
        }

        //si no hay existencias se retorna error 422
        if ($data['copias_disponibles'] <= 0) {
            return response()->json(['message' => 'No hay existencias disponibles'], 422);
        }

        $books = Modelbooks::create($data);
        return response()->json($books, 201);

    }

    //Devolver un libro

    public function return(StoreBooksRequest $request)
    {
        $data = $request->validated();

        //aumenta copias disponibles en 1 y pasar el estado a disponible si es mayor a 0

        $data['copias_disponibles'] = $data['copias_disponibles'] + 1;
        if ($data['copias_disponibles'] > 0) {
            $data['estado'] = true;
        }

        //si el libro ya esta devuelto se retorna error 422
        if ($data['estado'] == true) {
            return response()->json(['message' => 'El libro ya esta devuelto'], 422);
        }

        $books = Modelbooks::create($data);
        return response()->json($books, 201);

    }

    


}
