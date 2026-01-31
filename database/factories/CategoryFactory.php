<?php



namespace Database\Factories;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        return [
            'category_id' => Str::uuid(),
            'category_name' => $this->faker->word(),
            'category_description' => $this->faker->sentence(3),
        ];
    }
}
