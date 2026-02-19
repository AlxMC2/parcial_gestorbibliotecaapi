<?php

namespace Database\Factories;

use App\Models\books;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class BookFactory extends Factory
{

    protected $model = books::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $copias = $this->faker->numberBetween(1,10);

        return [
            
            'id' => $this->faker->unique()->numberBetween(11, 100),
            'titulo' => $this->faker->sentence(3),
            'descripcion' => $this->faker->sentence(3),
            'copias_totales' => $copias,
            'copias_disponibles' => $copias,
            //un estado booleano que de disponible o no disponible
            'estado'=>true

        ];
    }
}
