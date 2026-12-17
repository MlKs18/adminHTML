<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [

        ];
    }

    public function configure(): static {
        return $this->afterCreating(function (Category $category) {
        $locales = array_keys(config('laravellocalization.supportedLocales'));

                    foreach ($locales as $locale) {
                        $category->translations()->create([
                            'locale'      => $locale,
                            'title'       => $this->faker->unique()->company(),
                            'description' => $this->faker->paragraphs(3, true),
                        ]);
                    }
                });
            }

    }
