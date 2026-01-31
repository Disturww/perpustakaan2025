<?php
namespace Database\Factories;



use App\Models\Shelve;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShelveFactory extends Factory
{
    protected $model = Shelve::class;

    public function definition()
    {
        return [
            'shelf_id' => Str::uuid(),
            'shelf_name' => $this->faker->word(),
            'shelf_position' => $this->faker->bothify('A-###'),
        ];
    }
}
