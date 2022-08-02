<?php

namespace Database\Factories;

use App\Models\President;
use App\Models\SupremeCourt;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupremeCourtFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SupremeCourt::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'title' => "A que vai o titulo",
            'description' => " a que vai a descrição"
        ];
    }
}
