<?php
namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [

            'name'=>$name,

            'slug'=>Str::slug($name),

            'description'=>fake()->sentence(),

            'status'=>true
        ];
    }
}