<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $name = $this->faker->sentence(3);
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'price' => $this->faker->randomFloat(2, 100000, 5000000),
            'description' => $this->faker->paragraphs(3, true),
            'image' => null,
            'status' => $this->faker->randomElement(['draft', 'published']),
        ];
    }
}