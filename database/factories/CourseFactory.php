<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class CourseFactory extends Factory { public function definition(){ return ['title'=>$this->faker->words(3,true),'description'=>$this->faker->sentence()]; } }
