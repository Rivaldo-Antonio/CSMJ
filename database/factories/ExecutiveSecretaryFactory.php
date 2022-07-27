<?php

namespace Database\Factories;

use App\Models\ExecutiveSecretary;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExecutiveSecretaryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ExecutiveSecretary::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'title' => "Aqui vai o nome do Secretário Executivo",
            'information' => " a que vai as informações do Secretário Executivo"
        ];
    }
}
