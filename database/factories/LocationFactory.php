<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class LocationFactory extends Factory
{
    public function definition(): array { return ['code'=>$this->faker->unique()->slug(2),'name'=>$this->faker->city()]; }
}
