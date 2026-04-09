<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'content' => $this->faker->paragraphs(5, true),
            'video_url' => $this->faker->optional()->url(),
            'order' => $this->faker->numberBetween(1, 50),
        ];
    }
}