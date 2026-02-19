<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\books as Modelbooks;

class books extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'id'=>9788424115531,
                'titulo'=>'Don Quijote de la Mancha',
                'descripcion'=>'Aventuras de un caballero loco',
                'copias_totales'=>5,
                'copias_disponibles'=>5,
                'estado'=>true
            ],[
                'id'=>9780307350435,
                'titulo'=>'Cien años de soledad',
                'descripcion'=>'Historia de la familia Buendía',
                'copias_totales'=>3,
                'copias_disponibles'=>3,
                'estado'=>true
            ],[
                'id'=>9788467040418,
                'titulo'=>'Orgullo y Prejuicio',
                'descripcion'=>'Novela de costumbres y amor',
                'copias_totales'=>4,
                'copias_disponibles'=>4,
                'estado'=>true
            ],[
                'id'=>9788420651330,
                'titulo'=>'Crimen y Castigo',
                'descripcion'=>'Dilemas morales y justicia',
                'copias_totales'=>2,
                'copias_disponibles'=>2,
                'estado'=>true
            ],[
                'id'=>9780156013987,
                'titulo'=>'El Principito',
                'descripcion'=>'Relato corto sobre la vida',
                'copias_totales'=>10,
                'copias_disponibles'=>10,
                'estado'=>true

            ],[
                'id'=>9788466332514,
                'titulo'=>'1984',
                'descripcion'=>'Distopia politica y vigilancia',
                'copias_totales'=>6,
                'copias_disponibles'=>6,
                'estado'=>true

            ],[
                'id'=>9788424924515,
                'titulo'=>'La Odisea',
                'descripcion'=>'Viaje epico de Ulises',
                'copias_totales'=>3,
                'copias_disponibles'=>3,
                'estado'=>true

            ],[
                'id'=>9788467036411,
                'titulo'=>'El Gran Gatsby',
                'descripcion'=>'El sueño americano en los años 20',
                'copias_totales'=>4,
                'copias_disponibles'=>4,
                'estado'=>true

            ],[
                'id'=>9788420431321,
                'titulo'=>'Rayuela',
                'descripcion'=>'Novela experimental de Cortázar',
                'copias_totales'=>2,
                'copias_disponibles'=>2,
                'estado'=>true
            ],[
                'id'=>9788437600123,
                'titulo'=>'Hamlet',
                'descripcion'=>'Tragedia de venganza y duda',
                'copias_totales'=>5,
                'copias_disponibles'=>5,
                'estado'=>true
            ],
        ]);

        Modelbooks::factory(90)->create();
    }
}
