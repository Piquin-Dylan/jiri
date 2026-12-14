<?php

namespace Database\Factories;

use App\Models\StudentScore;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class StudentScoreFactory extends Factory
{
    protected $model = StudentScore::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
