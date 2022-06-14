<?php

namespace Database\Factories;

use App\Models\InformationNote;
use Illuminate\Database\Eloquent\Factories\Factory;

class InformationNoteFactory extends Factory
{
   /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = InformationNote::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [

            'text' => "Divulga-se nota à imprensa sobre os processos referentes a
            João Rendeiro.",
            'botao' => "Ler",


        ];
    }
}
