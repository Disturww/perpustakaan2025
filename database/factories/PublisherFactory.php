<?php

namespace Database\Factories;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PublisherFactory extends Factory
{
    protected $model = Publisher::class;

    public function definition()
    {
        return [
            'publisher_id' => Str::uuid(),
            'publisher_name' => $this->faker->company,
            'publisher_description' => $this->faker->catchPhrase,
        ];
    }
}
