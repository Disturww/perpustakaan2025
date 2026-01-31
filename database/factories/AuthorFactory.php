<?php


namespace Database\Factories;
use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthorFactory extends Factory
{
    protected $model = Author::class;

    public function definition()
    {
        return [
            'author_id' => Str::uuid(),
            'author_name' => $this->faker->name(),
            'author_description' => $this->faker->optional()->text(50),
        ];
    }
}
