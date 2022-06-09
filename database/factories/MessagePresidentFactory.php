<?php

namespace Database\Factories;

use App\Models\MessagePresident;
use Illuminate\Database\Eloquent\Factories\Factory;

class MessagePresidentFactory extends Factory
{
   /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = MessagePresident::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [

            'information' => " a que vai a mensagem do presidente"

        ];
    }
}
