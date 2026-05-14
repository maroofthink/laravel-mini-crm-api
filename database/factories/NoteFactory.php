<?php

namespace Database\Factories;

use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Note>
 */
class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by' => User::factory(),
            'title'      => fake()->optional(0.6)->sentence(5),
            'body'       => fake()->paragraph(3),
        ];
    }
}
