<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
      public function run(): void
      {
            Slider::insert([
                  [
                        'slider_id' => Str::uuid(),
                        'title' => 'Title 1',
                        'description' => 'Lorem ipsum dolor sit amet.',
                        'image_path' => 'slides/slide-1.webp',
                        'order' => 1,
                  ],
                  [
                        'slider_id' => Str::uuid(),
                        'title' => 'Title 2',
                        'description' => 'Lorem ipsum dolor sit amet.',
                        'image_path' => 'slides/slide-2.webp',
                        'order' => 2,
                  ],
                  [
                        'slider_id' => Str::uuid(),
                        'title' => 'Title 3',
                        'description' => 'Lorem ipsum dolor sit amet.',
                        'image_path' => 'slides/slide-3.webp',
                        'order' => 3,
                  ],
                  [
                        'slider_id' => Str::uuid(),
                        'title' => 'Title 4',
                        'description' => 'Lorem ipsum dolor sit amet.',
                        'image_path' => 'slides/slide-4.webp',
                        'order' => 4,
                  ],
                  [
                        'slider_id' => Str::uuid(),
                        'title' => 'Title 5',
                        'description' => 'Lorem ipsum dolor sit amet.',
                        'image_path' => 'slides/slide-5.webp',
                        'order' => 5,
                  ],
            ]);
      }
}
