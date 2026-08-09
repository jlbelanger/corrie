<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PersonFactory extends Factory
{
	public function definition() : array
	{
		return [
			'first_name' => 'Ken',
			'last_name' => 'Barlow',
			'slug' => 'ken-barlow',
			'created_at' => null,
		];
	}
}
