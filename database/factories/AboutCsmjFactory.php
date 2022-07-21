<?php

namespace Database\Factories;

use App\Models\AboutCsmj;
use Illuminate\Database\Eloquent\Factories\Factory;

class AboutCsmjFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    protected $model = AboutCsmj::class;
    public function definition()
    {
        return [

            'aboute' => " a que vai a mensagem acerca do csmj",
            ];
    }
}
